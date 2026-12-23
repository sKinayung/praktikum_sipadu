@extends('layouts.guest')
@section('title', 'Daftar Akun Warga')
@section('lebar', '7')
@section('content')
<div class="card shadow border-0">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Daftar Akun Warga</h4>
        <p class="text-muted small">Isi data sesuai KTP. Semua kolom wajib diisi.</p>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK (16 digit)</label>
                    <input type="text" name="nik" value="{{ old('nik') }}"
                        maxlength="16" inputmode="numeric"
                        class="form-control @error('nik') is-invalid @enderror" required>
                    @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                        class="form-control @error('no_hp') is-invalid @enderror" required>
                    @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2"
                        class="form-control @error('alamat') is-invalid @enderror"
                        required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password (min. 8 karakter)</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required>
                        <button class="btn btn-outline-secondary" type="button"
                            onclick="lihatPassword('password', 'ikon1')">
                            <i class="bi bi-eye" id="ikon1"></i>
                        </button>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ulangi Password</label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" id="password2"
                            class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button"
                            onclick="lihatPassword('password2', 'ikon2')">
                            <i class="bi bi-eye" id="ikon2"></i>
                        </button>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-person-plus"></i> Daftar
            </button>
        </form>
        <hr>
        <p class="text-center small mb-0">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection