<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
// StringValueBinder: semua sel disimpan sebagai teks
// agar NIK 16 digit tidak berubah menjadi 6,2E+15
class PengajuanExport extends StringValueBinder implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithStyles,
    WithTitle,
    WithCustomValueBinder
{
    private int $nomor = 0;
    public function __construct(private Collection $pengajuans) {}
    public function collection(): Collection
    {
        return $this->pengajuans;
    }
    public function headings(): array
    {
        return [
            'No',
            'Nomor Pengajuan',
            'Tanggal Pengajuan',
            'Nama Pemohon',
            'NIK',
            'Jenis Layanan',
            'Keperluan',
            'Status',
            'Petugas',
            'Tanggal Selesai',
            'Catatan',
        ];
    }
    // Mengatur isi setiap baris
    public function map(mixed $p): array
    {
        return [
            ++$this->nomor,
            $p->nomor_pengajuan,
            $p->created_at->format('d/m/Y H:i'),
            $p->user->name,
            $p->user->nik ?? '-',
            $p->jenisLayanan->nama_layanan,
            $p->keperluan,
            ucfirst($p->status),
            $p->petugas->name ?? '-',
            $p->tanggal_selesai ? $p->tanggal_selesai->format('d/m/Y H:i') : '-',
            $p->catatan ?? '-',
        ];
    }
    // Baris judul kolom dicetak tebal
    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
    public function title(): string
    {
        return 'Laporan Pengajuan';
    }
}
