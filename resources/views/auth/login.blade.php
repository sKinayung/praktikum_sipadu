@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
<div class="card shadow border-0">
    <div class="card-body p-4">
        <h4 class="fw-bold mb-1">Masuk</h4>
        <p class="text-muted small">Silakan masuk menggunakan akun Anda.</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required autofocus>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required>
                    <button class="btn btn-outline-secondary" type="button"
                        onclick="lihatPassword('password', 'ikonPassword')">
                        <i class="bi bi-eye" id="ikonPassword"></i>
                    </button>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
        <hr>
        @if (Route::has('register'))
        <p class="text-center small mb-1">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai warga</a>
        </p>
        @endif
        <p class="text-center small text-muted mb-0">
            Lupa password? Hubungi admin kantor pelayanan.
        </p>
    </div>
</div>
@endsection