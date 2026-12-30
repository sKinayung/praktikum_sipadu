@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="fw-bold mb-0">Detail Pengajuan</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('warga.pengajuan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        @if (Route::has('pengajuan.bukti'))
        <a href="{{ route('pengajuan.bukti', $pengajuan) }}" target="_blank"
            class="btn btn-success"><i class="bi bi-file-earmark-pdf"></i> Cetak Bukti</a>
        @endif
        {{-- Tombol surat resmi muncul otomatis setelah Modul 4 --}}
        @if (Route::has('pengajuan.surat') && $pengajuan->status === 'selesai')
        <a href="{{ route('pengajuan.surat', $pengajuan) }}" target="_blank"
            class="btn btn-primary"><i class="bi bi-file-earmark-text"></i> Cetak Surat</a>
        @endif
        @if ($pengajuan->status === 'diajukan')
        <form action="{{ route('warga.pengajuan.destroy', $pengajuan) }}" method="POST"
            onsubmit="return confirm('Yakin membatalkan pengajuan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-x-circle"></i> Batalkan
            </button>
        </form>
        @endif
    </div>
</div>
@include('pengajuan._detail')
@endsection