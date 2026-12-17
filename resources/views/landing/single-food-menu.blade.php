@extends('landing.layouts.app')

@section('content')

 <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Single Food Menu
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
                        <a href="{{ route('home') }}">
                            Pages
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        Single Food Menu
                    </li>
                </ul>
            </div>
        </div>
       <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- single food menu Section -->
    <section class="single-food-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4 mb-lg-5 mb-4">
                <div class="col-md-6">
                    <div class="single-food-inner">
                        <div class="mb-3">
                            <h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Special Menu</h3>
                            <img src="{{ asset('assetss/img/inner/single-menu-line.png') }}" alt="img">
                        </div>
                        <div class="d-flex flex-column gap-4">
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/roti keju.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                           Roti Keju
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 45.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                        Roti Empuk Hangat & Isian Keju Lumer
                                    </p>
                                </div>
                            </div>
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/3.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                           Strawberry Cake
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 55.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                       Bolu Lembut & Saus Stroberi Segar
                                    </p>
                                </div>
                            </div>
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/4.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Banana Cake
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 35.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                      Kue Pisang Harum & Krim Karamel Manis
                                    </p>
                                </div>
                            </div>
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/5.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                           Cheesecake
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 65.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                        Kue Keju Panggang Lembut & Creamy
                                    </p>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="single-food-inner">
                        <div class="mb-3">
                            <h3 class="text-black pb-lg-1 pb-0 fs-32 body-font fw-bold">Regular Menu</h3>
                            <img src="{{ asset('assetss/img/inner/single-menu-line.png') }}" alt="img">
                        </div>
                        <div class="d-flex flex-column gap-4">
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/6.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Croissant
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 35.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                        Pastry Renyah Berlapis & Gula Halus
                                    </p>
                                </div>
                            </div>
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/7.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Cromboloni
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 50.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                        Pastry Bundar Renyah & Lelehan Cokelat
                                    </p>
                                </div>
                            </div>
                           
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/1.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                           Waffles
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 50.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                        Wafel Panggang Gurih & Keju Daging Lumer
                                    </p>
                                </div>
                            </div>
                            <div class="special-coffe-item rounded d-flex align-items-sm-center gap-xxl-3 gap-2 wow fadeInDown"
                                data-wow-delay="0.1s">
                                <img width="50" height="50" src="{{ asset('assetss/img/home-4/brownies.jpg') }}" alt="img"
                                    class="rounded-circle">
                                <div class="menu-special-item w-100">
                                    <div
                                        class="menu-special-head w-100 d-flex flex-sm-nowrap flex-wrap align-items-center gap-xl-4 gap-2">
                                        <h4 class="text-dark body-font fw-500 text-capitalize min-w-230 text-nowrap">
                                            Brownies
                                        </h4>
                                        <span class="line w-100"></span>
                                        <h4 class="theme5-clr heading-font fw-semibold">Rp. 50.000</h4>
                                    </div>
                                    <p class="fs-14 text-black body-font">
                                       Cokelat Panggang Pekat & Lelehan Choco Chips
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <img src="{{ asset('assetss/img/toko3.jpg') }}" alt="img"
             style="max-width: 240px; height: auto; opacity: 0.9;"
            class="position-absolute bottom-0 start-0 float-bob-y pt-100 mt-4 mb-5 z-n1 d-sm-block d-none">
        <img src="{{ asset('assetss/img/toko4.jpg') }}" alt="img"
            style="max-width: 220px; height: auto;"
            class="position-absolute top-50 end-0 float-bob-y z-n1 d-sm-block d-none">
    </section>
@endsection