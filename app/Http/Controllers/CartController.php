<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = collect($cart);
        $subtotal = $cartItems->sum(fn ($item) => $item['harga'] * $item['qty']);

        return view('landing.cart', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                'id'        => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'kategori'  => $menu->kategori ?? 'Menu',
                'harga'     => $menu->harga,
                'foto'      => $menu->foto,
                'qty'       => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart')->with('success', $menu->nama_menu . ' ditambahkan ke keranjang.');
    }

    public function updateQty(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $qty = max(1, (int) $request->input('qty', 1));
            $cart[$id]['qty'] = $qty;
            session()->put('cart', $cart);
        }

        return response()->json(['status' => 'ok']);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart');
    }
}