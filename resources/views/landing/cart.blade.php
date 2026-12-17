@extends ('landing.layouts.app')

@section('content')

 <section class="breadcrumb-section position-relative fix bg-cover"
         style="background-image: url({{ asset('assetss/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Cart Page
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
                        Cart Page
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
                <div class="col-lg-9">
                    <div class="table-cart-inner p-xxl-4 p-xl-4 p-3">
                        <div class="table-responsive">
                            <table class="table m-0 align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Product</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Harga</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Jumlah</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Total</div>
                                        </th>
                                        <th class="pb-lg-4 pb-3">
                                            <div class="fs-18 fw-semibold text-black m-0">Hapus</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($cartItems as $id => $item)
                                        @php
                                            $itemId = $item['id'] ?? $id;
                                            $namaMenu = $item['nama_menu'] ?? 'Menu';
                                            $harga = $item['harga'] ?? 0;
                                            $qty = $item['qty'] ?? 1;
                                            $foto = $item['foto'] ?? null;
                                            $subtotalItem = $harga * $qty;
                                        @endphp
                                        <tr class="border overflow-hidden rounded" data-id="{{ $itemId }}">
                                            <td class="p-3">
                                                <a href="{{ route('checkout') }}" class="d-flex align-items-center gap-3">
                                                    <img src="{{ $foto ? asset('storage/menu-foto/' . $foto) : asset('assetss/img/inner/brownies.jpg') }}"
                                                        alt="{{ $namaMenu }}"
                                                        class="border rounded-2 flex-shrink-0"
                                                        style="width: 75px; height: 75px; object-fit: cover;">
                                                    <h5 class="text-black max-w-180 fw-500 mb-0">{{ $namaMenu }}</h5>
                                                </a>
                                            </td>
                                            <td class="p-3">
                                                <h5 class="theme-clr fw-500">Rp {{ number_format($harga, 0, ',', '.') }}</h5>
                                            </td>
                                            <td class="p-3">
                                                <div class="wow fadeInUp" data-wow-delay="0.7s">
                                                    <div class="quantity-wrapper d-inline-flex align-items-center">
                                                        <button type="button" class="quantityDecrement">-</button>
                                                        <input type="text" value="{{ $qty }}" readonly>
                                                        <button type="button" class="quantityIncrement">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-3">
                                                <h5 class="p-3 theme-clr fw-500">Rp {{ number_format($subtotalItem, 0, ',', '.') }}</h5>
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('cart.remove', $itemId) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-center btn p-0 border-0">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Keranjang masih kosong.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex align-items-center gap-4 mt-4">
                            <a href="{{ route('shop') }}" class="text-black fw-semibold">Back</a>
                            <a href="{{ route('cart.clear') }}" class="theme-btn rounded-2">
                                Cancel Order
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="d-flex flex-column gap-3">
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="4.s">
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="6.s">
                            <h5 class="border-bottom pb-2 mb-3">Total Order</h5>
                            @php
                                $diskon = 0;
                                $delivery = $subtotal > 0 ? 2000 : 0;
                                $pajak = 0;
                                $grandTotal = max(0, $subtotal - $diskon + $delivery + $pajak);
                            @endphp
                            <div class="d-flex flex-column gap-2" id="total-order-box">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Diskont</span>
                                    <span class="fs-16 text-black fw-medium">Rp {{ number_format($diskon, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Delivery</span>
                                    <span class="fs-16 text-black fw-medium">Rp {{ number_format($delivery, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fs-16 text-color">Pajak</span>
                                    <span class="fs-16 text-black fw-medium">Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-2 mt-1">
                                    <span class="fs-16 text-color fw-semibold">Total</span>
                                    <span class="fs-16 text-black fw-semibold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            @if ($cartItems->isNotEmpty())
                                <div class="mt-4">
                                    <a href="{{ route('checkout') }}" class="theme-btn rounded-2 w-100 text-center d-block">
                                        Lanjut ke Checkout
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="shadow-cus coupon-group p-xl-4 p-3 rounded-3 bg-white wow fadeInDown"
                            data-wow-delay="8.s">
                            <h5 class="border-bottom pb-2 mb-3">Metode Pembayaran</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('assetss/img/icons/payment.png') }}" alt="img">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('assetss/img/icons/payment.png') }}" alt="img">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('assetss/img/icons/payment.png') }}" alt="img">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('assetss/img/icons/payment.png') }}" alt="img">
                                </button>
                                <button type="button" class="btn p-0 border rounded-2 w-44px h-40px">
                                    <img width="30" height="30" src="{{ asset('assetss/img/icons/payment.png') }}" alt="img">
                                </button>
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const csrfToken = '{{ csrf_token() }}';

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function parseAngka(teks) {
            return parseInt((teks || '0').replace(/[^0-9]/g, ''), 10) || 0;
        }

        function syncQtyKeSession(id, qty) {
            if (!id) return;
            fetch('/keranjang/update/' + id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ qty: qty })
            });
        }

        function hitungUlangCart(syncServer = false, changedRow = null) {
            let subtotal = 0;

            document.querySelectorAll('tbody tr[data-id]').forEach(function (row) {
                const qtyInput = row.querySelector('.quantity-wrapper input');
                const totalCell = row.querySelector('td:nth-child(4) h5');
                const hargaCell = row.querySelector('td:nth-child(2) h5');

                if (!qtyInput || !totalCell || !hargaCell) return;

                let qty = parseInt(qtyInput.value, 10);
                if (isNaN(qty) || qty < 1) {
                    qty = 1;
                    qtyInput.value = 1;
                }

                const hargaSatuan = parseAngka(hargaCell.textContent);
                const rowTotal = hargaSatuan * qty;

                totalCell.textContent = formatRupiah(rowTotal);
                subtotal += rowTotal;

                if (syncServer && changedRow === row) {
                    syncQtyKeSession(row.dataset.id, qty);
                }
            });

            const orderRows = document.querySelectorAll('#total-order-box > div');
            if (orderRows.length >= 4) {
                const diskon = parseAngka(orderRows[0].querySelector('span:last-child')?.textContent);
                const delivery = subtotal > 0 ? 2000 : 0;
                const pajak = parseAngka(orderRows[2].querySelector('span:last-child')?.textContent);
                const grandTotal = subtotal > 0 ? Math.max(0, subtotal - diskon + delivery + pajak) : 0;

                orderRows[1].querySelector('span:last-child').textContent = formatRupiah(delivery);
                orderRows[3].querySelector('span:last-child').textContent = formatRupiah(grandTotal);
            }
        }

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.quantityIncrement, .quantityDecrement');
            if (btn) {
                const row = btn.closest('tr[data-id]');
                setTimeout(function () {
                    hitungUlangCart(true, row);
                }, 30);
            }
        });

        hitungUlangCart(false);
    });
    </script>
@endsection