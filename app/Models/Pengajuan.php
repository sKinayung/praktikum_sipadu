<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $fillable = [
        'nomor_pengajuan',
        'user_id',
        'jenis_layanan_id',
        'keperluan',
        'berkas',
        'status',
        'catatan',
        'petugas_id',
        'tanggal_selesai',
    ];
    protected function casts(): array
    {
        return ['tanggal_selesai' => 'datetime'];
    }
    public const STATUS = ['diajukan', 'diproses', 'selesai', 'ditolak'];
    // Pemohon (warga)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function jenisLayanan()
    {
        return $this->belongsTo(JenisLayanan::class);
    }

    // Petugas yang memproses
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Warna badge Bootstrap sesuai status, contoh: $pengajuan->status_badge
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'diajukan' => 'secondary',
            'diproses' => 'warning',
            'selesai' => 'success',
            'ditolak' => 'danger',
            default => 'light',
        };
    }
    // Membuat nomor otomatis, contoh: PGJ-20261110-0001
    public static function buatNomor(): string
    {
        $prefix = 'PGJ-' . now()->format('Ymd') . '-';
        $terakhir = static::where('nomor_pengajuan', 'like', $prefix . '%')
            ->orderBy('nomor_pengajuan', 'desc')
            ->value('nomor_pengajuan');
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;
        return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }
}
