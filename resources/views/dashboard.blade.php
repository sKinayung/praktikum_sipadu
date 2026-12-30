@extends('layouts.app')
@section('title', 'Dashboard')
{{-- Library Chart.js dimuat paling awal agar bisa dipakai juga oleh widget kreasi --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard</h3>
        <p class="text-muted mb-0">
            Halo, {{ auth()->user()->name }} ({{ auth()->user()->role_label }})
        </p>
    </div>
    @if (auth()->user()->hasRole('warga') && Route::has('warga.pengajuan.create'))
    <a href="{{ route('warga.pengajuan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Ajukan Layanan
    </a>
    @endif
</div>
@php
$kartu = [
['label' => 'Total Pengajuan', 'nilai' => $statistik['total'],
'warna' => 'primary', 'ikon' => 'bi-files'],
['label' => 'Diajukan', 'nilai' => $statistik['diajukan'],
'warna' => 'secondary', 'ikon' => 'bi-hourglass-split'],
['label' => 'Diproses', 'nilai' => $statistik['diproses'],
'warna' => 'warning', 'ikon' => 'bi-gear'],
['label' => 'Selesai', 'nilai' => $statistik['selesai'],
'warna' => 'success', 'ikon' => 'bi-check2-circle'],
['label' => 'Ditolak', 'nilai' => $statistik['ditolak'],
'warna' => 'danger', 'ikon' => 'bi-x-circle'],
];
@endphp
<div class="row g-3 mb-4">
    @foreach ($kartu as $k)
    <div class="col-6 col-lg">
        <div class="card shadow-sm border-start border-4 border-{{ $k['warna'] }}">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">{{ $k['label'] }}</div>
                    <div class="fs-3 fw-bold">{{ $k['nilai'] }}</div>
                </div>
                <i class="bi {{ $k['ikon'] }} stat-icon text-{{ $k['warna'] }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Pengajuan 6 Bulan Terakhir</div>
            <div class="card-body"><canvas id="grafikBulan" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Komposisi Status</div>
            <div class="card-body"><canvas id="grafikStatus"></canvas></div>
        </div>
    </div>
</div>
@unless (auth()->user()->hasRole('warga'))
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <i class="bi bi-people text-info"></i>
                Jumlah warga terdaftar: <strong>{{ $totalWarga }}</strong>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <i class="bi bi-list-check text-info"></i>
                Jenis layanan aktif: <strong>{{ $totalLayanan }}</strong>
            </div>
        </div>
    </div>
</div>
@endunless
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">5 Pengajuan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pengajuan</th>
                    @unless (auth()->user()->hasRole('warga'))<th>Pemohon</th>@endunless
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $p)
                <tr>
                    <td>{{ $p->nomor_pengajuan }}</td>
                    @unless (auth()->user()->hasRole('warga'))
                    <td>{{ $p->user->name }}</td>
                    @endunless
                    <td>{{ $p->jenisLayanan->nama_layanan }}</td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status_badge }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{-- Tempat widget hasil Kreasi Mandiri (jika file-nya ada) --}}
@includeIf('dashboard-kreasi')
@endsection
@push('scripts')
<script>
    new Chart(document.getElementById('grafikBulan'), {
        type: 'bar',
        data: {
            labels: @json($grafikBulan['label']),
            datasets: [{
                label: 'Jumlah pengajuan',
                data: @json($grafikBulan['jumlah']),
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
    new Chart(document.getElementById('grafikStatus'), {
        type: 'doughnut',
        data: {
            labels: @json($grafikStatus['label']),
            datasets: [{
                data: @json($grafikStatus['jumlah']),
                backgroundColor: ['#6c757d', '#ffc107', '#198754', '#dc3545']
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush