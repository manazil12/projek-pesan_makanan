@extends('admin.layouts.app')
@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@php
    $selectedStatus = request('status', 'Semua');
    $statuses = ['Menunggu', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
@endphp

<div class="d-sm-flex mb-lg-4 mb-2">
    <div class="dropdown mb-2 ms-auto me-3">
        <a href="javascript:void(0)" class="btn btn-primary btn-rounded light" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="las la-bolt scale5 me-1"></i>
            {{ $selectedStatus === 'Semua' ? 'Semua Status' : $selectedStatus }}
            <i class="las la-angle-down ms-3"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-center">
            <a class="dropdown-item" href="{{ route('admin.orders') }}">Semua Status</a>
            @foreach ($statuses as $st)
                <a class="dropdown-item" href="{{ route('admin.orders', ['status' => $st]) }}">{{ $st }}</a>
            @endforeach
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive rounded card-table">
            <table class="table border-no order-table mb-4 table-responsive-lg dataTablesCard" id="example5">
                <thead class="thead-white">
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Nama Pelanggan</th>
                        <th>Lokasi</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $statusClass = match ($order->status) {
                                'Selesai' => 'text-success',
                                'Dibatalkan' => 'text-danger',
                                default => 'text-primary',
                            };
                            $dotColor = match ($order->status) {
                                'Selesai' => '#2BC155',
                                'Dibatalkan' => '#FF5E5E',
                                'Dikirim', 'Diproses' => '#EA7A9A',
                                default => '#FFAD00',
                            };
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders-id', $order->id) }}" class="text-black font-w600">
                                    {{ $order->kode_order }}
                                </a>
                            </td>
                            <td>{{ $order->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.orders-id', $order->id) }}" class="text-black">
                                    {{ $order->nama_pelanggan }}
                                </a>
                            </td>
                            <td>{{ $order->lokasi }}</td>
                            <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="{{ $statusClass }}">
                                    <svg class="me-2" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="6" cy="6" r="6" fill="{{ $dotColor }}"/>
                                    </svg>{{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="{{ route('admin.orders-id', $order->id) }}">
                                            <i class="las la-eye text-info me-3 scale5"></i>Detail Pesanan
                                        </a>
                                        @if (!in_array($order->status, ['Selesai', 'Dibatalkan']))
                                            @php
                                                $nextStatus = match ($order->status) {
                                                    'Menunggu' => 'Diproses',
                                                    'Diproses' => 'Dikirim',
                                                    'Dikirim' => 'Selesai',
                                                    default => 'Diproses',
                                                };
                                            @endphp
                                            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="las la-check-circle text-success me-3 scale5"></i>Ubah ke {{ $nextStatus }}
                                                </button>
                                            </form>
                                            @if (in_array($order->status, ['Menunggu', 'Diproses']))
                                                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Batalkan pesanan {{ $order->kode_order }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="las la-times-circle text-danger me-3 scale5"></i>Batalkan Pesanan
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && $.fn.DataTable && $('#example5').length) {
            $('#example5').DataTable({
                searching: false,
                paging: true,
                info: true,
                lengthChange: false
            });
        }
    });
</script>
@endsection