<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->latest()->get();
        $categories = Menu::select('kategori')->distinct()->pluck('kategori');

        return view('landing.shop', compact('menus', 'categories'));
    }
}