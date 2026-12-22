<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'nik',
        'no_hp',
        'alamat',
        'role',
        'is_active',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // password otomatis dienkripsi saatdisimpan
            'is_active' => 'boolean',
        ];
    }
    // Daftar role yang tersedia di aplikasi
    public const ROLES = [
        'admin' => 'Administrator',
        'petugas' => 'Petugas Pelayanan',
        'kepala' => 'Kepala / Pimpinan',
        'warga' => 'Warga',
    ];
    // Relasi: satu warga punya banyak pengajuan
    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'user_id');
    }
    // Cek role, contoh: $user->hasRole('admin', 'petugas')
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }
    // Nama role yang enak dibaca, contoh: $user->role_label
    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
