<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisLayananController extends Controller
{
    public function index(Request $request)
    {
        $layanans = JenisLayanan::withCount('pengajuans')
            ->when($request->q, function ($query, $q) {
                $query->where('nama_layanan', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%");
            })
            ->orderBy('nama_layanan')
            ->paginate(10)
            ->withQueryString();
        return view('jenis-layanan.index', compact('layanans'));
    }
    public function create()
    {
        return view('jenis-layanan.form', [
            'jenisLayanan' => new JenisLayanan([
                'estimasi_hari' => 3,
                'is_active' => true,
            ]),
        ]);
    }
    public function store(Request $request)
    {
        JenisLayanan::create($this->validasi($request));
        return redirect()->route('jenis-layanan.index')
            ->with('success', 'Jenis layanan berhasil ditambahkan.');
    }
    public function edit(JenisLayanan $jenisLayanan)
    {
        return view('jenis-layanan.form', compact('jenisLayanan'));
    }
    public function update(Request $request, JenisLayanan $jenisLayanan)
    {
        $jenisLayanan->update($this->validasi($request, $jenisLayanan));
        return redirect()->route('jenis-layanan.index')
            ->with('success', 'Jenis layanan berhasil diperbarui.');
    }
    public function destroy(JenisLayanan $jenisLayanan)
    {
        if ($jenisLayanan->pengajuans()->exists()) {
            return back()->with(
                'error',
                'Layanan ini sudah dipakai di data pengajuan. Nonaktifkan saja.'
            );
        }
        $jenisLayanan->delete();
        return back()->with('success', 'Jenis layanan berhasil dihapus.');
    }
    private function validasi(Request $request, ?JenisLayanan $jenisLayanan = null): array
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('jenis_layanans', 'kode')->ignore($jenisLayanan?->id),
            ],
            'nama_layanan' => 'required|string|max:150',
            'persyaratan' => 'nullable|string|max:1000',
            'estimasi_hari' => 'required|integer|min:1|max:60',
        ]);
        $data['kode'] = strtoupper($data['kode']);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
