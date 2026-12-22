<?php

namespace Database\Seeders;

use App\Models\JenisLayanan;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun untuk setiap hak akses (password semua akun: password)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sipadu.test',
            'role' => 'admin',
            'password' => 'password',
        ]);
        $petugas = User::create([
            'name' => 'Siti Petugas',
            'email' => 'petugas@sipadu.test',
            'role' => 'petugas',
            'password' => 'password',
        ]);
        User::create([
            'name' => 'Bapak Kepala',
            'email' => 'kepala@sipadu.test',
            'role' => 'kepala',
            'password' => 'password',
        ]);
        $warga1 = User::create([
            'name' => 'Budi Warga',
            'email' => 'warga@sipadu.test',
            'nik' => '6201010101900001',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1 RT 01/RW 02',
            'role' => 'warga',
            'password' => 'password',
        ]);
        $warga2 = User::create([
            'name' => 'Ani Lestari',
            'email' => 'ani@sipadu.test',
            'nik' => '6201010101920002',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Sudirman No. 5 RT 03/RW 01',
            'role' => 'warga',
            'password' => 'password',
        ]);
        // 2. Jenis layanan
        $daftarLayanan = [
            [
                'kode' => 'SKD',
                'nama_layanan' => 'Surat Keterangan Domisili',
                'persyaratan' => "Fotokopi KTP\nFotokopi Kartu Keluarga\nSurat pengantar RT/RW",
                'estimasi_hari' => 2
            ],
            ['kode' => 'SKTM', 'nama_layanan' => 'Surat Keterangan Tidak Mampu', 'persyaratan' => "Fotokopi KTP\nFotokopi Kartu Keluarga\nSurat pengantar RT/RW\nFoto rumah", 'estimasi_hari' => 3],
            [
                'kode' => 'SKU',
                'nama_layanan' => 'Surat Keterangan Usaha',
                'persyaratan' => "Fotokopi KTP\nFoto tempat usaha\nSurat pengantar RT/RW",
                'estimasi_hari' => 3
            ],
            [
                'kode' => 'SPSKCK',
                'nama_layanan' => 'Surat Pengantar SKCK',
                'persyaratan' => "Fotokopi KTP\nFotokopi Kartu Keluarga\nPas foto 4x6",
                'estimasi_hari' => 2
            ],
            [
                'kode' => 'SKK',
                'nama_layanan' => 'Surat Keterangan Kelahiran',
                'persyaratan' => "Surat keterangan lahir dari bidan/RS\nFotokopi KTP orang tua\nFotokopi Kartu Keluarga",
                'estimasi_hari' => 3
            ],
        ];
        foreach ($daftarLayanan as $data) {
            JenisLayanan::create($data);
        }
        // 3. Contoh 20 pengajuan dengan tanggal mundur (untuk latihan laporan)
        $statuses = ['diajukan', 'diproses', 'selesai', 'ditolak'];
        $layananIds = JenisLayanan::pluck('id')->toArray();
        for ($i = 1; $i <= 20; $i++) {
            $tanggal = now()->subDays($i * 2);
            $status = $statuses[$i % 4];
            $pengajuan = Pengajuan::create([
                'nomor_pengajuan' => 'PGJ-' . $tanggal->format('Ymd') . '-' .
                    str_pad($i, 4, '0', STR_PAD_LEFT),
                'user_id' => $i % 2 == 0 ? $warga1->id : $warga2->id,
                'jenis_layanan_id' => $layananIds[$i % count($layananIds)],
                'keperluan' => 'Contoh keperluan pengajuan ke-' . $i,
                'status' => $status,
                'catatan' => $status == 'ditolak' ? 'Berkas persyaratan belum lengkap.' : null,
                'petugas_id' => $status == 'diajukan' ? null : $petugas->id,
                'tanggal_selesai' => in_array($status, ['selesai', 'ditolak'])
                    ? $tanggal->copy()->addDay() : null,
            ]);
            $pengajuan->created_at = $tanggal;
            $pengajuan->updated_at = $tanggal;
            $pengajuan->save();
        }
    }
}
