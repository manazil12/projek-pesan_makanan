@extends('admin.layouts.app')
@section('content')
@php
    $subtotal = $subtotal ?? ($order ? (float) $order->items->sum(function ($item) {
        return isset($item->subtotal) && (float) $item->subtotal > 0
            ? (float) $item->subtotal
            : (float) ($item->harga ?? 0) * (int) ($item->qty ?? 0);
    }) : 0);

    $delivery = $delivery ?? ($order ? (float) ($order->ongkir ?? $order->delivery ?? $order->biaya_kirim ?? 0) : 0);
    $total = $total ?? ($order && isset($order->total) && (float) $order->total > 0
        ? (float) $order->total
        : ($subtotal + $delivery));

    $metodeLabel = match ($order?->metode_pembayaran) {
        'dana'      => 'DANA (E-Wallet)',
        'shopeepay' => 'ShopeePay (E-Wallet)',
        'bri'       => 'Bank BRI (Virtual Account)',
        'cod'       => 'Bayar di Tempat (COD)',
        default     => strtoupper($order?->metode_pembayaran ?? '-'),
    };

    $statusBayarLabel = match ($order?->status_pembayaran) {
        'paid'    => 'Lunas',
        'failed'  => 'Gagal',
        'expired' => 'Kedaluwarsa',
        default   => 'Belum Bayar',
    };

    $statusBayarBadge = match ($order?->status_pembayaran) {
        'paid'    => 'badge-success',
        'failed'  => 'badge-danger',
        'expired' => 'badge-secondary',
        default   => 'badge-warning',
    };

    $paidAtFormatted = null;
    if (!empty($order?->paid_at)) {
        try {
            $paidAtFormatted = \Illuminate\Support\Carbon::parse($order->paid_at)->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            $paidAtFormatted = (string) $order->paid_at;
        }
    }
@endphp

<div class="modal fade" id="addOrderModalside">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Menus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group mb-3">
                        <label class="form-label">Food Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Order Date</label>
                        <input class="form-control" type="text" id="datepicker">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Food Price</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <button type="button" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:void(0)">Transaksi &amp; Pelanggan</a></li>
        <li class="breadcrumb-item active"><a href="javascript:void(0)">Invoice</a></li>
    </ol>
</div>

