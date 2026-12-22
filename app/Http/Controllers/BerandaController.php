<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;

class BerandaController extends Controller
{
    public function index()
    {
        // Ambil data dari Model, kirim ke View
        $layanans = JenisLayanan::where('is_active', true)->orderBy('nama_layanan')->get();
        return view('beranda', compact('layanans'));
    }
}
