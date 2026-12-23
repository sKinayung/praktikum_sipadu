@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<div class="text-center py-5">
    <i class="bi bi-shield-lock display-1 text-danger"></i>
    <h2 class="fw-bold mt-3">403 – Akses Ditolak</h2>
    <p class="text-muted">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}
    </p>
    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
        <i class="bi bi-house"></i> Kembali ke Dashboard
    </a>
</div>
@endsection