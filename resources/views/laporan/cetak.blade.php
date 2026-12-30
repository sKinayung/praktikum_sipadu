<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Pengajuan</title>
    @include('laporan._style')
    <style>
        body {
            padding: 20px;
        }

        .toolbar {
            margin-bottom: 15px;
        }

        .toolbar button {
            padding: 6px 14px;
            cursor: pointer;
        }

        @media print {
            .toolbar {
                display: none;
            }

            body {
                padding: 0;
            }

            @page {
                size: A4 landscape;
                margin: 1cm;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="toolbar">
        <button onclick="window.print()">Cetak</button>
        <button onclick="window.close()">Tutup</button>
    </div>
    @include('laporan._isi')
</body>

</html>