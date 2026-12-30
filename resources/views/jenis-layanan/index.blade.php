@extends('layouts.app')
@section('title', 'Jenis Layanan')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h3 class="fw-bold mb-0">Jenis Layanan</h3>
    <a href="{{ route('jenis-layanan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Layanan
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-9">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari kode atau nama layanan...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('jenis-layanan.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Layanan</th>
                        <th>Estimasi</th>
                        <th>Jumlah Pengajuan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($layanans as $layanan)
                    <tr>
                        <td>{{ $layanans->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-primary">{{ $layanan->kode }}</span></td>
                        <td>{{ $layanan->nama_layanan }}</td>
                        <td>{{ $layanan->estimasi_hari }} hari</td>
                        <td>{{ $layanan->pengajuans_count }}</td>
                        <td>
                            @if ($layanan->is_active)
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('jenis-layanan.edit', $layanan) }}"
                                class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('jenis-layanan.destroy', $layanan) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Data tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $layanans->links() }}
    </div>
</div>
@endsection