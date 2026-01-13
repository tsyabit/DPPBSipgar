@extends('layouts.main')
@section('title','Daftar Wisata')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4 mt-4">
            <h3 class="fw-bold">Ayo Tentukan Destinasi Wisata Kamu!</h3>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card p-3 shadow-sm mb-4">
                <h6 class="fw-bold small text-success">Kategori:</h6>
                <ul class="list-unstyled">
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Pantai</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Air Terjun</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Wisata Kuliner</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Olahraga</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Hiburan</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Oleh-Oleh</label></li>
                </ul>
            </div>
            <div class="card p-3 shadow-sm">
                <h6 class="fw-bold small mt-3 text-success">Lainnya:</h6>
                <ul class="list-unstyled">
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Lagi Promo</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Destinasi Baru</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Buka Sekarang</label></li>
                    <li><label class="d-flex gap-2 align-items-center"><input type="checkbox"> Spesial Promo</label></li>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <div class="mb-4">
                <div class="input-group" style="max-width:540px">
                    <input type="text" class="form-control" placeholder="Cari Destinasi Wisata...">
                    <button class="btn btn-primary"><i class="bi bi-search"></i></button>
                </div>
            </div>

            <div class="row g-4">
                @forelse($wisatas as $w)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <div class="ratio ratio-4x3 bg-light placeholder-card"></div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-1 small">{{ $w->nama }}</h6>
                            <div class="text-muted small mb-2">{{ $w->lokasi }} • <span class="text-warning">4.8</span></div>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div class="text-success fw-bold">Rp {{ number_format($w->harga ?? 80000,0,',','.') }}</div>
                                <a href="{{ route('wisata.show', $w->id) }}" class="btn btn-success btn-sm">Pesan Tiket</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info">Belum ada data wisata.</div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .object-fit-cover { object-fit: cover; }
    .card .ratio img { border-top-left-radius: .375rem; border-top-right-radius: .375rem; }
</style>
@endpush
