@extends('landing.layouts.app')

@section('content')

    <section class="hero-section fix hero-style1 bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="hero-content1 z-1 pt-100 text-center">
                <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">Nikmati pilihan roti empuk, brownies, dan kue favorit untuk segala momen. </p>
                <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">Pesan Mudah. Sampai Hangat.</h2>
                <div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4 wow fadeInUp"
                    data-wow-delay="0.8s">
                    <form action="#" class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4">
                        <i class="fa-solid fa-location-dot"></i>
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text" placeholder="Enter delivery address">
                    </form>
                    <div class="d-flex align-items-center gap-xl-4 gap-3">
                        <div class="d-flex align-content-center gap-2 text-title fw-medium cursor-pointer">
                            <i class="fa-solid fa-location-crosshairs"></i> <span
                                class="d-sm-block fs-16 d-none fs-16 fw-medium text-title">Locate Me</span>
                        </div>
                        <button type="submit"
                            class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i> <span
                                class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Search</span>
                        </button>
                    </div>
                </div>
                <div
                    class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.5s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/brownies.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Brownies</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.6s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/roti keju.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Roti Keju</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.7s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/3.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Strawberry Cake</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.8s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/4.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Banana Cake</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                        data-wow-delay="0.9s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/5.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Chesscake</a></h6>
                    </div>
                    <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown" data-wow-delay="1s">
                        <a href="{{ route('shop') }}"
                            class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                            <img width="60" height="60" src="{{ asset('assetss/img/home-1/6.jpg') }}" alt="icon"
                                class="rounded-3 icon">
                        </a>
                        <h6 class="text-white pt-1"><a href="{{ route('shop') }}" class="text-white">Croissant</a>
                        </h6>
                    </div>
                </div>
            </div>
      <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="hero1-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Offer Section start -->
    <section class="offer-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <a href="{{ route('contact') }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('assetss/img/home-1/brownies1.jpg') }});" data-wow-delay="0.7s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 10% : Brow90</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                 <br>
                                Brownies
                            </h3>
                            <img src="{{ asset('assetss/img/home-1/brownies2.png') }}" alt="img"
                                class="position-absolute bottom-0 end-0 float-bob-y me-3">
                            <img src="{{ asset('assetss/img/home-1/text-price11.png') }}" alt="img">
                        </div>
                    </div>
                </a>
                <a href="{{ route('contact') }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix text-center h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('assetss/img/home-1/strawberry1.jpg') }});" data-wow-delay="0.9s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 15% : Kueku12</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                <!--stawberry cake-->
                            </h3>
                           
                        </div>
                    </div>
                </a>
                <a href="{{ route('contact') }}" class="col-sm-12 col-md-6 col-lg-4">
                    <div class="offer-card z-1 fix h-100 position-relative rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('asset/img/home-1/offer-bg3.png') }});" data-wow-delay="1s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Diskon 10%: Cr120</p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Croissant!! <br>
                            </h3>
                            <img src="{{ asset('assetss/img/home-1/text-price12.png') }}" alt="img">
                        </div>
                        <img src="{{ asset('assetss/img/home-1/h') }}" alt="img"
                            class="ani-circle position-absolute cir36">
                    </div>
                </a>
            </div>
        </div>
    </section>

@endsection