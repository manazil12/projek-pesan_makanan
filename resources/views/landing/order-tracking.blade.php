@extends('landing.layouts.app')

@section('content')
<section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h3 class="white-clr fs-1 fw-semibold text-center heading-font mb-2">
                    Lacak Pesanan Anda
                </h3>
                <p class="fs-16 text-white text-center mb-xxl-4 mb-3">
                    Dapatkan pembaruan real-time tentang status pengiriman Anda
                </p>
                <form action="{{ route('order.tracking') }}" method="GET"
                    class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4">
                    <div class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4 w-100">
                        <input name="kode" value="{{ request('kode') }}"
                            class="fs-14 w-100 py-2 px-2 border-0" type="text"
                            placeholder="Masukkan Nomor Pesanan (contoh: #0001)">
                    </div>
                    <div class="d-flex align-items-center gap-xl-4 gap-3">
                        <button type="submit"
                            class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                            <i class="fa-solid fa-magnifying-glass fs-14"></i>
                            <span class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <img src="{{ asset('assetss/img/home-1/1.png') }}" alt="img" class="bread-shape-start position-absolute">
        <img src="{{ asset('assetss/img/home-1/toko1.png') }}" alt="img"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Traking order start -->
    <section class="reservation-section fix section-padding position-relative">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($order)
                @php
                    $subtotal = $subtotal ?? ($order->items?->sum('subtotal') ?? 0);
                    $delivery = $delivery ?? ($subtotal > 0 ? 2000 : 0);
                    $pajak    = $pajak ?? 0;
                    $total    = $total ?? ($subtotal + $delivery + $pajak);

                    $statusOrder = $order->status ?? 'Menunggu';
                    $stepLevel = match ($statusOrder) {
                        'Selesai', 'Terkirim' => 7,
                        'Dikirim', 'Dalam Perjalanan' => 6,
                        'Sudah Diambil' => 5,
                        'Siap Diambil' => 4,
                        'Diproses', 'Sedang Disiapkan', 'Persiapan Makanan' => 3,
                        'Dikonfirmasi' => 2,
                        default => 1,
                    };
                    $progressPersen = (int) round(($stepLevel / 7) * 100);
                    $tanggalPesan = optional($order->created_at)->translatedFormat('d F Y, H:i') ?? '-';
                    $waktuSingkat = optional($order->created_at)->translatedFormat('d F, H.i') ?? '-';

                    $statusBayarRaw = $order->status_pembayaran ?? $order->payment_status ?? 'pending';
                    $statusBayarLabel = match ($statusBayarRaw) {
                        'paid', 'settlement', 'lunas' => 'Lunas',
                        'failed'                      => 'Gagal',
                        'expired'                     => 'Kedaluwarsa',
                        default                       => 'Belum Bayar',
                    };
                    $metodeBayarLabel = match ($order->metode_pembayaran ?? null) {
                        'dana'      => 'DANA (E-Wallet)',
                        'shopeepay' => 'ShopeePay (E-Wallet)',
                        'bri'       => 'Bank BRI (Virtual Account)',
                        'cod'       => 'Bayar di Tempat (COD)',
                        default     => !empty($order->metode_pembayaran) ? strtoupper($order->metode_pembayaran) : '-',
                    };
                @endphp

                <div class="shadow-cus p-lg-5 p-sm-4 p-3 mb-40">
                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-xxl-5 mb-xl-4 mb-3">
                        <div>
                            <h4 class="text-black mb-1 lh-1">Pesanan {{ $order->kode_order }}</h4>
                            <span class="text-clr fs-16">Dipesan pada: {{ $tanggalPesan }}</span>
                        </div>
                        <div>
                            <h4 class="text-black mb-1 lh-1 fs-20">Pelanggan</h4>
                            <span class="text-clr fs-16">{{ $order->nama_pelanggan }} ({{ $order->no_hp }})</span>
                        </div>
                    </div>

                    <div class="progress-area mb-xxl-5 mb-xl-4 mb-3">
                        <div class="d-flex align-items-end justify-content-between gap-2 mb-2">
                            <h4 class="text-black fw-500 text-capitalize">Progres Pengiriman</h4>
                            <h4 class="text-black fw-500 text-capitalize">{{ $progressPersen }}%</h4>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar"
                                style="width: {{ $progressPersen }}%"
                                aria-valuenow="{{ $progressPersen }}" aria-valuemin="0"
                                aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 bg-gray-10 rounded py-2 px-3 mb-40">
                        <div>
                            <h6 class="fw-500 text-black lh-1 mb-1">Status: {{ $statusOrder }}</h6>
                            <span class="fs-14 text-clr">Lokasi: {{ $order->lokasi ?? '-' }}</span>
                        </div>
                    </div>

                    <h4 class="text-black mb-lg-4 mb-sm-3 mb-2">Linimasa Pesanan</h4>
                    <ul class="preparetion-traking">
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 1 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Dibuat</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Pesanan Anda telah diterima oleh sistem kami</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 2 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Pesanan Dikonfirmasi</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Kami telah mengonfirmasi pesanan dengan toko.</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 3 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Persiapan Pesanan</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Toko sedang menyiapkan pesanan Anda.</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 4 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Siap Diambil</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Pesanan Anda siap diambil oleh kurir pengiriman.</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 5 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Sudah Diambil</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Kurir kami sedang dalam perjalanan dari toko.</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 6 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Dalam Perjalanan</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Pesanan Anda sedang menuju lokasi Anda.</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                        <li class="d-flex position-relative gap-xxl-4 gap-xl-3 gap-2 {{ $stepLevel >= 7 ? 'active' : '' }}">
                            <i class="fa-solid fa-circle fs-20 text-clr"></i>
                            <div>
                                <h5 class="fw-500 fs-20 text-black mb-2 lh-1">Terkirim</h5>
                                <p class="fs-14 text-clr mb-1 lh-1">Anda telah menerima pesanan. Selamat menikmati!</p>
                                <p class="text-black fs-14 m-0">{{ $waktuSingkat }}</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="traking-order mb-60">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.4s">
                                <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Detail Pengiriman</h5>
                                <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                    <img width="40" height="40" src="{{ asset('assetss/img/inner/delivery-thumb01.png') }}" alt="img"
                                        class="rounded-circle">
                                    <div>
                                        <h5 class="text-black lh-1 fs-16">Fattah syach</h5>
                                        <div class="d-flex align-items-center gap-1 fs-14">
                                            ⭐ 4.6 (50 pengiriman)
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-10 fs-16 text-black rounded py-2 px-3 mb-3">
                                    Tujuan: {{ $order->lokasi ?? '-' }}
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                        <span class="fs-14 text-clr d-block lh-1 mb-1">Status Saat Ini</span>
                                        <span class="text-black fs-16 fw-semibold d-block">{{ $statusOrder }}</span>
                                    </div>
                                    <div class="bg-gray-10 py-2 px-3 rounded w-100">
                                        <span class="fs-14 text-clr d-block lh-1 mb-1">No. Telepon</span>
                                        <span class="text-black fs-16 fw-semibold d-block">{{ $order->no_hp }}</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('contact') }}"
                                        class="h-40px w-100 shadow-cus text-center py-1 px-2 text-black fs-16 fw-500">
                                        Telepon
                                    </a>
                                    <a href="{{ route('contact') }}"
                                        class="theme-btn w-100 justify-content-center fs-16 fw-500 h-40px">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="delivery-box-indetails h-100 shadow-cus rounded wow fadeInUp" data-wow-delay="0.6s">
                                <h5 class="fs-20 text-black fw-semibold mb-xl-3 mb-2">Toko</h5>
                                <div class="d-flex align-items-center gap-2 mb-xl-4 mb-3">
                                    <img width="40" height="40" src="{{ asset('assetss/img/inner/delivery-thumb02.png') }}" alt="img"
                                        class="rounded-circle">
                                    <div>
                                        <h5 class="text-black lh-1 fs-16">Rotiku</h5>
                                        <div class="d-flex align-items-center gap-1 fs-14">
                                            ⭐ 4.8 (Rating Tertinggi)
                                        </div>
                                    </div>
                                </div>
                                <ul class="bg-gray-10 gap-2 d-flex flex-column fs-16 text-black rounded p-xxl-4 p-3">
                                    <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                        <i class="fa-solid fa-circle text-clr"></i> Jalan Pahlawan no 45 Semarang
                                    </li>
                                    <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                        <i class="fa-solid fa-circle text-clr"></i> + 62 812-3456-7890
                                    </li>
                                    <li class="d-flex align-items-center gap-1 fs-16 text-black">
                                        <i class="fa-solid fa-circle text-clr"></i> Senin Sampai Sabtu, 09.00 pagi sampai 23.00
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="shadow-cus p-lg-5 p-sm-4 p-3">
                    <ul class="d-flex flex-column gap-xl-3 gap-2">
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Ringkasan Pesanan
                            <div class="theme-btn rounded-1 h-44px fw-semibold theme-opacity-10 text-capitalize fs-14">
                                <span class="theme-clr">{{ $statusOrder }}</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            ID Pesanan:
                            <span>{{ $order->kode_order }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Nama Pelanggan:
                            <span class="text-clr">{{ $order->nama_pelanggan }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Alamat / Lokasi:
                            <span class="text-clr">{{ $order->lokasi ?? '-' }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Status Pembayaran:
                            <span class="text-clr">{{ $statusBayarLabel }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Metode Pembayaran:
                            <span class="text-clr">{{ $metodeBayarLabel }}</span>
                        </li>
                        @if (!empty($order->reference_code))
                            <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                                Ref. Transaksi:
                                <span class="text-clr">{{ $order->reference_code }}</span>
                            </li>
                        @endif
                    </ul>

                    <div class="border-bottom my-xl-5 my-4"></div>

                    <ul class="d-flex flex-column gap-xl-3 gap-2">
                        <li class="d-flex align-items-center justify-content-between fs-20 fw-semibold text-black">
                            Item:
                        </li>
                        @forelse ($order->items as $item)
                            <li class="d-flex flex-wrap gap-1 align-items-center justify-content-between fs-16 fw-semibold text-black">
                                <div class="d-flex gap-2">
                                    <div>
                                        <span class="fs-16 fw-semibold text-black mb-1 d-block">{{ $item->nama_menu }}</span>
                                        <span class="fs-14 text-black fw-normal d-block">
                                            ({{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }})
                                        </span>
                                    </div>
                                </div>
                                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="fs-14 text-clr">Belum ada item tercatat pada pesanan ini.</li>
                        @endforelse
                    </ul>

                    <div class="border-bottom my-xl-5 my-4"></div>

                    <ul class="d-flex flex-column gap-xl-3 gap-2">
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Subtotal:
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Biaya Pengiriman:
                            <span>Rp {{ number_format($delivery, 0, ',', '.') }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Pajak:
                            <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                        </li>
                        <li class="d-flex align-items-center justify-content-between fs-16 fw-semibold text-black">
                            Total:
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </li>
                    </ul>
                </div>
            @else
                <div class="shadow-cus p-lg-5 p-sm-4 p-3 text-center">
                    <h5 class="text-black mb-2">Pesanan Tidak Ditemukan</h5>
                    <p class="text-clr mb-3">Silakan lakukan checkout terlebih dahulu atau masukkan nomor pesanan yang valid.</p>
                    <a href="{{ route('shop') }}" class="theme-btn rounded-2">Kembali ke Menu</a>
                </div>
            @endif
        </div>
        <img src="{{ asset('assetss/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute top-40 end-0 float-bob-y z-n1 d-sm-block d-none">
    </section>
@endsection