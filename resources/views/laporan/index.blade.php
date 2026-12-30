@extends('layouts.app')
@section('title', 'Laporan Pengajuan')
@section('content')
<h3 class="fw-bold mb-3">Laporan Pengajuan</h3>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.index') }}"
            class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" value="{{ $filter['tanggal_awal'] }}"
                    class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ $filter['tanggal_akhir'] }}"
                    class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Pengajuan::STATUS as $s)
                    <option value="{{ $s }}" @selected($filter['status']==$s)>
                        {{ ucfirst($s) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Layanan</label>
                <select name="layanan" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($layanans as $l)
                    <option value="{{ $l->id }}" @selected($filter['layanan']==$l->id)>
                        {{ $l->nama_layanan }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Tampilkan
                </button>
            </div>
        </form>
        @php $parameter = array_filter($filter); @endphp
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('laporan.cetak', $parameter) }}" target="_blank"
                class="btn btn-secondary"><i class="bi bi-printer"></i> Cetak</a>
            <a href="{{ route('laporan.pdf', $parameter) }}" target="_blank"
                class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
            <a href="{{ route('laporan.excel', $parameter) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Excel
            </a>
        </div>
        <p class="small text-muted mt-2 mb-0">
            Setelah mengubah filter, klik <strong>Tampilkan</strong> dulu,
            baru klik Cetak/PDF/Excel.
        </p>
    </div>
</div>
<div class="row g-3 mb-4">
    @foreach ([
    'total' => 'primary', 'diajukan' => 'secondary', 'diproses' => 'warning',
    'selesai' => 'success', 'ditolak' => 'danger',
    ] as $kunci => $warna)
    <div class="col-6 col-lg">
        <div class="card shadow-sm border-start border-4 border-{{ $warna }}">
            <div class="card-body py-2">
                <div class="small text-muted">{{ ucfirst($kunci) }}</div>
                <div class="fs-4 fw-bold">{{ $ringkasan[$kunci] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">
        Pratinjau Data ({{ $pengajuans->count() }} pengajuan)
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nomor</th>
                    <th>Tanggal</th>
                    <th>Pemohon</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nomor_pengajuan }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->jenisLayanan->nama_layanan }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status_badge }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td>{{ $p->petugas->name ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        Tidak ada data pada periode ini. Coba ubah tanggal awal.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection