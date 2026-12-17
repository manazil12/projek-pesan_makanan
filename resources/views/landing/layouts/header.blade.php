<div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="R" class="letters-loading">
                    R
                </span>
                <span data-text-preloader="O" class="letters-loading">
                    O
                </span>
                <span data-text-preloader="T" class="letters-loading">
                    T
                </span>
                <span data-text-preloader="I" class="letters-loading">
                    I
                </span>
                <span data-text-preloader="K" class="letters-loading">
                    K
                </span>
                <span data-text-preloader="U" class="letters-loading">
                    U
                </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!---- Menu Style 01 -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu_btn" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header border-bottom">
            <div class="offcanvas-title" id="offcanvasExampleLabel">
                <img src="{{ asset('assetss/img/logo/log-black.png') }}" alt="img">
            </div>
            <button type="button" class="w-32px h-32px rounded d-center theme-bg text-white" data-bs-dismiss="offcanvas"
                aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <div class="px-3">
                <ul class="menu-style-offcanvas d-flex flex-column gap-3">
                    <li class="has-toggle menu-thumb">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Home
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu has-homemenu">
                            <li>
                                <div class="homemenu-items px-4 pt-2 d-flex flex-column gap-1">
                                    <div class="homemenu">
                                        <a href="{{ route('home') }}"
                                            class="menu-inside fw-semibold text-black text-capitalize d-block">
                                            Home
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Shop
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="{{ route('shop') }}">Shop</a></li>
                            <li><a href="{{ route('food.detail') }}">Shop Details</a></li>
                            <li><a href="{{ route('cart') }}">Cart</a></li>
                            <li><a href="{{ route('checkout') }}">Checkout</a></li>
                            <li><a href="{{ route('order.tracking') }}">Order Tracking</a></li>
                        </ul>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Pages
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="offcanvas__contact mt-4">
                    <h4 class="mb-2">Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Jl. Pemuda No. 45, Semarang, Jawa Tengah</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="mailto:info@example.com"><span
                                        class="mailto:halotokorotikamu@gmail.com">halotokorotikamu@gmail.com</span></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Senin – Minggu, 08.00 – 21.00 WIB</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="tel:62 812-3456-7890" class="d-block">62 812-3456-7890</a>
                            </div>
                        </li>
                    </ul>
                    <div class="header-button mt-4">
                        <a href="{{ route('contact') }}"
                            class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                            Get Start
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!---- Menu Style 01 End -->

    <!-- Header Section Start -->
    @if (request()->routeIs('home'))
    <header id="header-sticky" class="header-1 white-variation">
        <div class="container">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button"
                            class="destop-bars  w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu_btn">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <a href="{{ route('contact') }}" class="d-sm-flex d-none align-items-center gap-lg-2 gap-1 text-white">
                            <i class="fa-solid fa-phone"></i>
                            <span class="">
                                <span class="fs-10 body-font lh-1 fw-semibold text-white d-block">Hubungi Kami:</span>
                                <span class="fs-15 body-font fw-semibold text-white d-block">62 812-3456-7890</span>
                            </span>
                        </a>
                    </div>
                    <div class="header-left">
                        <a href="{{ route('cart') }}"
                            class="d-lg-none d-flex tolly-icon-hover  tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('assetss/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center">02</span>
                        </a>
                        <div class="logo">
                            <a href="{{ route('home') }}" class="header-logo">
                                <img src="{{ asset('assetss/img/logo/logo-white.png') }}" alt="logo-img">
                            </a>
                        </div>
                    </div>
                    <div class="d-lg-flex d-none align-items-center gap-3">
                        <button type="button"
                            class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center">
                            <img width="20" src="{{ asset('assetss/img/icons/tolly.png') }}" alt="tolly-icon">
                            <span class="count-quan d-center">02</span>
                        </button>
                        <a href="{{ route('contact') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-4">
                            <i class="fa-regular fa-user"></i>
                            Log In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    @else
        <header id="header-sticky" class="header-1 header-style-inner white-variation" style="position: sticky; top: 0;">
            <div class="container">
                <div class="mega-menu-wrapper">
                    <div class="header-main">
                        <div class="header-left">
                            <div class="logo">
                                <a href="{{ route('home') }}" class="header-logo">
                                    <img src="{{ asset('assetss/img/logo/logo-white.png') }}" alt="logo-img">
                                </a>
                            </div>
                        </div>
                        <div class="mean__menu-wrapper d-none d-xl-block">
                            <div class="main-menu">
                                <nav>
                                    <ul>
                                        <li>
                                            <a href="{{ route('home') }}">Home</a>
                                        </li>
                                        <li class="has-dropdown">
                                            <a href="{{ route('shop') }}">
                                                Shop
                                                <i class="fa-regular fa-angle-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                <li><a href="{{ route('shop') }}">Shop</a></li>
                                                <li><a href="{{ route('food.detail') }}">Shop Details</a></li>
                                                <li><a href="{{ route('cart') }}">Cart</a></li>
                                                <li><a href="{{ route('checkout') }}">Checkout</a></li>
                                                <li><a href="{{ route('order.tracking') }}">Order Tracking</a></li>
                                            </ul>
                                        </li>
                                        <li class="has-dropdown">
                                            <a href="{{ route('about') }}">
                                                Pages
                                                <i class="fa-regular fa-angle-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                <li><a href="{{ route('about') }}">About Us</a></li>
                                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-xl-3 gap-2">
                            <a href="{{ route('contact') }}"
                                class="login-white theme-clr rounded-pill d-lg-flex d-none align-items-center justify-content-center gap-2 fw-bold fs-14 h-40px px-4">
                                <i class="fa-regular fa-user"></i>
                                Log In
                            </a>
                            <a href="{{ route('cart') }}"
                                class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center">
                                <img width="20" src="{{ asset('assetss/img/icons/tolly-theme.png') }}" alt="tolly-icon">
                                <span class="count-quan d-center">02</span>
                            </a>
                            <div class="language-area d-lg-flex d-none align-items-center">
                                <img src="{{ asset('assetss/img/icons/glob.png') }}" alt="img" class="globe">
                                <select>
                                    <option>Eng</option>
                                    <option>Ind</option>
                                </select>
                            </div>
                            <button type="button"
                                class="destop-bars d-xl-none w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                                data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu_btn">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    @endif