<div class="row">
    <div class="col-lg-12">
        @if (!$order)
            <div class="card">
                <div class="card-body text-center py-5">
                    <h5 class="mb-2">Belum ada data pesanan</h5>
                    <p class="text-muted mb-0">Invoice akan otomatis tampil setelah pelanggan melakukan checkout.</p>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        Invoice <strong>#{{ $order->kode_order }}</strong>
                        <span class="text-muted ms-2">({{ $order->created_at?->format('d/m/Y H:i') ?? '-' }})</span>
                    </div>
                    <div>
                        <span class="me-3"><strong>Status Pesanan:</strong> {{ $order->status }}</span>
                        <span>
                            <strong>Pembayaran:</strong>
                            <span class="badge {{ $statusBayarBadge }}">{{ $statusBayarLabel }}</span>
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-5">
                        <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-6">
                            <h6>From:</h6>
                            <div><strong>NAZÉ</strong></div>
                            <div>Jl. Pemuda No. 12, Semarang 50138</div>
                            <div>Email: NAZÉ12@gmail.com</div>
                            <div>Phone: +6285293601297</div>
                        </div>

                        <div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-6">
                            <h6>To:</h6>
                            <div><strong>{{ $order->nama_pelanggan ?: 'Pelanggan' }}</strong></div>
                            <div>{{ $order->lokasi ?: '-' }}</div>
                            <div>Phone: {{ $order->no_hp ?: '-' }}</div>
                            @if ($order->catatan)
                                <div>Catatan: {{ $order->catatan }}</div>
                            @endif
                        </div>

                        <div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end justify-content-md-start justify-content-xs-start">
                            <div class="row align-items-center">
                                <div class="col-sm-9">
                                    <div class="brand-logo justify-content-start p-0 mb-3">
                                        <img class="logo-abbr me-2" src="{{ asset('assets/images/logo.png') }}" alt="/">
                                        <img class="logo-compact" src="{{ asset('assets/images/logo-text.png') }}" alt="/">
                                    </div>
                                    <span>Total tagihan: <strong class="d-block fs-18 text-black">Rp{{ number_format((float) $total, 0, ',', '.') }}</strong></span>
                                    <div class="mt-1">
                                        <strong>Metode: {{ $metodeLabel }}</strong>
                                    </div>
                                    @if ($order->reference_code)
                                        <small class="d-block text-muted">Ref. Transaksi: {{ $order->reference_code }}</small>
                                    @endif
                                   @if ($paidAtFormatted)
                                        <small class="d-block text-success">Dibayar pada: {{ $paidAtFormatted }}</small>
                                    @else
                                        <small class="text-muted">Pesanan diproses setelah pembayaran dikonfirmasi</small>
                                    @endif
                                </div>
                                <div class="col-sm-3 mt-3">
                                    <img src="{{ asset('assets/images/qr.png') }}" class="img-fluid width110" alt="/">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="center">No</th>
                                    <th>Item</th>
                                    <th>Kategori</th>
                                    <th class="right">Satuan</th>
                                    <th class="center">Jumlah</th>
                                    <th class="right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->items as $index => $item)
                                    <tr>
                                        <td class="center">{{ $index + 1 }}</td>
                                        <td class="left strong">{{ $item->nama_menu }}</td>
                                        <td class="left">{{ $item->kategori ?? '-' }}</td>
                                        <td class="right">Rp{{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                                        <td class="center">{{ $item->qty }}</td>
                                        <td class="right">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Tidak ada item pada pesanan ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-sm-5"></div>
                        <div class="col-xl-4 col-lg-6 col-sm-7 ms-auto">
                            <table class="table table-clear">
                                <tbody>
                                    <tr>
                                        <td class="left"><strong class="text-black">Subtotal</strong></td>
                                        <td class="right">Rp{{ number_format((float) $subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="left"><strong class="text-black">Delivery</strong></td>
                                        <td class="right">Rp{{ number_format((float) $delivery, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="left"><strong class="text-black">Total</strong></td>
                                        <td class="right"><strong class="text-black">Rp{{ number_format((float) $total, 0, ',', '.') }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="border rounded p-4 mt-4 bg-light">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h5 class="mb-1">Payment Gateway Simulator (Sandbox)</h5>
                                <small class="text-muted">
                                    Mode: {{ env('MIDTRANS_IS_PRODUCTION') ? 'Production' : 'Sandbox' }}
                                    • Simulasi: {{ env('PAYMENT_SIMULATION', true) ? 'Aktif' : 'Nonaktif' }}
                                </small>
                            </div>
                            <span class="badge {{ $statusBayarBadge }}">Status Saat Ini: {{ $statusBayarLabel }}</span>
                        </div>

                      <form action="{{ route('admin.orders.simulatePayment', $order->id) }}" method="POST">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label for="metode_pembayaran" class="form-label">Metode Pembayaran Simulasi</label>
                                    <select name="metode_pembayaran" id="metode_pembayaran" class="form-select">
                                        <option value="dana" @selected(($order->metode_pembayaran ?? 'dana') === 'dana')>DANA (E-Wallet)</option>
                                        <option value="shopeepay" @selected($order->metode_pembayaran === 'shopeepay')>ShopeePay (E-Wallet)</option>
                                        <option value="bri" @selected($order->metode_pembayaran === 'bri')>Bank BRI (Virtual Account)</option>
                                        <option value="cod" @selected($order->metode_pembayaran === 'cod')>Bayar di Tempat (COD)</option>
                                    </select>
                                </div>

                                <div class="col-md-8 d-flex flex-wrap gap-2">
                                    <button type="submit" name="payment_status" value="paid" class="btn btn-success">
                                        Simulasi Bayar Lunas (Paid)
                                    </button>
                                    <button type="submit" name="payment_status" value="failed" class="btn btn-danger">
                                        Simulasi Gagal (Failed)
                                    </button>
                                    <button type="submit" name="payment_status" value="expired" class="btn btn-secondary">
                                        Simulasi Kedaluwarsa
                                    </button>
                                    <button type="submit" name="payment_status" value="reset" class="btn btn-outline-warning text-dark">
                                        Reset Belum Bayar
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="footer">
    <div class="copyright">
        <p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> 2023</p>
    </div>
</div>
@endsection