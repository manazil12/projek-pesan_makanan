@extends('landing.layouts.app')

@section('content')
  <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Checkout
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
                        Checkout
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
        <form action="{{ route('checkout.store') }}" method="POST" class="billing-form">
            @csrf
            <div class="container">
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="checkout-billing-details h-100">
                            <h4 class="text-black mb-lg-4 mb-3 wow fadeInUp" data-wow-delay="fadeInUp0.2s">Detail Penagihan
                            </h4>
                            <div class="row g-4">
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="nama_depan" placeholder="Nama Depan" value="{{ old('nama_depan') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="nama_belakang" placeholder="Nama Belakang" value="{{ old('nama_belakang') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="nama_perusahaan" placeholder="Nama Perusahaan" value="{{ old('nama_perusahaan') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="kota">
                                            <option value="">Kota / Kabupaten</option>
                                            <option value="Semarang" {{ old('kota') == 'Semarang' ? 'selected' : '' }}>Semarang</option>
                                            <option value="Demak" {{ old('kota') == 'Demak' ? 'selected' : '' }}>Demak</option>
                                            <option value="Kendal" {{ old('kota') == 'Kendal' ? 'selected' : '' }}>Kendal</option>
                                            <option value="Bogor" {{ old('kota') == 'Bogor' ? 'selected' : '' }}>Bogor</option>
                                            <option value="Bandung" {{ old('kota') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                                            <option value="Cimahi" {{ old('kota') == 'Cimahi' ? 'selected' : '' }}>Cimahi</option>
                                            <option value="Surabaya" {{ old('kota') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
                                            <option value="Malang" {{ old('kota') == 'Malang' ? 'selected' : '' }}>Malang</option>
                                            <option value="Kediri" {{ old('kota') == 'Kediri' ? 'selected' : '' }}>Kediri</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="negara">
                                            <option value="">Negara / Wilayah*</option>
                                            <option value="Indonesia" {{ old('negara') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <select name="provinsi">
                                            <option value="">Provinsi*</option>
                                            <option value="Jawa Tengah" {{ old('provinsi') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                                            <option value="Jawa Barat" {{ old('provinsi') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                                            <option value="Jawa Timur" {{ old('provinsi') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="catatan" placeholder="Apartemen, Perusahaan, Unit, dll. (Opsional)" value="{{ old('catatan') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="alamat_detail" placeholder="Kode Pos" value="{{ old('alamat_detail') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="email" placeholder="Alamat Email" value="{{ old('email') }}">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group m-0">
                                        <input type="text" name="no_hp" placeholder="Nomor Telepon" value="{{ old('no_hp') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mt-40">
                                <div>
                                    <span class="text-black mb-3 d-block fs-16 wow fadeInUp" data-wow-delay="0.3s">Pilih
                                        label untuk pengiriman yang efektif:</span>
                                    <div class="d-flex align-items-center gap-xl-3 gap-2">
                                        <button type="button" class="btn office-tag d-flex align-items-center gap-1">
                                            <i class="fa-solid fa-briefcase"></i> Rumah
                                        </button>
                                        <button type="button" class="btn office-tag d-flex align-items-center gap-1">
                                            <i class="fa-solid fa-briefcase"></i> KANTOR
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="theme-btn px-4 rounded-2">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="shadow-cus d-flex flex-column justify-content-between coupon-group position-relative h-100 p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="6.s">
                            <div class="div">
                                <h5 class="border-bottom pb-2 mb-3">Ringkasan Pesanan</h5>
                                <div class="d-flex flex-column gap-3 align-items-center pb-4">
                                    @forelse ($cartItems as $item)
                                        @php
                                            $namaMenu = $item['nama_menu'] ?? 'Menu';
                                            $harga = $item['harga'] ?? 0;
                                            $qty = $item['qty'] ?? 1;
                                            $foto = $item['foto'] ?? null;
                                            $subtotalItem = $harga * $qty;
                                        @endphp
                                        <div class="order-summary d-flex justify-content-between align-items-center w-100 gap-2">
                                            <div class="d-flex align-items-center gap-3">
                                                <img width="40" height="40"
                                                     src="{{ $foto ? asset('storage/menu-foto/' . $foto) : asset('assetss/img/inner/shop-cart.jpg') }}"
                                                     alt="{{ $namaMenu }}"
                                                     class="border rounded-2"
                                                     style="object-fit: cover;">
                                                <div>
                                                    <h5 class="text-black fs-12 lh-1 max-w-180 fw-500 mb-1">{{ $namaMenu }}</h5>
                                                    <span class="fw-semibold theme-clr fs-12">Rp {{ number_format($subtotalItem, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                            <span class="fs-12 fw-semibold text-black">x{{ $qty }}</span>
                                        </div>
                                    @empty
                                        <p class="fs-12 text-muted mb-0">Keranjang masih kosong.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div class="order-summary-footer">
                                @php
                                    $subtotalVal = (float) ($subtotal ?? 0);
                                    $deliveryVal = (float) ($delivery ?? 0);
                                    $totalVal = ((float) ($grandTotal ?? 0) > 0)
                                        ? (float) $grandTotal
                                        : ($subtotalVal + $deliveryVal);
                                @endphp
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-2">
                                        <span class="fs-12 text-black fw-medium">Subtotal</span>
                                        <span class="fs-12 text-black fw-medium" id="checkout-subtotal">
                                            Rp {{ number_format($subtotalVal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-2">
                                        <span class="fs-12 text-black fw-medium">Delivery</span>
                                        <span class="fs-12 text-black fw-medium" id="checkout-delivery">
                                            Rp {{ number_format($deliveryVal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between border-top pt-2 pb-3">
                                        <span class="fs-12 text-black fw-medium">Total (Rupiah)</span>
                                        <span class="fs-12 text-black fw-semibold" id="checkout-total">
                                            Rp {{ number_format($totalVal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="border-top pt-3 pb-3">
                                    <span class="fs-12 text-black fw-semibold d-block mb-2">Pilih Metode Pembayaran</span>

                                    <div class="alert alert-success py-2 px-3 fs-12 mb-3">
                                        Pilih metode pembayaran untuk memvalidasi transaksi secara otomatis.
                                    </div>

                                    <div class="list-group">
                                        <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2 px-3">
                                            <span class="d-flex align-items-center gap-2">
                                                <input class="form-check-input m-0" type="radio" name="metode_pembayaran" value="dana"
                                                    style="width: 16px; height: 16px; padding: 0;"
                                                    {{ old('metode_pembayaran', 'dana') === 'dana' ? 'checked' : '' }}>
                                                <span class="badge bg-primary">DANA</span>
                                                <span class="fs-12 text-black fw-medium">DANA (E-Wallet)</span>
                                            </span>
                                            <i class="fa-solid fa-angle-right text-muted"></i>
                                        </label>

                                        <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2 px-3">
                                            <span class="d-flex align-items-center gap-2">
                                                <input class="form-check-input m-0" type="radio" name="metode_pembayaran" value="shopeepay"
                                                    style="width: 16px; height: 16px; padding: 0;"
                                                    {{ old('metode_pembayaran') === 'shopeepay' ? 'checked' : '' }}>
                                                <span class="badge bg-danger">SPay</span>
                                                <span class="fs-12 text-black fw-medium">ShopeePay (E-Wallet)</span>
                                            </span>
                                            <i class="fa-solid fa-angle-right text-muted"></i>
                                        </label>

                                        <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2 px-3">
                                            <span class="d-flex align-items-center gap-2">
                                                <input class="form-check-input m-0" type="radio" name="metode_pembayaran" value="bri"
                                                    style="width: 16px; height: 16px; padding: 0;"
                                                    {{ old('metode_pembayaran') === 'bri' ? 'checked' : '' }}>
                                                <span class="badge bg-info text-dark">BRI</span>
                                                <span class="fs-12 text-black fw-medium">Bank BRI (Virtual Account)</span>
                                            </span>
                                            <i class="fa-solid fa-angle-right text-muted"></i>
                                        </label>

                                        <label class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2 px-3">
                                            <span class="d-flex align-items-center gap-2">
                                                <input class="form-check-input m-0" type="radio" name="metode_pembayaran" value="cod"
                                                    style="width: 16px; height: 16px; padding: 0;"
                                                    {{ old('metode_pembayaran') === 'cod' ? 'checked' : '' }}>
                                                <span class="badge bg-secondary">COD</span>
                                                <span class="fs-12 text-black fw-medium">Bayar di Tempat (COD)</span>
                                            </span>
                                            <i class="fa-solid fa-angle-right text-muted"></i>
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="theme-btn text-center justify-content-center w-100">
                                    Konfirmasi Pesanan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <img src="{{ asset('assetss/img/inner-global-pasta.png') }}" alt="img"
            class="position-absolute bottom-0 end-0 float-bob-y mt-4 z-n1 d-sm-block d-none">
    </section>
@endsection