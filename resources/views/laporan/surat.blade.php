<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>
        {{ $pengajuan->jenisLayanan->nama_layanan }} - {{ $pengajuan->user->name }}
    </title>
    @include('laporan._style')
    <style>
        body {
            font-size: 12px;
            line-height: 1.6;
        }

        @page {
            margin: 1.8cm 2cm;
        }

        .isi {
            text-align: justify;
            margin: 10px 0;
        }

        .judul-surat h4 {
            font-size: 14px;
        }
    </style>
</head>

<body>
    @include('laporan._kop')
    <div class="judul judul-surat">
        <h4>{{ strtoupper($pengajuan->jenisLayanan->nama_layanan) }}</h4>
        <p>Nomor: {{ $nomorSurat }}</p>
    </div>
    <p class="isi">
        Yang bertanda tangan di bawah ini, {{ config('sipadu.jabatan_pimpinan') }},
        dengan ini menerangkan bahwa:
    </p>
    <table class="polos" style="width: 100%; margin-left: 25px;">
        <tr>
            <td style="width: 140px;">Nama</td>
            <td style="width: 10px;">:</td>
            <td><strong>{{ $pengajuan->user->name }}</strong></td>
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
    </table>
    <p class="isi">
        Orang tersebut di atas adalah benar warga {{ config('sipadu.wilayah') }}
        dan telah mengajukan permohonan
        {{ $pengajuan->jenisLayanan->nama_layanan }} dengan nomor pengajuan
        {{ $pengajuan->nomor_pengajuan }}.
        Surat ini diberikan untuk keperluan: <strong>{{ $pengajuan->keperluan }}</strong>.
    </p>
    <p class="isi">
        Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan
        sebagaimana mestinya.
    </p>
    @include('laporan._ttd')
</body>

</html>