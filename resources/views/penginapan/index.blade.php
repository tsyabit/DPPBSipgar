@extends('layouts.main')
@section('title','Daftar Penginapan')

@section('content')
<div class="container py-5">
	<div class="row mb-3 mt-4">
		<div class="col-12">
			<h3 class="fw-bold">Ayo Tentukan Lokasi Penginapan Mu!</h3>
		</div>
	</div>

	<div class="row g-4 mb-3">
		<div class="col-12 d-flex gap-2 align-items-center">
			<button class="btn btn-primary btn-sm"><i class="bi bi-geo-alt-fill"></i> Pilih Lokasi</button>
			<div class="input-group" style="max-width:540px">
				<input type="text" class="form-control" placeholder="Cari Lokasi Penginapan...">
				<button class="btn btn-primary"><i class="bi bi-search"></i></button>
			</div>
		</div>
	</div>

	<div class="row g-4">
		<div class="col-12 mb-2">
			<h5 class="mb-2">Rekomendasi Penginapan Untuk Kamu.</h5>
			<div class="d-flex gap-2 flex-wrap mb-3">
				@foreach(['Cikajang','Cikajang','Cikajang','Cikajang','Cikajang','Cikajang','Cikajang','Cikajang'] as $p)
					<button class="btn btn-outline-primary btn-sm rounded-pill">{{ $p }}</button>
				@endforeach
			</div>
		</div>

		@forelse($penginapans ?? collect(range(1,12)) as $p)
		<div class="col-6 col-md-4 col-lg-3">
			<div class="card h-100 shadow-sm">
				<div class="placeholder-card"></div>
				<div class="card-body d-flex flex-column">
					<h6 class="fw-bold mb-1 small">{{ is_object($p) ? $p->nama : 'Tur Curug Cibadak' }}</h6>
					<div class="text-muted small mb-2">{{ is_object($p) ? $p->lokasi : 'Cibereum, Kab. Garut' }} • <span class="rating">4.8</span></div>

					<div class="mt-auto d-flex justify-content-between align-items-center">
						<div class="price">IDR {{ is_object($p) ? number_format($p->harga,0,',','.') : '80.000' }}</div>
						<button class="btn btn-success btn-sm">Pesan Tiket</button>
					</div>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12">
			<div class="alert alert-info">Belum ada data penginapan.</div>
		</div>
		@endforelse
	</div>
</div>

@endsection

@push('styles')
<style>
	.placeholder-card { background:#e9ecef; height:140px; border-radius:.6rem; }
	.card { border-radius: .6rem; }
	.card .card-body { padding:.6rem .75rem; }
	.card h6 { font-size:.95rem; color:#166534 }
	.price { color:#0f9d58; font-weight:700; font-size:.95rem }
	.btn-success.btn-sm { background:#19a974; border-color:#19a974; padding:.28rem .6rem; font-size:.75rem }
	.btn-outline-primary.rounded-pill { font-size:.78rem; padding:.25rem .8rem }
</style>
@endpush
