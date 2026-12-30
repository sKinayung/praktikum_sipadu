<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Pengajuan;
use App\Models\RiwayatPengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $pengajuans = Pengajuan::with(['user', 'jenisLayanan'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nomor_pengajuan', 'like', "%{$q}%")
                        ->orWhereHas('user', fn($u) => $u
                            ->where('name', 'like', "%{$q}%")
                            ->orWhere('nik', 'like', "%{$q}%"));
                });
            })
            ->when(
                $request->status,
                fn($query, $status) => $query->where('status', $status)
            )
            ->when(
                $request->layanan,
                fn($query, $layanan) => $query->where('jenis_layanan_id', $layanan)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $layanans = JenisLayanan::orderBy('nama_layanan')->get();
        return view('pengajuan.index', compact('pengajuans', 'layanans'));
    }
    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(['user', 'jenisLayanan', 'petugas']);
        $riwayats = RiwayatPengajuan::with('user')
            ->where('pengajuan_id', $pengajuan->id)->oldest()->get();
        return view('pengajuan.show', compact('pengajuan', 'riwayats'));
    }
    public function updateStatus(Request $request, Pengajuan $pengajuan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Pengajuan::STATUS)],
            'catatan' => 'nullable|required_if:status,ditolak|string|max:500',
        ]);
        $data['petugas_id'] = $request->user()->id;
        $data['tanggal_selesai'] = in_array($data['status'], ['selesai', 'ditolak'])
            ? now() : null;
        $pengajuan->update($data);
        // Catat ke riwayat status
        RiwayatPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => $request->user()->id,
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);
        return redirect()->route('pengajuan.show', $pengajuan)
            ->with(
                'success',
                'Status pengajuan diperbarui menjadi "' . $data['status'] . '".'
            );
    }
    public function destroy(Pengajuan $pengajuan)
    {
        if ($pengajuan->berkas) {
            Storage::disk('local')->delete($pengajuan->berkas);
        }
        $pengajuan->delete();
        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }
    // Menampilkan berkas dari folder privat setelah hak akses diperiksa
    public function berkas(Request $request, Pengajuan $pengajuan)
    {
        $user = $request->user();
        abort_if($user->role === 'warga' && $pengajuan->user_id != $user->id, 403);
        abort_unless(
            $pengajuan->berkas && Storage::disk('local')->exists($pengajuan->berkas),
            404
        );
        return response()->file(Storage::disk('local')->path($pengajuan->berkas));
    }
}
