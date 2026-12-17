<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($request->filled('kode')) {
            $kode = trim($request->kode);
            $order = (clone $query)->where('kode_order', $kode)->first()
                ?? (clone $query)->where('kode_order', ltrim($kode, '#'))->first()
                ?? (clone $query)->where('kode_order', '#' . ltrim($kode, '#'))->first();
        } elseif (session()->has('last_order_id')) {
            $order = (clone $query)->find(session('last_order_id'));
        } else {
            $order = (clone $query)->latest()->first();
        }

        $subtotal = $order ? (int) $order->items->sum('subtotal') : 0;
        $delivery = $order && $subtotal > 0 ? 2000 : 0;
        $pajak = 0;
        $total = $order ? (int) ($order->total ?? ($subtotal + $delivery + $pajak)) : 0;

        return view('landing.order-tracking', compact(
            'order',
            'subtotal',
            'delivery',
            'pajak',
            'total'
        ));
    }
}