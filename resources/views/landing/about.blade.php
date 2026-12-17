 @extends('landing.layouts.app')

 @section('content')
 
<section class="breadcrumb-section position-relative fix bg-cover"
         style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    About us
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
                        About
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- About section start -->
    <section class="about-section position-relative section-padding fix">
        <div class="container">
            <div class="about-wrapper">
                <div class="row g-xxl-5 g-4 align-items-lg-center">
                    <div class="col-lg-4 col-md-4">
                        <div class="thumb img-hover wow fadeInUp" data-wow-delay="0.2s">
                            <img src="{{ asset('assetss/img/inner/aboutrotiku 2.jpg') }}" alt="img"
                                style="border-radius: 100px 20px 20px 20px;" class="w-100">
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8">
                        <div class="d-flex align-items-center gap-3 justify-content-between mb-40">
                            <div class="section-title-style1 section-title2 max-w-450">
                                <h6 class="heading-font-cormorant text-uppercase fw-bold text-dark mb-lg-3 mb-2">Quality
                                    service</h6>
                                <h2 class="wow fadeInUp heading-font-cormorant mb-sm-3 fw-bolder mb-2 white-clr text-black lh-1 fw-semibold text-capitalize text-capitalize"
                                    data-wow-delay=".3s">
                                    About Our Beakery
                                </h2>
                                <p class="fs-16 body-font wow fadeInUp" data-wow-delay=".5s">Setiap roti yang kami sajikan dipanggang segar setiap hari
                                    menggunakan bahan-bahan pilihan berkualitas. 
                                    Dari tekstur yang lembut hingga aroma mentega yang hangat, 
                                    kami menghadirkan cita rasa autentik untuk menemani sarapan, waktu santai,
                                    maupun momen spesial Anda bersama keluarga.</p>
                            </div>
                            <img src="{{ asset('assetss/img/home-2/about1-dine.png') }}" alt="icon" class="d-lg-block d-none">
                        </div>
                        <div class="row align-items-center g-lg-4 g-3">
                            <div class="col-lg-6">
                                <h4 class="fw-bolder text-dark mb-1 heading-font-cormorant">Jam Operasional</h4>
                                <p class="fs-16 mb-xl-3 mb-2 body-font wow fadeInUp" data-wow-delay=".5s">Kunjungi toko kami atau pesan langsung roti 
                                    hangat favorit Anda setiap hari..</p>
                                <h6 class="text-dark body-font fs-16 mb-30">Senin-Sabtu: 9 AM – 22 PM <br> Minggu: 9 AM –
                                    23 PM </h6>
                                <a href="{{ route('about') }}" class="theme-btn rounded-1 theme-opacity-10 text-uppercase fs-13 ">
                                    <span class="theme-clr">Hubungi Kami</span>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <div class="thumb img-hover max-w-350 ms-auto"
                                    style="border-radius: 20px 20px 100px 20px;">
                                    <img src="{{ asset('assetss/img/inner/aboutrotiku 1.jpg') }}" alt class="w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Text Slide start -->
    <section class="text-slider-section theme-bg py-3">
        <div class="sponsor-text-slide swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text1.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text-slide-flower.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text2.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text-slide-flower.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text3.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text-slide-flower.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text4.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text-slide-flower.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text5.png') }}" alt="img">
                    </div>
                </div>
                <div class="swiper-slide w-fit">
                    <div class="text-slide-item rounded-3">
                        <img src="{{ asset('assetss/img/home-2/text-slide-flower.png') }}" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="client-section z-1 position-relative pb-100 pt-80 fix">
        <div class="container">
            <div class="section-title-style1 mx-auto mb-40 max-w-450 text-center">
                <h3 class="wow fadeInUp text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                    Apa Kata Klien Tentang Layanan Kami
                </h3>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-lg-9">
                    <div class="testimonial-wrapper1">
                        <img src="{{ asset('assetss/img/flow-theme3.png') }}" alt="img" class="position-absolute"
                            style="top: -50px; left: -50px;">
                        <div class="swiper testimonial-slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('assetss/img/client-admin1.jpg') }}" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">• Produk Bagus! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“Produk berkualitas tinggi
                                                 dengan kemasan yang sangat baik. 
                                                 Makanan yang lezat. ”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('asset/img/admin1.jpg') }}" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Senior Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('assetss/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('assetss/img/client-admin1.jpg') }}" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Produk Bagus! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Produk berkualitas tinggi 
                                                dengan kemasan yang sangat baik.
                                                 Makanan yang lezat.”</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('assetss/img/admin1.jpg') }}" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Senior Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('assetss/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial-items style1 d-flex flex-md-nowrap flex-wrap align-items-center position-relative">
                                        <div class="testimonial-thumb rounded-20 position-relative">
                                            <img src="{{ asset('assetss/img/client-admin1.jpg') }}" alt="img" class="rounded-20">
                                        </div>
                                        <div class="content">
                                            <div class="d-flex gap-1 mb-2">
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                                <i class="fa-solid fa-star fs-16 ratting-clr"></i>
                                            </div>
                                            <h3 class="text-black mb-2 fw-semibold">Produk Bagus! Sangat Direkomendasikan!
                                            </h3>
                                            <p class="mb-lg-3 mb-2 fs-16 max-w-480">“ Produk berkualitas tinggi 
                                                dengan kemasan yang sangat baik. 
                                                Makanan yang lezat.</p>
                                            <div class=" gap-3 d-flex align-items-center">
                                                <img width="50" height="50" src="{{ asset('assetss/img/admin1.jpg') }}" alt="img"
                                                    class="rounded-circle">
                                                <div class="">
                                                    <h6 class="mb-0 fw-bold black-clr">
                                                        Annette Black
                                                    </h6>
                                                    <span class="fs-14 fw-500 pra-clr d-block">Senior Designer</span>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ asset('assetss/img/quote-white.png') }}" alt="img" class="quote-icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-dot dot-theme3"></div>
                    </div>
                </div>
                <div class="col-lg-3 mt-lg-0 mt-4">
                    <div class="theme3-bg text-center p-30 rounded-12 position-relative">
                        <img src="{{ asset('assetss/img/satisfied-like.png') }}" alt="icon" class="mb-30 pb-1">
                        <h5 class="mb-xl-2 text-white mb-1 fw-500">Klien yang puas</h5>
                        <h1 class="text-white fw-semibold">98%</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
 @endsection