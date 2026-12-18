@extends('admin.layouts.app')
@section('content')

<div class="modal fade" id="addOrderModalside">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Menus</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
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

<!-- KONTEN TABEL CRUD MENU ROTI (DI BAWAH MODAL, DI ATAS FOOTER) -->
<div class="page-titles">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="javascript:void(0)">Menu Roti</a></li>
		<li class="breadcrumb-item active"><a href="javascript:void(0)">Daftar Menu</a></li>
	</ol>
</div>

<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<a href="{{ route('admin-menus.create') }}" class="btn btn-md btn-success mb-3">
					Tambah Menu
				</a>

				<div class="table-responsive">
					<table id="example" class="table table-striped table-bordered" style="width:100%">
						<thead>
							<tr>
								<th>No</th>
								<th>Foto</th>
								<th>Nama Menu</th>
								<th>Kategori</th>
								<th>Harga</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
							@forelse ($menus as $item)
							@php
								$foto = trim((string) ($item->foto ?? ''));

								if ($foto === '') {
									$fotoSrc = asset('assets/images/card/pic4.jpg');
								} elseif (\Illuminate\Support\Str::startsWith($foto, ['http://', 'https://'])) {
									$fotoSrc = $foto;
								} elseif (\Illuminate\Support\Str::startsWith($foto, 'storage/')) {
									$fotoSrc = asset($foto);
								} elseif (\Illuminate\Support\Str::startsWith($foto, 'menu-foto/')) {
									$fotoSrc = asset('storage/' . $foto);
								} else {
									$fotoSrc = asset('storage/menu-foto/' . $foto);
								}
							@endphp
							<tr>
								<td>{{ $loop->iteration }}</td>
								<td class="text-center">
									<img src="{{ $fotoSrc }}" alt="{{ $item->nama_menu }}" class="rounded" style="width:120px">
								</td>
								<td>{{ strtoupper($item->nama_menu) }}</td>
								<td>{{ strtoupper($item->kategori) }}</td>
								<td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
								<td>
									<form action="{{ route('admin-menus.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
										<a href="{{ route('admin-menus.show', $item->id) }}" class="btn btn-sm btn-dark">LIHAT</a>
										<a href="{{ route('admin-menus.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
										@csrf
										@method('DELETE')
										<button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id }})">HAPUS</button>
									</form>
								</td>
							</tr>
							@empty
							<tr>
								<td colspan="6" class="text-center">
									<div class="alert alert-danger mb-0">
										Data Masih Kosong
									</div>
								</td>
							</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="footer">
	<div class="copyright">
		<p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> 2023</p>
	</div>
</div>

<script>
	window.addEventListener('DOMContentLoaded', function() {
		@if(session('success'))
		Swal.fire({
			icon: "success",
			title: "BERHASIL",
			text: "{{ session('success') }}",
			showConfirmButton: false,
			timer: 2000,
		});
		@elseif(session('error'))
		Swal.fire({
			icon: "error",
			title: "GAGAL!!!",
			text: "{{ session('error') }}",
			showConfirmButton: false,
			timer: 2000,
		});
		@endif
	});

	function confirmDelete(id) {
		const form = document.getElementById('delete-form-' + id);
		if (!form) return;

		if (typeof Swal === 'undefined') {
			if (confirm('Apakah Anda Yakin? Data yang Dihapus tidak dapat diakses kembali!')) {
				form.submit();
			}
			return;
		}

		Swal.fire({
			title: 'Apakah Anda Yakin?',
			text: 'Data yang Dihapus tidak dapat diakses kembali!!!',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Saya Yakin',
			cancelButtonText: 'Batal',
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			}
		});
	}
</script>
@endsection