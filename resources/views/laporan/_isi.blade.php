@include('laporan._kop')
<div class="judul">
    <h4>LAPORAN PENGAJUAN LAYANAN ADMINISTRASI</h4>
    <p>
        Periode
        {{ \Carbon\Carbon::parse($filter['tanggal_awal'])->translatedFormat('d F Y') }}
        s.d.
        {{ \Carbon\Carbon::parse($filter['tanggal_akhir'])->translatedFormat('d F Y') }}
    </p>
    <p>
        Layanan: {{ $namaLayanan }} | Status:
        {{ $filter['status'] ? ucfirst($filter['status']) : 'Semua status' }}
    </p>
</div>
<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Pengajuan</th>
            <th>Tanggal</th>
            <th>Nama Pemohon</th>
            <th>NIK</th>
            <th>Jenis Layanan</th>
            <th>Status</th>
            <th>Petugas</th>
            <th>Tgl. Selesai</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pengajuans as $i => $p)
        <tr>
            <td class="tengah">{{ $i + 1 }}</td>
            <td>{{ $p->nomor_pengajuan }}</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->user->nik ?? '-' }}</td>
            <td>{{ $p->jenisLayanan->nama_layanan }}</td>
            <td class="tengah">{{ ucfirst($p->status) }}</td>
            <td>{{ $p->petugas->name ?? '-' }}</td>
            <td class="tengah">
                {{ $p->tanggal_selesai ? $p->tanggal_selesai->format('d/m/Y') : '-' }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="tengah">Tidak ada data pada periode ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
<table style="width: 100%; margin-top: 12px;">
    <tr>
        <td style="width: 50%; vertical-align: top;">
            <strong>Ringkasan Status</strong>
            <table class="polos">
                <tr>
                    <td>Total pengajuan</td>
                    <td>: {{ $ringkasan['total'] }}</td>
                </tr>
                <tr>
                    <td>Diajukan</td>
                    <td>: {{ $ringkasan['diajukan'] }}</td>
                </tr>
                <tr>
                    <td>Diproses</td>
                    <td>: {{ $ringkasan['diproses'] }}</td>
                </tr>
                <tr>
                    <td>Selesai</td>
                    <td>: {{ $ringkasan['selesai'] }}</td>
                </tr>
                <tr>
                    <td>Ditolak</td>
                    <td>: {{ $ringkasan['ditolak'] }}</td>
                </tr>
            </table>
        </td>
        <td style="vertical-align: top;">
            <strong>Rekap per Jenis Layanan</strong>
            <table class="polos">
                @forelse ($perLayanan as $nama => $jumlah)
                <tr>
                    <td>{{ $nama }}</td>
                    <td>: {{ $jumlah }}</td>
                </tr>
                @empty
                <tr>
                    <td>-</td>
                </tr>
                @endforelse
            </table>
        </td>
    </tr>
</table>
<p style="font-size: 9px; margin-top: 10px;">
    Dicetak oleh {{ $pencetak }} pada {{ now()->translatedFormat('d F Y H:i') }} WIB
</p>
@include('laporan._ttd')