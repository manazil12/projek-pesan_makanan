<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AdminOrderController extends Controller
{
    public function index()
    {
        return $this->orders();
    }

    public function show($id = null)
    {
        if ($id === null) {
            $firstOrder = Order::latest()->first();
            if (!$firstOrder) {
                return redirect()->route('admin.orders');
            }
            $id = $firstOrder->id;
        }

        return $this->ordersId($id);
    }

    public function dashboard()
    {
        $totalMenu = class_exists(Menu::class) ? Menu::count() : 0;
        $totalPesanan = class_exists(Order::class) ? Order::count() : 0;
        $totalPendapatan = 0;

        if (class_exists(Order::class)) {
            $queryPendapatan = Order::whereNotIn('status', ['Dibatalkan', 'Menunggu']);

            if (Schema::hasColumn('orders', 'payment_status')) {
                $queryPendapatan->where(function ($q) {
                    $q->where('payment_status', 'paid')
                        ->orWhere('payment_status', 'settlement')
                        ->orWhere('payment_status', 'lunas')
                        ->orWhereNull('payment_status');
                });
            } elseif (Schema::hasColumn('orders', 'status_pembayaran')) {
                $queryPendapatan->where(function ($q) {
                    $q->where('status_pembayaran', 'paid')
                        ->orWhere('status_pembayaran', 'settlement')
                        ->orWhere('status_pembayaran', 'lunas')
                        ->orWhereNull('status_pembayaran');
                });
            }

            $totalPendapatan = (float) $queryPendapatan->sum('total');
        }

        $totalPelanggan = 0;
        if (class_exists(Order::class)) {
            if (Schema::hasColumn('orders', 'no_hp')) {
                $totalPelanggan = Order::whereNotNull('no_hp')
                    ->where('no_hp', '!=', '')
                    ->distinct('no_hp')
                    ->count('no_hp');
            } elseif (Schema::hasColumn('orders', 'email')) {
                $totalPelanggan = Order::whereNotNull('email')
                    ->where('email', '!=', '')
                    ->distinct('email')
                    ->count('email');
            } else {
                $totalPelanggan = Order::distinct('nama_pelanggan')->count('nama_pelanggan');
            }
        }

        $menuTerlaris = collect();
        $itemsTable = Schema::hasTable('order_items')
            ? 'order_items'
            : (Schema::hasTable('order_item') ? 'order_item' : null);

        if ($itemsTable) {
            $imgCandidates = ['foto', 'gambar', 'image', 'thumbnail', 'foto_menu'];

            $itemImgCol = null;
            foreach ($imgCandidates as $col) {
                if (Schema::hasColumn($itemsTable, $col)) {
                    $itemImgCol = $col;
                    break;
                }
            }

            $menusTable = Schema::hasTable('menus')
                ? 'menus'
                : (Schema::hasTable('menu') ? 'menu' : null);

            $menuImgCol = null;
            if ($menusTable) {
                foreach ($imgCandidates as $col) {
                    if (Schema::hasColumn($menusTable, $col)) {
                        $menuImgCol = $col;
                        break;
                    }
                }
            }

            $query = DB::table($itemsTable);

            if ($menusTable && $menuImgCol) {
                if (Schema::hasColumn($itemsTable, 'menu_id') && Schema::hasColumn($menusTable, 'id')) {
                    $query->leftJoin($menusTable, "$itemsTable.menu_id", '=', "$menusTable.id");
                } elseif (Schema::hasColumn($menusTable, 'nama_menu')) {
                    $query->leftJoin($menusTable, "$itemsTable.nama_menu", '=', "$menusTable.nama_menu");
                }
            }

            $fotoSelect = 'NULL as foto';
            if ($itemImgCol && $menusTable && $menuImgCol) {
                $fotoSelect = "COALESCE(MAX($itemsTable.$itemImgCol), MAX($menusTable.$menuImgCol)) as foto";
            } elseif ($itemImgCol) {
                $fotoSelect = "MAX($itemsTable.$itemImgCol) as foto";
            } elseif ($menusTable && $menuImgCol) {
                $fotoSelect = "MAX($menusTable.$menuImgCol) as foto";
            }

            $menuTerlaris = $query
                ->select([
                    "$itemsTable.nama_menu",
                    DB::raw("MAX($itemsTable.harga) as harga"),
                    DB::raw("SUM($itemsTable.qty) as total_terjual"),
                    DB::raw($fotoSelect),
                ])
                ->whereNotNull("$itemsTable.nama_menu")
                ->where("$itemsTable.nama_menu", '!=', '')
                ->groupBy("$itemsTable.nama_menu")
                ->orderByDesc('total_terjual')
                ->limit(5)
                ->get();
        }

        $recentOrders = class_exists(Order::class)
            ? Order::with('items')->latest()->limit(5)->get()
            : collect();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPendapatan',
            'totalPesanan',
            'totalPelanggan',
            'menuTerlaris',
            'recentOrders'
        ));
    }

    public function orders()
    {
        $orders = Order::with('items')->latest()->get();

        return view('admin.orders', compact('orders'));
    }

    public function ordersId($id)
    {
        $order = Order::with('items')->findOrFail($id);
        $this->syncMidtransPaymentStatus($order);
        $order->refresh()->load('items');

        return view('admin.orders-id', compact('order'));
    }

    public function invoice($id = null)
    {
        $order = $id !== null
            ? Order::with('items')->findOrFail($id)
            : Order::with('items')->latest()->first();

        if (!$order) {
            return view('admin.invoice', [
                'order' => null,
                'subtotal' => 0,
                'delivery' => 0,
                'total' => 0,
            ]);
        }

        $this->syncMidtransPaymentStatus($order);
        $order->refresh()->load('items');

        $subtotal = (float) $order->items->sum(function ($item) {
            if (isset($item->subtotal) && (float) $item->subtotal > 0) {
                return (float) $item->subtotal;
            }
            return (float) ($item->harga ?? 0) * (int) ($item->qty ?? 0);
        });

        $delivery = (float) ($order->ongkir ?? $order->delivery ?? $order->biaya_kirim ?? 0);
        $total = isset($order->total) && (float) $order->total > 0
            ? (float) $order->total
            : ($subtotal + $delivery);

        if ($delivery === 0.0 && $total > $subtotal && $subtotal > 0) {
            $delivery = $total - $subtotal;
        }

        return view('admin.invoice', compact('order', 'subtotal', 'delivery', 'total'));
    }

    public function productOrder()
    {
        $orders = Order::with('items')->latest()->get();

        if (view()->exists('admin.product-order')) {
            return view('admin.product-order', compact('orders'));
        }

        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        $orders = Order::latest()->get();

        if (view()->exists('admin.customers')) {
            return view('admin.customers', compact('orders'));
        }

        return view('admin.orders', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        $order = Order::findOrFail($id);

        if (in_array($order->status, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', 'Status pesanan sudah final (' . $order->status . ').');
        }

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Status pesanan berhasil diubah menjadi ' . $order->status . '.');
    }

    public function cancel($id)
    {
        $order = Order::findOrFail($id);

        if (in_array($order->status, ['Selesai', 'Dibatalkan'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        $order->status = 'Dibatalkan';
        $order->save();

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function simulatePayment(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:paid,failed,expired,reset',
            'metode_pembayaran' => 'nullable|string|max:50',
        ]);

        $order = Order::findOrFail($id);
        $action = $request->input('payment_status');
        $metode = $request->input('metode_pembayaran');

        $updates = [];

        if (!empty($metode) && Schema::hasColumn('orders', 'metode_pembayaran')) {
            $updates['metode_pembayaran'] = $metode;
        }

        $now = Carbon::now();

        if ($action === 'paid') {
            $refCode = (Schema::hasColumn('orders', 'reference_code') && !empty($order->reference_code))
                ? $order->reference_code
                : ('SBX-' . strtoupper(uniqid()));

            foreach (['status_pembayaran', 'payment_status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $updates[$col] = 'paid';
                }
            }
            if (Schema::hasColumn('orders', 'reference_code')) {
                $updates['reference_code'] = $refCode;
            }
            if (Schema::hasColumn('orders', 'paid_at')) {
                $updates['paid_at'] = $order->paid_at ?: $now;
            }
            if (Schema::hasColumn('orders', 'status') && in_array($order->status, ['Menunggu', 'Pending'])) {
                $updates['status'] = 'Diproses';
            }

            $message = 'Simulasi pembayaran berhasil: status diubah menjadi Lunas (Paid) [' . $refCode . '].';
        } elseif ($action === 'failed') {
            foreach (['status_pembayaran', 'payment_status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $updates[$col] = 'failed';
                }
            }
            if (Schema::hasColumn('orders', 'paid_at')) {
                $updates['paid_at'] = null;
            }

            $message = 'Simulasi pembayaran gagal (Failed) tercatat.';
        } elseif ($action === 'expired') {
            foreach (['status_pembayaran', 'payment_status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $updates[$col] = 'expired';
                }
            }
            if (Schema::hasColumn('orders', 'paid_at')) {
                $updates['paid_at'] = null;
            }

            $message = 'Simulasi pembayaran kedaluwarsa (Expired) tercatat.';
        } else {
            foreach (['status_pembayaran', 'payment_status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $updates[$col] = 'pending';
                }
            }
            if (Schema::hasColumn('orders', 'paid_at')) {
                $updates['paid_at'] = null;
            }

            $message = 'Status pembayaran direset menjadi Belum Bayar.';
        }

        if (!empty($updates)) {
            $order->forceFill($updates)->save();
        }

        return redirect()->back()->with('success', $message);
    }

    private function syncMidtransPaymentStatus(Order $order): void
    {
        $serverKey = trim((string) config('midtrans.server_key', ''));
        $isProduction = (bool) config('midtrans.is_production', false);

        if ($serverKey === '' || empty($order->reference_code)) {
            return;
        }

        $currentPayment = $order->status_pembayaran ?? $order->payment_status ?? null;
        if (in_array($currentPayment, ['paid', 'settlement', 'lunas'], true)) {
            return;
        }

        $baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $url = $baseUrl . '/v2/' . urlencode($order->reference_code) . '/status';

       try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->get($url);

            if (!$response->successful()) {
                return;
            }

            Log::info('Respons Midtrans status', [
                'order_id'       => $order->kode_order,
                'body'           => $response->json(),
                'reference_code' => $order->reference_code,
                'http_status'    => $response->status(),
                'tx_status'      => $response->json('transaction_status'),
                'fraud_status'   => $response->json('fraud_status'),
            ]);

            $data = $response->json();
            $txStatus = $data['transaction_status'] ?? null;
            $fraudStatus = $data['fraud_status'] ?? null;

            $isPaid = ($txStatus === 'settlement')
                || ($txStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'));

            if ($isPaid) {
                $updates = [];
                $now = Carbon::now();

                foreach (['status_pembayaran', 'payment_status'] as $col) {
                    if (Schema::hasColumn('orders', $col)) {
                        $updates[$col] = 'paid';
                    }
                }

                if (Schema::hasColumn('orders', 'paid_at')) {
                    $updates['paid_at'] = $order->paid_at ?: $now;
                }

                if (Schema::hasColumn('orders', 'status') && in_array($order->status, ['Menunggu', 'Pending'])) {
                    $updates['status'] = 'Diproses';
                }

                if (!empty($updates)) {
                    $order->forceFill($updates)->save();
                }
            } elseif (in_array($txStatus, ['expire', 'cancel', 'deny', 'failure'], true)) {
                $mappedStatus = $txStatus === 'expire' ? 'expired' : 'failed';
                $updates = [];

                foreach (['status_pembayaran', 'payment_status'] as $col) {
                    if (Schema::hasColumn('orders', $col)) {
                        $updates[$col] = $mappedStatus;
                    }
                }

                if (!empty($updates)) {
                    $order->forceFill($updates)->save();
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal sinkronisasi status Midtrans', [
                'order_id'       => $order->kode_order,
                'reference_code' => $order->reference_code,
                'error'          => $e->getMessage(),
            ]);
        }
    }
}