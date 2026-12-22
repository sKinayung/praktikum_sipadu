<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    protected $fillable = [
        'kode',
        'nama_layanan',
        'persyaratan',
        'estimasi_hari',
        'is_active',
    ];
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
