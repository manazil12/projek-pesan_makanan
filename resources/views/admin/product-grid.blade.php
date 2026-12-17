@extends('admin.layouts.app')

@section('content')
    <div class="page-titles">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Shop</a></li>
            <li class="breadcrumb-item active"><a href="javascript:void(0)">Product Grid</a></li>
        </ol>
    </div>

    <div class="row">
        @forelse ($menus as $menu)
            <div class="col-xl-3 col-lg-6 col-sm-6">
                <div class="card">
                    <div class="card-body">
                        <div class="new-arrival-product">
                            <div class="new-arrivals-img-contnent">
                                <a href="{{ route('admin.product-detail', $menu->id) }}">
                                    <img class="img-fluid w-100"
                                         style="height: 240px; object-fit: cover;"
                                         src="{{ $menu->foto ? asset('storage/menu-foto/' . $menu->foto) : asset('assets/images/product/1.jpg') }}"
                                         alt="{{ $menu->nama_menu }}">
                                </a>
                            </div>
                            <div class="new-arrival-content text-center mt-3">
                                <h4>
                                    <a href="{{ route('admin.product-detail', $menu->id) }}">{{ $menu->nama_menu }}</a>
                                </h4>
                                <p class="text-muted small mb-1">{{ $menu->kategori }}</p>
                                <ul class="star-rating">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <span class="price">Rp. {{ number_format((float) $menu->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <p class="mb-3">Belum ada data menu.</p>
                        <a href="{{ route('admin-menus.create') }}" class="btn btn-primary">Tambah Menu</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="footer">
        <div class="copyright">
            <p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> 2023</p>
        </div>
    </div>
@endsection