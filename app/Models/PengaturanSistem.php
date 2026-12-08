<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanSistem extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'nama_sekolah',
        'tahun_ajaran',
        'nama_aplikasi',
        'notifikasi_privat',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'notifikasi_privat' => 'boolean',
        ];
    }

    public static function current(): self
    {
        try {
            return static::first() ?? new static([
                'nama_sekolah' => 'SMKN 11 Bandung',
                'tahun_ajaran' => '2026 / 2027',
                'nama_aplikasi' => 'InspeksiKu — Sistem Inventaris Sekolah',
                'notifikasi_privat' => true,
            ]);
        } catch (\Throwable) {
            return new static([
                'nama_sekolah' => 'SMKN 11 Bandung',
                'tahun_ajaran' => '2026 / 2027',
                'nama_aplikasi' => 'InspeksiKu — Sistem Inventaris Sekolah',
                'notifikasi_privat' => true,
            ]);
        }
    }
}
