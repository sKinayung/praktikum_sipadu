@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<h3 class="fw-bold mb-4">Profil Saya</h3>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Data Diri</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" value="{{ old('nik', $user->nik) }}"
                            maxlength="16" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="no_hp"
                            value="{{ old('no_hp', $user->no_hp) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="2"
                            class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                    <p class="small text-muted">
                        Hak akses: <strong>{{ $user->role_label }}</strong>
                    </p>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Ganti Password</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation"
                            class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-key"></i> Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- Tempat tambahan hasil Kreasi Mandiri (jika file-nya ada) --}}
@includeIf('profil.kreasi')
@endsection