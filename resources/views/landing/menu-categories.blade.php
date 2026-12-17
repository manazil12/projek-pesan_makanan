@extends('landing.layouts.app')

@section('content')

<section class="breadcrumb-section position-relative fix bg-cover"
         style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Menu Categories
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
                        Menu Categories
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".4s">
        <div class="container">
            <div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
                <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Penawaran Super Enak
                </h2>
                <div>
                    <a href="{{ route('shop') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                        Show More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Brownies</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Brownies cokelat kaya rasa dengan bagian dalam yang lembut dan nyoklat, dipadukan lelehan cokelat dan potongan choco chips yang manis pas untuk camilan harian.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 50.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/brownies.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}"
                                    class="link-effect">Strawberry Cake</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Potongan kue lembut dengan lapisan krim segar dan saus stroberi manis asam, disajikan dengan topping buah stroberi segar di atasnya. Cocok dinikmati sebagai hidangan penutup atau teman santai.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 55.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/3.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Banana Cake</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Kue pisang lembut dengan aroma pisang matang yang harum dan lapisan topping manis di atasnya, nyaman dinikmati kapan saja.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 35.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/4.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Chesscake</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Kue keju bertekstur lembut dan creamy dengan cita rasa gurih-manis yang pas untuk pencinta dessert keju.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 65.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/5.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assetss/img/inner-global-oblet.png') }}" alt="img"
            class="position-absolute top-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>

    <!-- Popular Section start -->
    <section class="populars-section position-relative pb-80 pt-80 fix wow fadeInDown" data-wow-delay=".7s">
        <div class="container">
            <div class="section-title-style d-flex align-items-center justify-content-between flex-wrap gap-3 mb-40">
                <h2 class="wow fadeInUp white-clr text-black lh-1 fw-semibold" data-wow-delay=".3s">
                    Menu Malam Kami
                </h2>
                <div>
                    <a href="{{ route('shop') }}" class="theme-btn py-2 btn-outline-theme heading-font">
                        Show More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Waffles</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Waffles hangat dengan permukaan luar yang garing ringan dan bagian dalam yang empuk, enak dipadukan dengan aneka topping manis atau saus favorit kapan saja.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 50.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/1.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Cromboloni</a></h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Pastry berlapis berbentuk lingkaran renyah dengan balutan cokelat di atasnya, memberikan perpaduan tekstur crispy dan rasa manis yang menarik.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 50.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/7.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Croissant</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Pastry berlapis yang renyah di luar dan lembut di dalam dengan aroma mentega yang khas, cocok untuk sarapan maupun camilan.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp. 35.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/6.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="#0"
                                class="w-28px h-28px z-1 card-effect position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="most-popular-card bg-white card-effect smooth d-flex align-items-xxl-center justify-content-between gap-2 border rounded-12 p-xl-4 p-3 wow fadeInUp"
                        data-wow-delay="0.3s">
                        <div class="cont">
                            <h6 class="mb-lg-1 mb-1"><a href="{{ route('food.detail') }}" class="link-effect">Roti Keju</a>
                            </h6>
                            <p class="fs-15 mb-lg-2 mb-1 max-w-200 lh-base">Roti empuk dengan isian keju lumer bercita rasa gurih yang nikmat, nyaman disantap kapan saja.</p>
                            <h6 class="theme3-clr fs-16 fw-bold">Rp.45.000</h6>
                        </div>
                        <div class="thumb rounded-2 position-relative w-90px h-90px">
                            <img width="90" height="90" src="{{ asset('assetss/img/home-1/roti keju.jpg') }}" alt="img"
                                class="rounded-2">
                            <a href="{{ route('food.detail') }}"
                                class="w-28px h-28px z-1 position-absolute bottom-0 end-0 m-2 bg-white rounded d-center theme3-clr fs-14">
                                <i class="fa-solid fa-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assetss/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-0 end-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <img src="{{ asset('assetss/img/icons/f-chef2.png') }}" alt="img">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="thumb w-100 rounded-4">
                                <img src="{{ asset('assetss/img/inner/t-details-1.jpg') }}" alt="img" class="w-100 rounded-4">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="quick-view-content">
                                <h3 class="mb-2 fw-semibold">Chess Mashala</h3>
                                <p class="fs-16 text-clr mb-lg-4 mb-3">
                                    Reprehenderit quibusdam dignissimos assumenda, sapiente eos repudiandae quas tempora
                                    voluptate totam corrupti deleniti ipsa iste quo impedit dolorem ullam temporibus
                                    nisi eum.
                                </p>
                                <h5 class="fw-500 mb-1">Size</h5>
                                <div class="d-flex align-items-center gap-2 mb-lg-4 mb-3">
                                    <div class="size_available active w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                    <div class="size_available w-40px h-40px rounded-circle d-center">
                                        S
                                    </div>
                                </div>
                                <div class="d-flex gap-lg-2 gap-1 mb-lg-4 mb-3">
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('assetss/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Grilled
                                                Platter</a>
                                            <div class="fs-16 theme3-clr fw-bold">$19.00</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('assetss/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Eggstasy
                                                Omelet</a>
                                            <div class="fs-16 theme3-clr fw-bold">$14.00</div>
                                        </div>
                                    </div>
                                    <div
                                        class="view-new-cart d-flex flex-column align-items-center align-items-center gap-2 py-lg-3 py-2 px-1">
                                        <a href="javascript:void(0)" class="thumb card-effect w-80px h-80px rounded-2">
                                            <img src="{{ asset('assetss/img/inner/shop-grilled1.jpg') }}" alt="img"
                                                class="w-100 rounded-2">
                                        </a>
                                        <div class="content">
                                            <a href="javascript:void(0)"
                                                class="fs-14 mb-1 fw-semibold text-black lh-1 d-block">Scramble
                                                Shine</a>
                                            <div class="fs-16 theme3-clr fw-bold">$36.00</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 d-flex flex-wrap align-items-center gap-xxl-2 gap-1">
                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                        <button type="button" class="quantityDecrement">-</button>
                                        <input type="text" value="1" readonly>
                                        <button type="button" class="quantityIncrement">+</button>
                                    </div>
                                    <a href="{{ route('cart') }}" class="theme-btn fs-14 px-3 text-nowrap">
                                        Buy Now
                                    </a>
                                    <h3 class="fw-semibold mt-2 text-end px-3">$541</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection