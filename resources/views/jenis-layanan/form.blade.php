@extends('layouts.app')
@section('title', $jenisLayanan->exists ? 'Edit Jenis Layanan' : 'Tambah Jenis Layanan')
@section('content')
<h3 class="fw-bold mb-3">
    {{ $jenisLayanan->exists ? 'Edit Jenis Layanan' : 'Tambah Jenis Layanan' }}
</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST"
            action="{{ $jenisLayanan->exists
 ? route('jenis-layanan.update', $jenisLayanan)
 : route('jenis-layanan.store') }}">
            @csrf
            @if ($jenisLayanan->exists)
            @method('PUT')
            @endif
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Kode <span class="text-danger">*</span></label>
                    <input type="text" name="kode" value="{{ old('kode', $jenisLayanan->kode) }}"
                        maxlength="10"
                        class="form-control text-uppercase @error('kode') is-invalid @enderror"
                        required>
                    @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Layanan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama_layanan"
                        value="{{ old('nama_layanan', $jenisLayanan->nama_layanan) }}"
                        class="form-control @error('nama_layanan') is-invalid @enderror"
                        required>
                    @error('nama_layanan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">
                        Estimasi (hari) <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="estimasi_hari" min="1" max="60"
                        value="{{ old('estimasi_hari', $jenisLayanan->estimasi_hari) }}"
                        class="form-control @error('estimasi_hari') is-invalid @enderror"
                        required>
                    @error('estimasi_hari')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">
                        Persyaratan <small class="text-muted">(satu persyaratan per baris)</small>
                    </label>
                    <textarea name="persyaratan" rows="4" class="form-control">{{old('persyaratan', $jenisLayanan->persyaratan) }}</textarea>
                </div>
                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" value="1" id="is_active"
                            class="form-check-input"
                            @checked(old('is_active', $jenisLayanan->is_active))>
                        <label for="is_active" class="form-check-label">
                            Layanan aktif (tampil dan bisa diajukan warga)
                        </label>
                    </div>
                </div>
            </div>
            <a href="{{ route('jenis-layanan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection