<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPengajuan extends Model
{
    protected $fillable = ['pengajuan_id', 'user_id', 'status', 'catatan'];
    // Pengguna yang mengubah status
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
