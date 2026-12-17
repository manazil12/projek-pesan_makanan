<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();
        return view('admin.menucread', compact('menus'));
    }

    public function create()
    {
        return view('admin.menucreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'foto'      => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_menu' => 'required|min:2',
            'harga'     => 'required|numeric',
            'kategori'  => 'required|min:2',
            'deskripsi' => 'required|min:5',
        ]);

        $foto = $request->file('foto');
        $namaFoto = $foto->hashName();
        $foto->storeAs('menu-foto', $namaFoto, 'public');

        Menu::create([
            'foto'      => $namaFoto,
            'nama_menu' => $request->nama_menu,
            'harga'     => $request->harga,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin-menus.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function show(string $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menushow', compact('menu'));
    }

    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menuupdate', compact('menu'));
    }

    public function update(string $id, Request $request): RedirectResponse
    {
        $request->validate([
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_menu' => 'required|min:2',
            'harga'     => 'required|numeric',
            'kategori'  => 'required|min:2',
            'deskripsi' => 'required|min:5',
        ]);

        $menu = Menu::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($menu->foto && Storage::disk('public')->exists('menu-foto/' . $menu->foto)) {
                Storage::disk('public')->delete('menu-foto/' . $menu->foto);
            }

            $foto = $request->file('foto');
            $namaFoto = $foto->hashName();
            $foto->storeAs('menu-foto', $namaFoto, 'public');

            $menu->update([
                'foto'      => $namaFoto,
                'nama_menu' => $request->nama_menu,
                'harga'     => $request->harga,
                'kategori'  => $request->kategori,
                'deskripsi' => $request->deskripsi,
            ]);
        } else {
            $menu->update([
                'nama_menu' => $request->nama_menu,
                'harga'     => $request->harga,
                'kategori'  => $request->kategori,
                'deskripsi' => $request->deskripsi,
            ]);
        }

        return redirect()->route('admin-menus.index')->with('success', 'Data Berhasil Diubah');
    }

    public function destroy(string $id): RedirectResponse
    {
        $menu = Menu::findOrFail($id);

        if ($menu->foto && Storage::disk('public')->exists('menu-foto/' . $menu->foto)) {
            Storage::disk('public')->delete('menu-foto/' . $menu->foto);
        }

        $menu->delete();

        return redirect()->route('admin-menus.index')->with('success', 'Data Berhasil Dihapus.');
    }
    public function productGrid()
    {
    $menus = Menu::latest()->get();
    return view('admin.product-grid', compact('menus'));
    }

    public function productList()
    {
    $menus = Menu::latest()->get();
    return view('admin.product-list', compact('menus'));
    }
    public function productDetail(?string $id = null)
    {
    $menu = $id
        ? Menu::findOrFail($id)
        : Menu::latest()->first();

    $menus = Menu::latest()->get();

    return view('admin.product-detail', compact('menu', 'menus'));
    }
}
