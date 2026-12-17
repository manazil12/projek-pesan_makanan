<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        // 1. Tambahkan validasi metode_pembayaran di sini
        $request->validate([
            'nama_depan'        => 'required|string|max:100',
            'nama_belakang'     => 'nullable|string|max:100',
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

            // 2. Simpan nama_pelanggan, metode_pembayaran, dan status_pembayaran di sini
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

        // 3. Cabang pembayaran DANA (nanti diisi redirect ke URL pembayaran DANA dari payment gateway)
        if ($order->metode_pembayaran === 'dana') {
            if ($order->payment_url) {
                return redirect()->away($order->payment_url);
            }

            return redirect()
                ->route('order.tracking', ['kode' => $order->kode_order])
                ->with('success', 'Pesanan ' . $order->kode_order . ' dibuat dengan metode DANA (menunggu integrasi payment gateway).');
        }

        return redirect()
            ->route('order.tracking', ['kode' => $order->kode_order])
            ->with('success', 'Pesanan ' . $order->kode_order . ' berhasil dibuat.');
    }
}