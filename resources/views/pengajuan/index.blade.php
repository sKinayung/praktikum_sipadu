@extends('layouts.app')
@section('title', 'Data Pengajuan')
@section('content')
<h3 class="fw-bold mb-3">Data Pengajuan</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari nomor, nama, atau NIK pemohon...">
            </div>
            <div class="col-md-3">
                <select name="layanan" class="form-select">
                    <option value="">Semua layanan</option>
                    @foreach ($layanans as $l)
                    <option value="{{ $l->id }}" @selected(request('layanan')==$l->id)>
                        {{ $l->nama_layanan }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengajuan::STATUS as $s)
                    <option value="{{ $s }}" @selected(request('status')==$s)>
                        {{ ucfirst($s) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Pengajuan</th>
                        <th>Pemohon</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuans as $p)
                    <tr>
                        <td>{{ $pengajuans->firstItem() + $loop->index }}</td>
                        <td>{{ $p->nomor_pengajuan }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->jenisLayanan->nama_layanan }}</td>
                        <td>{{ $p->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $p->status_badge }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('pengajuan.show', $p) }}" class="btn btn-sm btn-info"
                                title="Detail"><i class="bi bi-eye"></i></a>
                            @if (auth()->user()->hasRole('admin'))
                            <form action="{{ route('pengajuan.destroy', $p) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin menghapus pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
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
        {{ $pengajuans->links() }}
    </div>
</div>
@endsection