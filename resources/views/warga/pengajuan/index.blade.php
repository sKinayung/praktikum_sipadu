@extends('layouts.app')
@section('title', 'Pengajuan Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="fw-bold mb-0">Pengajuan Saya</h3>
    <a href="{{ route('warga.pengajuan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajukan Layanan
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengajuan::STATUS as $s)
                    <option value="{{ $s }}" @selected(request('status')==$s)>
                        {{ ucfirst($s) }}
                    </option>
                    @endforeach
                </select>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $p)
                    <tr>
                        <td>{{ $p->nomor_pengajuan }}</td>
                        <td>{{ $p->jenisLayanan->nama_layanan }}</td>
                        <td>{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status_badge }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('warga.pengajuan.show', $p) }}"
                                class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada pengajuan. Klik "Ajukan Layanan" untuk memulai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengajuans->links() }}
    </div>
</div>
@endsection