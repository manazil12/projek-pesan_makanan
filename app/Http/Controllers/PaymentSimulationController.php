<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentSimulationController extends Controller
{
    public function show(Order $order)
    {
        $order->load('items');

        return view('landing.payment-simulate', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $action = $request->input('action', 'success');

        if ($action === 'success') {
            $order->update([
                'status_pembayaran' => 'paid',
                'paid_at'           => now(),
                'status'            => $order->status === 'Menunggu' ? 'Diproses' : $order->status,
            ]);

            return redirect()
                ->route('order.tracking', ['kode' => $order->kode_order])
                ->with('success', 'Pembayaran ' . strtoupper($order->metode_pembayaran) . ' berhasil (Simulasi).');
        }

        $order->update([
            'status_pembayaran' => 'failed',
        ]);

        return redirect()
            ->route('order.tracking', ['kode' => $order->kode_order])
            ->with('error', 'Pembayaran dibatalkan/gagal (Simulasi).');
    }
}