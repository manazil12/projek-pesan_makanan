@extends('landing.layouts.app')

@section('content')
    @php
        $namaMenu = $menu->nama_menu ?? $menu->nama ?? 'Menu';
        $hargaMenu = (float) ($menu->harga ?? 0);
        $deskripsiMenu = $menu->deskripsi ?? 'Menu pilihan segar dari toko kami.';
        $rawFoto = $menu->foto ?? $menu->gambar ?? null;

        if ($rawFoto) {
            $cleanFoto = ltrim($rawFoto, '/');
            if (\Illuminate\Support\Str::startsWith($cleanFoto, ['http://', 'https://'])) {
                $srcFotoUtama = $cleanFoto;
            } elseif (\Illuminate\Support\Str::startsWith($cleanFoto, ['storage/', 'assets/', 'assetss/', 'images/'])) {
                $srcFotoUtama = asset($cleanFoto);
            } else {
                $srcFotoUtama = asset('storage/menu-foto/' . $cleanFoto);
            }
        } else {
            $srcFotoUtama = asset('assetss/img/inner/slide-detail 1.jpg');
        }

        $tersedia = isset($menu->stok) ? ((int) $menu->stok > 0) : true;
    @endphp

    <!-- Bagian Hero Mulai -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    {{ $namaMenu }}
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('shop') }}">
                            Menu
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        {{ $namaMenu }}
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/img/home-1/home-shape-start.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/img/home-1/home-shape-end.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- Bagian Produk -->
    <section class="shop-section position-relative z-1 fix section-padding pb-0">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="shop-big-details me-lg-5 wow fadeInDown" data-wow-delay="0.3s">
                        <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff"
                            class="swiper mySwiper2 mb-3">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ $srcFotoUtama }}" alt="{{ $namaMenu }}" class="w-100" style="object-fit: cover;">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 2.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 3.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide-big">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 5.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ $srcFotoUtama }}" alt="{{ $namaMenu }}" style="object-fit: cover;">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 2.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 3.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="thumbSlide">
                                        <img src="{{ asset('assetss/img/inner/slide-detail 5.jpg') }}" alt="{{ $namaMenu }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="shop-details-right">
                        <h4 class="text-black mb-1 wow fadeInUp" data-wow-delay="0.1s">{{ $namaMenu }}</h4>
                        <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-3 wow fadeInUp"
                            data-wow-delay="0.2s">
                            <div class="d-flex gap-1">
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                <i class="fa-solid fa-star fs-16 text3-clr"></i>
                            </div>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.3s">(4,8 Ulasan)</span>
                            <span class="fs-14 wow fadeInUp" data-wow-delay="0.4s">Tulis Ulasan</span>
                        </div>
                        <h5 class="theme3-clr mb-2 wow fadeInUp" data-wow-delay="0.1s">
                            Rp {{ number_format($hargaMenu, 0, ',', '.') }}
                        </h5>
                        <div class="d-flex align-items-center gap-1 mb-xl-3 mb-2 fs-18 wow fadeInUp"
                            data-wow-delay="0.5s">
                            Ketersediaan:
                            <span class="theme3-clr">{{ $tersedia ? 'Tersedia' : 'Habis' }}</span>
                        </div>
                        <p class="text-clr mb-30 fs-16 wow fadeInUp" data-wow-delay="0.6s">
                            {{ $deskripsiMenu }}
                        </p>

                        <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                            @csrf
                            <!-- Pengatur Jumlah -->
                            <div class="mb-30 wow fadeInUp" data-wow-delay="0.7s">
                                <h6 class="text-black mb-2">Jumlah</h6>
                                <div class="quantity-wrapper d-inline-flex align-items-center">
                                    <button type="button" class="quantityDecrement">-</button>
                                    <input type="text" name="qty" value="1" readonly>
                                    <button type="button" class="quantityIncrement">+</button>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-xl-3 gap-2 flex-wrap mb-40 wow fadeInUp"
                                data-wow-delay="0.8s">
                                <button type="submit" class="theme-btn h-44px">
                                    <img src="{{ asset('assets/img/icons/cart.png') }}" alt="img"> Tambah ke Keranjang
                                </button>
                                <a href="{{ route('about') }}"
                                    class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14 ">
                                    <img src="{{ asset('assets/img/icons/hart.png') }}" alt="img">
                                    <span class="theme-clr">Tambah ke Wishlist</span>
                                </a>
                            </div>
                        </form>

                        <div class="d-flex align-items-center gap-3 flex-wrap wow fadeInUp" data-wow-delay="0.9s">
                            <h6 class="text-black mb-2">Bagikan:</h6>
                            <div class="soical-gray d-flex align-items-center gap-2">
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-facebook-f fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-twitter fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-instagram fs-18"></i>
                                </a>
                                <a href="javascript:void(0)" class="social">
                                    <i class="fa-brands fa-pinterest-p fs-18"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>

    <!--- Bagian Deskripsi Produk -->
    <section class="shop-description-section fix section-padding pt-0">
        <div class="container pt-100">
            <div class="shop-description_inner">
                <ul class="nav d-flex flex-wrap align-items-center nav-tabs border-0 mb-4" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0 active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                            type="button" role="tab" aria-controls="home" aria-selected="true">
                            Deskripsi Produk
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="false">
                            Spesifikasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link p-0" id="profile-tab01" data-bs-toggle="tab" data-bs-target="#profile01"
                            type="button" role="tab" aria-controls="profile01" aria-selected="false">
                            (4) Ulasan
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            {{ $deskripsiMenu }}
                        </p>
                        <h4 class="mb-1 text-black">Keunggulan Menu</h4>
                        <ul class="d-flex flex-column before-list">
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Dibuat dari bahan pilihan berkualitas</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Diproses higienis dan segar setiap hari</li>
                            <li class="position-relative fs-16 text-black d-flex align-items-center">Cita rasa pas untuk camilan maupun jamuan</li>
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Nama Menu: {{ $namaMenu }} — Harga: Rp {{ number_format($hargaMenu, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="tab-pane fade" id="profile01" role="tabpanel" aria-labelledby="profile-tab01">
                        <p class="fs-16 heading-font mb-sm-3 mb-2">
                            Belum ada ulasan tambahan untuk {{ $namaMenu }}.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection