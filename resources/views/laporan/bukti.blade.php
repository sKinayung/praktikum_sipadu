<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bukti Pengajuan {{ $pengajuan->nomor_pengajuan }}</title>
    @include('laporan._style')
    <style>
        body {
            font-size: 12px;
        }

        @page {
            margin: 1.5cm;
        }

        .kotak {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    @include('laporan._kop')
    <div class="judul">
        <h4>BUKTI PENGAJUAN LAYANAN</h4>
        <p>Nomor: {{ $pengajuan->nomor_pengajuan }}</p>
    </div>
    <table class="polos" style="width: 100%;">
        <tr>
            <td style="width: 170px;">Tanggal Pengajuan</td>
            <td style="width: 10px;">:</td>
            <td>{{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td>Nama Pemohon</td>
            <td>:</td>
            <td>{{ $pengajuan->user->name }}</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $pengajuan->user->nik ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $pengajuan->user->alamat ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nomor HP</td>
            <td>:</td>
            <td>{{ $pengajuan->user->no_hp ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jenis Layanan</td>
            <td>:</td>
            <td>{{ $pengajuan->jenisLayanan->nama_layanan }}</td>
        </tr>
        <tr>
            <td>Keperluan</td>
            <td>:</td>
            <td>{{ $pengajuan->keperluan }}</td>
        </tr>
        <tr>
            <td>Status</td>
            <td>:</td>
            <td><strong>{{ strtoupper($pengajuan->status) }}</strong></td>
        </tr>
        <tr>
            <td>Diproses oleh</td>
            <td>:</td>
            <td>{{ $pengajuan->petugas->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal Selesai</td>
            <td>:</td>
            <td>
                {{ $pengajuan->tanggal_selesai ? $pengajuan->tanggal_selesai->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
            </td>
        </tr>
        <tr>
            <td>Catatan Petugas</td>
            <td>:</td>
            <td>{{ $pengajuan->catatan ?? '-' }}</td>
        </tr>
    </table>
    <div class="kotak">
        <strong>Persyaratan yang dibawa saat pengambilan dokumen:</strong><br>
        {!! nl2br(e($pengajuan->jenisLayanan->persyaratan ?? '-')) !!}
    </div>
    <p style="font-size: 10px; margin-top: 15px;">
        Simpan bukti ini dan tunjukkan kepada petugas saat mengambil dokumen.
        Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WIB.
    </p>
    @include('laporan._ttd')
</body>

</html>