<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Detail Pengajuan</span>
        <span class="badge bg-{{ $pengajuan->status_badge }} fs-6">
            {{ ucfirst($pengajuan->status) }}
        </span>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th style="width: 220px">Nomor Pengajuan</th>
                <td>{{ $pengajuan->nomor_pengajuan }}</td>
            </tr>
            <tr>
                <th>Tanggal Pengajuan</th>
                <td>{{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <th>Jenis Layanan</th>
                <td>{{ $pengajuan->jenisLayanan->nama_layanan }}</td>
            </tr>
            <tr>
                <th>Nama Pemohon</th>
                <td>{{ $pengajuan->user->name }}</td>
            </tr>
            <tr>
                <th>NIK</th>
                <td>{{ $pengajuan->user->nik ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nomor HP</th>
                <td>{{ $pengajuan->user->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $pengajuan->user->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{!! nl2br(e($pengajuan->keperluan)) !!}</td>
            </tr>
            <tr>
                <th>Berkas Persyaratan</th>
                <td>
                    @if ($pengajuan->berkas)
                    <a href="{{ route('pengajuan.berkas', $pengajuan) }}" target="_blank"
                        class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-paperclip"></i> Lihat Berkas
                    </a>
                    @else
                    -
                    @endif
                </td>
            </tr>
            <tr>
                <th>Diproses oleh</th>
                <td>{{ $pengajuan->petugas->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Selesai</th>
                <td>
                    {{ $pengajuan->tanggal_selesai
 ? $pengajuan->tanggal_selesai->translatedFormat('d F Y, H:i') . ' WIB'
 : '-' }}
                </td>
            </tr>
            <tr>
                <th>Catatan Petugas</th>
                <td>{{ $pengajuan->catatan ?? '-' }}</td>
            </tr>
        </table>
    </div>
</div>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-clock-history"></i> Riwayat Status
    </div>
    <div class="card-body">
        @if (isset($riwayats) && $riwayats->count())
        <ul class="list-group list-group-flush">
            @foreach ($riwayats as $r)
            @php
            $warna = [
            'diajukan' => 'secondary', 'diproses' => 'warning',
            'selesai' => 'success', 'ditolak' => 'danger',
            ][$r->status];
            @endphp
            <li class="list-group-item px-0">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <span>
                        <span class="badge bg-{{ $warna }}">{{ ucfirst($r->status) }}</span>
                        oleh <strong>{{ $r->user->name ?? 'Sistem' }}</strong>
                    </span>
                    <small class="text-muted">
                        {{ $r->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </small>
                </div>
                @if ($r->catatan)
                <div class="small text-muted mt-1">{{ $r->catatan }}</div>
                @endif
            </li>
            @endforeach
        </ul>
        @else
        <p class="text-muted mb-0">
            Belum ada riwayat status. Riwayat tercatat untuk pengajuan baru
            dan setiap perubahan status.
        </p>
        @endif
    </div>
</div>