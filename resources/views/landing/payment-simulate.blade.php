@extends('landing.layouts.app')

@section('content')
<section class="shop-section position-relative z-1 fix section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="shadow-cus p-4 rounded-3 bg-white">
                    <span class="badge bg-warning text-dark mb-2">Mode Simulasi Pembayaran</span>
                    <h4 class="text-black mb-3">Selesaikan Pembayaran</h4>

                    <div class="border-top border-bottom py-3 mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kode Order</span>
                            <strong class="text-black">{{ $order->kode_order }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Metode</span>
                            <strong class="text-black text-uppercase">{{ $order->metode_pembayaran }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Ref. Transaksi</span>
                            <span class="text-black">{{ $order->reference_code ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Tagihan</span>
                            <strong class="text-black fs-18">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    @if ($order->items && $order->items->count() > 0)
                        <div class="mb-4">
                            <p class="fw-semibold text-black mb-2">Rincian Item</p>
                            <ul class="list-unstyled mb-0">
                                @foreach ($order->items as $item)
                                    <li class="d-flex justify-content-between small py-1 border-bottom">
                                        <span>{{ $item->nama_menu }} x{{ $item->qty }}</span>
                                        <span>Rp {{ number_format((float) $item->harga * (int) $item->qty, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('payment.simulate.pay', $order->id) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <button type="submit" name="action" value="success" class="theme-btn w-100 text-center justify-content-center">
                            Simulasikan Bayar Berhasil
                        </button>
                        <button type="submit" name="action" value="failed" class="btn btn-outline-danger px-4">
                            Batalkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection