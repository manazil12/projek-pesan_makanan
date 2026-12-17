@extends('landing.layouts.app')

@section('content')

    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Contact page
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
                        Contact page
                    </li>
                </ul>
            </div>
        </div>
       <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- contact hero start -->
    <section class="contact-section fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5 col-lg-6">
                    <div class="wow fadeInUp" data-wow-delay="0.9s">
                        <div class="section-title-style mb-30">
                            <h2 class="wow fadeInUp mb-sm-3 fw-bold fs-32 mb-2 white-clr text-black lh-1 fw-semibold text-capitalize text-capitalize"
                                data-wow-delay=".4s">
                                Get In Touch
                            </h2>
                            <p class="fs-16 wow fadeInUp" data-wow-delay="0.6s">
                                Punya pertanyaan, permintaan khusus, atau ingin memesan meja?
                            </p>
                        </div>
                        <form action="#0" class="billing-form reservation-form p-0">
                            <div class="row g-lg-4 g-3">
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nama Anda">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Email Anda">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Nomer Telephone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" placeholder="Alamat">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group m-0">
                                        <textarea name="message" rows="4" placeholder="Tulis Detail Pesananan"></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-4">
                                    <button type="button" class="theme-btn px-4 rounded-2">
                                        Send Us Message <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="ps-xl-4 d-flex flex-column gap-lg-4 gap-3">
                        <div class="card-effect contact-office-item d-flex align-items-sm-center align-items-start wow fadeInUp"
                            data-wow-delay="0.3s">
                            <div class="thumb w-100">
                                <img src="{{ asset('assetss/img/inner/contact-office1.jpg') }}" alt="img" class="w-100">
                            </div>
                            <div class="content py-2 px-2">
                                <h4 class="text-black fw-semibold mb-1">Head Office</h4>
                                <p class="fs-16 mb-md-3 mb-2">4517 Washington Ave. Manchester, Kentucky 39495</p>
                                <a href="{{ route('contact') }}"
                                    class="text-black fs-18 fw-semibold text-decoration-underline d-block mb-1">
                                    View on map
                                </a>
                                <a href="javascript:void(0)"
                                    class="d-flex text-call fs-16 fw-500 align-items-center gap-1">
                                    <i class="fa-solid fa-phone"></i> +999 3265 464968
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assetss/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
        <img src="{{ asset('assetss/img/inner-global-left.png') }}" alt="img"
            class="position-absolute bottom-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>
@endsection