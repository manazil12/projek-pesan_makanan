<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class ShopDetailsController extends Controller
{
    public function index(Request $request)
    {
        $menuId = $request->query('id');

        $menu = $menuId
            ? Menu::find($menuId)
            : Menu::first();

        abort_if(!$menu, 404, 'Menu tidak ditemukan.');

        return view('landing.shop-details', compact('menu'));
    }
}