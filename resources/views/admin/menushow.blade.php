@extends('admin.layouts.app')

@section('content')
<div class="page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin-menus.index') }}">Menu Roti</a></li>
        <li class="breadcrumb-item active"><a href="javascript:void(0)">Detail Menu</a></li>
    </ol>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Menu Roti / Kue</h4>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <img src="{{ asset('storage/menu-foto/' . $menu->foto) }}"
                             alt="{{ $menu->nama_menu }}"
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 280px; object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 180px;">Nama Menu</th>
                                <td>: {{ strtoupper($menu->nama_menu) }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>: {{ strtoupper($menu->kategori) }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>: {{ $menu->deskripsi }}</td>
                            </tr>
                        </table>

                        <div class="mt-3">
                            <a href="{{ route('admin-menus.edit', $menu->id) }}" class="btn btn-md btn-warning">UBAH</a>
                            <a href="{{ route('admin-menus.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection