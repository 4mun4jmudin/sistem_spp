<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi secara massal (mass assignment).
     * Sesuai dengan struktur tabel users di database.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'role',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (response API/JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Type casting untuk kolom tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // ============================================================
    // RELASI (Relationships)
    // ============================================================

    /**
     * Satu user (orang tua) memiliki satu siswa.
     * Relasi: users.id -> siswa.id_orangtua
     */
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_orangtua');
    }

    // ============================================================
    // HELPER METHODS
    // ============================================================

    /**
     * Cek apakah user adalah Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah Orang Tua siswa.
     */
    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }
}

