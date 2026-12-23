<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        // Warga hanya melihat pengajuannya sendiri; role lain melihat semua
        $query = $user->role === 'warga'
            ? Pengajuan::where('user_id', $user->id)
            : Pengajuan::query();
        $statistik = [
            'total' => (clone $query)->count(),
            'diajukan' => (clone $query)->where('status', 'diajukan')->count(),
            'diproses' => (clone $query)->where('status', 'diproses')->count(),
            'selesai' => (clone $query)->where('status', 'selesai')->count(),
            'ditolak' => (clone $query)->where('status', 'ditolak')->count(),
        ];
        $terbaru = (clone $query)->with(['user', 'jenisLayanan'])
            ->latest()->take(5)->get();
        $totalWarga = User::where('role', 'warga')->count();
        $totalLayanan = JenisLayanan::where('is_active', true)->count();
        return view('dashboard', compact(
            'statistik',
            'terbaru',
            'totalWarga',
            'totalLayanan'
        ));
    }
}
