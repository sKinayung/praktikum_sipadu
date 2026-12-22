@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="fw-bold">Sistem Informasi Pelayanan Administrasi Terpadu</h1>
    <p class="lead mb-0">Ajukan surat dan layanan administrasi secara online,
        pantau statusnya kapan saja.</p>
</div>
<h4 class="mb-3">Daftar Layanan</h4>
<div class="row g-3">
    @forelse ($layanans as $layanan)
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <span class="badge bg-primary mb-2">{{ $layanan->kode }}</span>
                <h5 class="card-title">{{ $layanan->nama_layanan }}</h5>
                <p class="small text-muted mb-0">{!! nl2br(e($layanan->persyaratan)) !!}</p>
            </div>
            <div class="card-footer bg-white small">Estimasi selesai:
                {{ $layanan->estimasi_hari }} hari kerja
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Belum ada layanan.</p>
    @endforelse
</div>
@endsection