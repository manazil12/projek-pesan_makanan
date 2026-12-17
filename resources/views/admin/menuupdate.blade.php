@extends('admin.layouts.app')

@section('content')
<div class="page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin-menus.index') }}">Menu Roti</a></li>
        <li class="breadcrumb-item active"><a href="javascript:void(0)">Ubah Menu</a></li>
    </ol>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Ubah Menu Roti / Kue</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin-menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">FOTO SAAT INI</label>
                        <div class="mb-2">
                            <img src="{{ asset('storage/menu-foto/' . $menu->foto) }}"
                                 alt="{{ $menu->nama_menu }}"
                                 class="rounded"
                                 style="width: 140px;">
                        </div>
                        <label class="form-label fw-bold">GANTI FOTO MENU (OPSIONAL)</label>
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto">
                        @error('foto')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">NAMA MENU</label>
                        <input type="text" class="form-control @error('nama_menu') is-invalid @enderror"
                            name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" placeholder="Masukkan Nama Roti / Kue">
                        @error('nama_menu')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">HARGA</label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                            name="harga" value="{{ old('harga', $menu->harga) }}" placeholder="Contoh: 25000">
                        @error('harga')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">KATEGORI</label>
                        <input type="text" class="form-control @error('kategori') is-invalid @enderror"
                            name="kategori" value="{{ old('kategori', $menu->kategori) }}" placeholder="Contoh: Roti Manis, Pastry, Cake">
                        @error('kategori')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">DESKRIPSI</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                            name="deskripsi" rows="4" placeholder="Masukkan Deskripsi Menu">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-md btn-primary">PERBARUI</button>
                    <a href="{{ route('admin-menus.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection