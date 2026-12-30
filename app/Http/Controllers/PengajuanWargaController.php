<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Pengajuan;
use App\Models\RiwayatPengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanWargaController extends Controller
{
    public function index(Request $request)
    {
        $pengajuans = Pengajuan::with('jenisLayanan')
            ->where('user_id', $request->user()->id)
            ->when(
                $request->status,
                fn($query, $status) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('warga.pengajuan.index', compact('pengajuans'));
    }
    public function create()
    {
        $layanans = JenisLayanan::where('is_active', true)
            ->orderBy('nama_layanan')->get();
        return view('warga.pengajuan.create', compact('layanans'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_layanan_id' => [
                'required',
                Rule::exists('jenis_layanans', 'id')->where('is_active', true),
            ],
            'keperluan' => 'required|string|max:500',
            'berkas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // maks 2 MB
        ]);
        // Simpan berkas ke storage/app/private/berkas (folder privat)
        if ($request->hasFile('berkas')) {
            $data['berkas'] = $request->file('berkas')->store('berkas', 'local');
        }
        $data['nomor_pengajuan'] = Pengajuan::buatNomor();
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'diajukan';
        $pengajuan = Pengajuan::create($data);
        // Catat riwayat status pertama
        RiwayatPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => 'diajukan',
            'catatan' => 'Pengajuan dikirim oleh pemohon.',
        ]);
        return redirect()->route('warga.pengajuan.show', $pengajuan)
            ->with('success', 'Pengajuan berhasil dikirim dengan nomor '
                . $pengajuan->nomor_pengajuan . '.');
    }
    public function show(Request $request, Pengajuan $pengajuan)
    {
        // Warga hanya boleh melihat pengajuan miliknya sendiri
        abort_unless($pengajuan->user_id == $request->user()->id, 403);
        $pengajuan->load(['user', 'jenisLayanan', 'petugas']);
        $riwayats = RiwayatPengajuan::with('user')
            ->where('pengajuan_id', $pengajuan->id)->oldest()->get();
        return view('warga.pengajuan.show', compact('pengajuan', 'riwayats'));
    }
    public function destroy(Request $request, Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->user_id == $request->user()->id, 403);
        if ($pengajuan->status !== 'diajukan') {
            return back()->with(
                'error',
                'Pengajuan yang sudah diproses tidak dapat dibatalkan.'
            );
        }
        if ($pengajuan->berkas) {
            Storage::disk('local')->delete($pengajuan->berkas);
        }
        // Riwayatnya ikut terhapus otomatis (cascadeOnDelete di migration)
        $pengajuan->delete();
        return redirect()->route('warga.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
