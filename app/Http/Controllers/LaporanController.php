<?php

namespace App\Http\Controllers;

use App\Exports\PengajuanExport;
use App\Models\JenisLayanan;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    // Halaman laporan dengan filter dan pratinjau
    public function index(Request $request)
    {
        $data = $this->dataLaporan($request);
        $data['layanans'] = JenisLayanan::orderBy('nama_layanan')->get();
        return view('laporan.index', $data);
    }
    // Halaman cetak langsung (print)
    public function cetak(Request $request)
    {
        return view('laporan.cetak', $this->dataLaporan($request));
    }
    // Unduh/tampilkan PDF
    public function pdf(Request $request)
    {
        $pdf = Pdf::loadView('laporan.pdf', $this->dataLaporan($request))
            ->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-pengajuan-' . now()->format('Ymd-His') . '.pdf');
    }
    // Unduh Excel
    public function excel(Request $request)
    {
        $data = $this->dataLaporan($request);
        return Excel::download(
            new PengajuanExport($data['pengajuans']),
            'laporan-pengajuan-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
    // Bukti pengajuan PDF (warga pemilik dan staf)
    public function bukti(Request $request, Pengajuan $pengajuan)
    {
        $user = $request->user();
        abort_if($user->role === 'warga' && $pengajuan->user_id != $user->id, 403);
        $pengajuan->load(['user', 'jenisLayanan', 'petugas']);
        $pdf = Pdf::loadView('laporan.bukti', compact('pengajuan'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('bukti-' . $pengajuan->nomor_pengajuan . '.pdf');
    }
    // Surat resmi PDF, hanya untuk pengajuan yang sudah selesai
    public function surat(Request $request, Pengajuan $pengajuan)
    {
        $user = $request->user();
        abort_if($user->role === 'warga' && $pengajuan->user_id != $user->id, 403);
        abort_unless(
            $pengajuan->status === 'selesai',
            403,
            'Surat hanya dapat dicetak untuk pengajuan yang sudah selesai.'
        );
        $pengajuan->load(['user', 'jenisLayanan', 'petugas']);
        $nomorSurat = $this->nomorSurat($pengajuan);
        $pdf = Pdf::loadView('laporan.surat', compact('pengajuan', 'nomorSurat'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream('surat-' . $pengajuan->nomor_pengajuan . '.pdf');
    }
    // Contoh hasil: 470/0021/SKD/XI/2026
    // (kode/nomor urut/kode layanan/bulan romawi/tahun)
    private function nomorSurat(Pengajuan $pengajuan): string
    {
        $romawi = [
            'I',
            'II',
            'III',
            'IV',
            'V',
            'VI',
            'VII',
            'VIII',
            'IX',
            'X',
            'XI',
            'XII',
        ];
        $tanggal = $pengajuan->tanggal_selesai ?? now();
        return config('sipadu.kode_surat', '470') . '/'
            . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) . '/'
            . $pengajuan->jenisLayanan->kode . '/'
            . $romawi[$tanggal->month - 1] . '/'
            . $tanggal->year;
    }
    // ====== Dipakai bersama oleh index, cetak, pdf, dan excel ======
    private function dataLaporan(Request $request): array
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
            'status' => 'nullable|in:diajukan,diproses,selesai,ditolak',
            'layanan' => 'nullable|integer',
        ]);
        // Bawaan: tanggal 1 bulan ini sampai hari ini
        $filter = [
            'tanggal_awal' => $request->input('tanggal_awal')
                ?: now()->startOfMonth()->toDateString(),
            'tanggal_akhir' => $request->input('tanggal_akhir') ?: now()->toDateString(),
            'status' => $request->input('status'),
            'layanan' => $request->input('layanan'),
        ];
        $pengajuans = Pengajuan::with(['user', 'jenisLayanan', 'petugas'])
            ->whereDate('created_at', '>=', $filter['tanggal_awal'])
            ->whereDate('created_at', '<=', $filter['tanggal_akhir'])
            ->when($filter['status'], fn($q, $status) => $q->where('status', $status))
            ->when(
                $filter['layanan'],
                fn($q, $layanan) => $q->where('jenis_layanan_id', $layanan)
            )
            ->orderBy('created_at')
            ->get();
        $ringkasan = [
            'total' => $pengajuans->count(),
            'diajukan' => $pengajuans->where('status', 'diajukan')->count(),
            'diproses' => $pengajuans->where('status', 'diproses')->count(),
            'selesai' => $pengajuans->where('status', 'selesai')->count(),
            'ditolak' => $pengajuans->where('status', 'ditolak')->count(),
        ];
        // Rekap jumlah pengajuan per jenis layanan
        $perLayanan = $pengajuans
            ->groupBy(fn($p) => $p->jenisLayanan->nama_layanan)
            ->map->count();
        $namaLayanan = $filter['layanan']
            ? (JenisLayanan::find($filter['layanan'])->nama_layanan ?? '-')
            : 'Semua layanan';
        return [
            'filter' => $filter,
            'pengajuans' => $pengajuans,
            'ringkasan' => $ringkasan,
            'perLayanan' => $perLayanan,
            'namaLayanan' => $namaLayanan,
            'pencetak' => $request->user()->name,
        ];
    }
}
