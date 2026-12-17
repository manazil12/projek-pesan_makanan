@extends('landing.layouts.app')

@section('content')

   <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Shop Page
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
                        Shop Page
                    </li>
                </ul>
            </div>
        </div>
      <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!--- SHop Section -->
    <section class="shop-section position-relative z-1 fix section-padding">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
                        <h4 class="mb-3">Categories</h4>
                        <div class="d-flex flex-column gap-3">
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Brownies
                                </span>
                                <span class="fs-13 text-clr">(25)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Banana Cake
                                </span>
                                <span class="fs-13 text-clr">(35)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Strawberry cake
                                </span>
                                <span class="fs-13 text-clr">(17)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Fast Food
                                </span>
                                <span class="fs-13 text-clr">(12)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Lunch
                                </span>
                                <span class="fs-13 text-clr">(50)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Dinner
                                </span>
                                <span class="fs-13 text-clr">(23)</span>
                            </a>
                            <a href="{{ route('shop') }}"
                                class="d-flex w-100 link-effect align-items-center justify-content-between border-bottom pb-3">
                                <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                    <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                    Special Menu
                                </span>
                                <span class="fs-13 text-clr">(16)</span>
                            </a>
                        </div>
                    </div>
                    <div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
                        <h4 class="mb-3">Categories</h4>
                        <div
                            class="d-flex flex-wrap gap-3 justify-content-center border-bottom pb-xl-4 pb-2 mb-xl-4 mb-2">
                            <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                Breakfast
                            </span>
                            <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                Delivery
                            </span>
                            <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                Special Menu
                            </span>
                            <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                Online Food
                            </span>
                            <span class="d-flex align-items-center gap-1 fs-15 text-clr">
                                <img src="{{ asset('assetss/img/icons/shop-check.png') }}" alt="img">
                                Delicia's Food
                            </span>
                        </div>
                        <h4 class="mb-3">Filter By Price</h4>
                        <div class="price-range-wrapper">
                            <div class="slider-container">
                                <input type="range" id="min-slider" class="slider" min="130" max="500" value="130">
                                <input type="range" id="max-slider" class="slider" min="130" max="500" value="250">
                            </div>
                            <div class="price-text pt-4 d-flex gap-3">
                                <label for="amount">Price:</label>
                                <input type="text" id="amount" readonly style="border:0;">
                            </div>
                        </div>
                    </div>
                    <div class="shop-category cmn-shadow-shop mb-xxl-4 mb-3">
                        <h4 class="mb-3">Menu Palig populer</h4>
                        <div class="d-flex flex-column gap-sm-3 gap-2">
                            <div class="d-flex align-items-center gap-xl-3 gap-2">
                                <a href="{{ route('food.detail') }}" class="thumb card-effect w-80px h-80px rounded-2">
                                    <img src="{{ asset('assetss/img/inner/brownies.jpg') }}" alt="img" class="w-100 rounded-2">
                                </a>
                                <div class="content">
                                    <a href="{{ route('food.detail') }}" class="fs-16 fw-semibold text-black">Brownies</a>
                                    <div class="d-flex gap-1 mb-1">
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 text3-clr"></i>
                                    </div>
                                    <div class="fs-16 theme3-clr fw-bold">Rp 50.000</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-xl-3 gap-2">
                                <a href="{{ route('food.detail') }}" class="thumb card-effect w-80px h-80px rounded-2">
                                    <img src="{{ asset('assetss/img/inner/7.jpg') }}" alt="img" class="w-100 rounded-2">
                                </a>
                                <div class="content">
                                    <a href="{{ route('food.detail') }}" class="fs-16 fw-semibold text-black">Croisant</a>
                                    <div class="d-flex gap-1 mb-1">
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 text3-clr"></i>
                                    </div>
                                    <div class="fs-16 theme3-clr fw-bold">Rp 45.000</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-xl-3 gap-2">
                                <a href="{{ route('food.detail') }}" class="thumb card-effect w-80px h-80px rounded-2">
                                    <img src="{{ asset('assetss/img/inner/3.jpg') }}" alt="img" class="w-100 rounded-2">
                                </a>
                                <div class="content">
                                    <a href="{{ route('food.detail') }}" class="fs-16 fw-semibold text-black">Strawberry Cake
                                        </a>
                                    <div class="d-flex gap-1 mb-1">
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                        <i class="fa-solid fa-star fs-16 text3-clr"></i>
                                    </div>
                                    <div class="fs-16 theme3-clr fw-bold">Rp 45.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div
                        class="shop-filter-area border rounded-2 py-3 px-3 d-flex align-items-center justify-content-between flex-wrap gap-3 mb-xxl-4 mb-3">
                        <span class="fs-15 text-clr">Showing 1–16 of 38 results</span>
                        <div class="d-flex align-items-center shop-filter-inner">
                            <select name="sorting">
                                <option value="0">
                                    Default Sorting
                                </option>
                                <option value="0">
                                    001
                                </option>
                                <option value="0">
                                    002
                                </option>
                            </select>
                            <ul class="nav d-flex flex-nowrap align-items-center gap-3 nav-tabs border-0" id="myTab"
                                role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link p-0 border-0 active" id="home-tab" data-bs-toggle="tab"
                                        data-bs-target="#home" type="button" role="tab" aria-controls="home"
                                        aria-selected="true">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 1H1V8H8V1Z" stroke="#353844" stroke-width="1.4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M19 1H12V8H19V1Z" stroke="#353844" stroke-width="1.4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M19 12H12V19H19V12Z" stroke="#353844" stroke-width="1.4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M8 12H1V19H8V12Z" stroke="#353844" stroke-width="1.4"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link p-0 border-0" id="profile-tab" data-bs-toggle="tab"
                                        data-bs-target="#profile" type="button" role="tab" aria-controls="profile"
                                        aria-selected="false">
                                        <svg width="24" height="18" viewBox="0 0 24 18" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M7.33333 2H22.5M7.33333 9H22.5M7.33333 16H22.5M1.5 2H1.51167M1.5 9H1.51167M1.5 16H1.51167"
                                                stroke="#353844" stroke-width="2.33333" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="row g-xxl-4 g-xl-3 g-2">
                                @forelse ($menus as $menu)
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="restaurant-card rounded-4 overflow-hidden restaurant-card_text position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                            data-wow-delay="0.3s">
                                            <a href="{{ route('food.detail', ['id' => $menu->id]) }}" class="thumb rounded-top-3 d-block position-relative">
                                                <img src="{{ asset('storage/menu-foto/' . $menu->foto) }}"
                                                     alt="{{ $menu->nama_menu }}"
                                                     class="w-100"
                                                     style="height: 200px; object-fit: cover;">
                                            </a>
                                            <div class="position-absolute z-1 top-0 theme3-bg fs-12 py-1 lh-base ps-2 pe-3 text-white heading-font fw-500 d-inline-flex align-items-center gap-1"
                                                style="border-bottom-right-radius: 20px;">
                                                {{ $menu->kategori }}
                                            </div>
                                            <div class="cont py-3 px-xxl-4 px-3">
                                                <h6 class="mb-2">
                                                    <a href="{{ route('food.detail', ['id' => $menu->id]) }}" class="text-black link-effect">
                                                        {{ $menu->nama_menu }}
                                                    </a>
                                                </h6>
                                                <div class="d-flex gap-2 align-items-center mb-2">
                                                    <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                        <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                            <i class="fa-solid fa-star"></i>
                                                        </div>
                                                        <span><span class="text-black">4.8</span> (32)</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                        <i class="fa-regular fa-clock"></i> 20-30 mins
                                                    </div>
                                                </div>
                                                <p class="fs-12 mb-3 lh-18">
                                                    {{ $menu->deskripsi }}
                                                </p>
                                                <div class="d-flex align-items-center gap-sm-3 gap-2 flex-wrap">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span class="theme3-clr fw-semibold fs-16">
                                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                                        </span>
                                                    </div>
                                                    <form action="{{ route('cart.add', $menu->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="theme-btn">
                                                            Add To Cart
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-info text-center mb-0">
                                            Belum ada menu yang ditambahkan oleh admin.
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <ul class="pagination d-flex align-items-center gap-1 justify-content-center flex-wrap mt-40">
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-14 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                                Previous Page
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg active">
                                1
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                                2
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                                3
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-17 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                                4
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('shop') }}"
                                class="fs-14 fw-semibold text-black py-2 px-3 text-center rounded-2 pagination-bg">
                                Next Page
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <img src="{{ asset('assetss/img/inner-global-left.png') }}" alt="img"
            class="position-absolute bottom-0 start-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
        <img src="{{ asset('assetss/img/inner-global-chess.png') }}" alt="img"
            class="position-absolute top-0 end-0 float-bob-y pt-100 mt-4 z-n1 d-sm-block d-none">
    </section>
@endsection