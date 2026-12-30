@extends('layouts.app')
@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<h3 class="fw-bold mb-3">{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST"
            action="{{ $user->exists
 ? route('users.update', $user)
 : route('users.store') }}">
            @csrf
            @if ($user->exists)
            @method('PUT')
            @endif
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                        class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $user->nik) }}"
                        maxlength="16" class="form-control @error('nik') is-invalid @enderror">
                    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                        class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hak Akses <span class="text-danger">*</span></label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror"
                        required>
                        @foreach (\App\Models\User::ROLES as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('role', $user->role) == $kode)>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Password
                        @if ($user->exists)
                        <small class="text-muted">(kosongkan jika tidak diubah)</small>
                        @else
                        <span class="text-danger">*</span>
                        @endif
                    </label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        {{ $user->exists ? '' : 'required' }}>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2"
                        class="form-control">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
                <div class="col-12 mb-3">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_active" value="1" id="is_active"
                            class="form-check-input" @checked(old('is_active', $user->is_active))>
                        <label for="is_active" class="form-check-label">
                            Akun aktif (bisa login)
                        </label>
                    </div>
                </div>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan
            </button>
        </form>
    </div>
</div>
@endsection