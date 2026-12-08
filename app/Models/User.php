<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'identity_number',
    'email',
    'role',
    'status',
    'password',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function siswaProfile(): HasOne
    {
        return $this->hasOne(SiswaProfile::class);
    }

    public function guruProfile(): HasOne
    {
        return $this->hasOne(GuruProfile::class);
    }

    public function sarprasProfile(): HasOne
    {
        return $this->hasOne(SarprasProfile::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function isPelapor(): bool
    {
        return in_array($this->role, ['siswa', 'guru'], true);
    }

    public function isSarpras(): bool
    {
        return $this->role === 'sarpras';
    }

    public function isAdminSistem(): bool
    {
        return $this->role === 'admin_sistem';
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'siswa' => 'Siswa',
            'guru' => 'Guru',
            'sarpras' => 'Sarpras',
            'admin_sistem' => 'Admin Sistem',
            default => ucfirst($this->role),
        };
    }

    public function subtitle(): string
    {
        return match ($this->role) {
            'siswa' => 'Siswa · '.($this->siswaProfile?->kelas ?? 'SMKN 11 Bandung'),
            'guru' => 'Guru · NIP '.($this->identity_number ?? '-'),
            'sarpras' => 'Pengelola Sarpras',
            'admin_sistem' => 'Administrator Sistem',
            default => $this->roleLabel(),
        };
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            'sarpras' => 'sarpras.dashboard',
            'admin_sistem' => 'admin.dashboard',
            default => 'pengguna.dashboard',
        };
    }
}
