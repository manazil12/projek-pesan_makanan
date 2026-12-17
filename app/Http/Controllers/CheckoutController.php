<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang masih kosong.');
        }

        $cartItems = collect($cart);
        $subtotal = $cartItems->sum(fn ($item) => ($item['harga'] ?? 0) * ($item['qty'] ?? 1));
        $delivery = $subtotal > 0 ? 2000 : 0;
        $grandTotal = $subtotal + $delivery;

        return view('landing.checkout', compact('cartItems', 'subtotal', 'delivery', 'grandTotal'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Keranjang masih kosong.');
        }

        $request->validate([
            'nama_depan'        => 'required|string|max:100',
            'nama_belakang'     => 'nullable|string|max:100',
            'email'             => 'nullable|email|max:150',
            'no_hp'             => 'required|string|max:30',
            'kota'              => 'nullable|string|max:100',
            'alamat_detail'     => 'nullable|string|max:255',
            'catatan'           => 'nullable|string|max:255',
            'metode_pembayaran' => 'required|in:dana,shopeepay,bri,cod',
        ]);

        $items = collect($cart)->map(function ($item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $harga = (int) ($item['harga'] ?? 0);

            return [
                'nama_menu' => $item['nama_menu'] ?? 'Menu',
                'kategori'  => $item['kategori'] ?? 'Menu',
                'qty'       => $qty,
                'harga'     => $harga,
                'subtotal'  => $qty * $harga,
            ];
        })->values()->all();

        $subtotal = collect($items)->sum('subtotal');
        $delivery = $subtotal > 0 ? 2000 : 0;
        $total = $subtotal + $delivery;

        $namaPelanggan = trim($request->nama_depan . ' ' . $request->nama_belakang);
        $lokasi = trim(($request->alamat_detail ? $request->alamat_detail . ', ' : '') . ($request->kota ?? ''));

        $order = DB::transaction(function () use ($request, $items, $total, $namaPelanggan, $lokasi) {
            $nextNumber = (Order::max('id') ?? 0) + 1;

            $order = Order::create([
                'kode_order'        => 'ORD-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT),
                'nama_pelanggan'    => $namaPelanggan,
                'no_hp'             => $request->no_hp,
                'lokasi'            => $lokasi ?: 'Lokasi belum diisi',
                'catatan'           => $request->catatan,
                'total'             => $total,
                'status'            => 'Menunggu',
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'unpaid',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'nama_menu' => $item['nama_menu'],
                    'kategori'  => $item['kategori'],
                    'qty'       => $item['qty'],
                    'harga'     => $item['harga'],
                    'subtotal'  => $item['subtotal'],
                ]);
            }

            return $order;
        });

        session()->put('last_order_id', $order->id);
        session()->forget('cart');

        if ($order->metode_pembayaran !== 'cod') {
            $snapResult = $this->createMidtransTransaction($order, $request->email);

            if ($snapResult['success'] && !empty($snapResult['redirect_url'])) {
                $order->update([
                    'reference_code' => $snapResult['midtrans_order_id'],
                    'payment_url'    => $snapResult['redirect_url'],
                ]);

                return redirect()->away($snapResult['redirect_url']);
            }

            return redirect()
                ->route('order.tracking', ['kode' => $order->kode_order])
                ->with(
                    'success',
                    'Pesanan ' . $order->kode_order . ' berhasil dibuat (' . ($snapResult['message'] ?? 'menunggu proses pembayaran') . ').'
                );
        }

        return redirect()
            ->route('order.tracking', ['kode' => $order->kode_order])
            ->with('success', 'Pesanan ' . $order->kode_order . ' berhasil dibuat.');
    }

    private function createMidtransTransaction(Order $order, ?string $email = null): array
    {
        $serverKey = trim((string) config('midtrans.server_key', ''));
        $isProduction = (bool) config('midtrans.is_production', false);

        if ($serverKey === '') {
            return [
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum diisi',
            ];
        }

        $snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        // Tambah suffix unik agar tidak bentrok dengan order_id lama di Midtrans Sandbox
        $midtransOrderId = $order->kode_order . '-' . time();
        $grossAmount = max(1, (int) round((float) $order->total));
        $cleanPhone = preg_replace('/[^0-9+]/', '', (string) $order->no_hp);

        $payload = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $order->nama_pelanggan ?: 'Pelanggan',
                'email'      => $email ?: 'pelanggan@example.com',
                'phone'      => $cleanPhone ?: '081234567890',
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->asJson()
                ->timeout(15)
                ->post($snapUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                $redirectUrl = $data['redirect_url'] ?? null;

                if ($redirectUrl) {
                    return [
                        'success'           => true,
                        'midtrans_order_id' => $midtransOrderId,
                        'redirect_url'      => $redirectUrl,
                        'token'             => $data['token'] ?? null,
                    ];
                }
            }

            Log::warning('Midtrans Snap gagal membuat transaksi', [
                'order_id' => $order->kode_order,
                'status'   => $response->status(),
                'body'     => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'gagal terhubung ke Midtrans (HTTP ' . $response->status() . ')',
            ];
        } catch (\Throwable $e) {
            Log::warning('Midtrans Snap exception', [
                'order_id' => $order->kode_order,
                'error'    => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'koneksi ke Midtrans terganggu',
            ];
        }
    }
}