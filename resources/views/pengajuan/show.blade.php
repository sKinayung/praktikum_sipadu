@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="fw-bold mb-0">Detail Pengajuan</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">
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
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        @include('pengajuan._detail')
    </div>
    <div class="col-lg-4">
        @if (auth()->user()->hasRole('admin', 'petugas'))
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Proses Pengajuan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('pengajuan.status', $pengajuan) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Ubah Status</label>
                        <select name="status" class="form-select">
                            @foreach (\App\Models\Pengajuan::STATUS as $s)
                            <option value="{{ $s }}"
                                @selected(old('status', $pengajuan->status) == $s)>
                                {{ ucfirst($s) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Catatan <small class="text-muted">(wajib jika ditolak)</small>
                        </label>
                        <textarea name="catatan" rows="3"
                            class="form-control @error('catatan') is-invalid @enderror"
                            placeholder="Contoh: Surat dapat diambil di kantor pada jam kerja">{{ old('catatan', $pengajuan->catatan) }}</textarea>
                        @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-square"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Anda hanya dapat melihat data pengajuan.
        </div>
        @endif
    </div>
</div>
@endsection