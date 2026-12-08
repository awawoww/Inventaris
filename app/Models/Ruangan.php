<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruangan extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'gedung_id',
        'jenis_ruangan_id',
        'kode_ruangan',
        'nama_ruangan',
        'lantai',
        'kondisi_ruangan',
        'penanggung_jawab',
        'baris_posisi',
        'urutan',
    ];

    public function gedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class);
    }

    public function jenisRuangan(): BelongsTo
    {
        return $this->belongsTo(JenisRuangan::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function jadwalPemeliharaans(): HasMany
    {
        return $this->hasMany(JadwalPemeliharaan::class);
    }

    public function kondisiLabel(): string
    {
        return match ($this->kondisi_ruangan) {
            'baik' => 'Baik',
            'perbaikan' => 'Dalam perbaikan',
            'rusak_berat' => 'Rusak berat',
            default => ucfirst($this->kondisi_ruangan),
        };
    }

    public function kondisiShortLabel(): string
    {
        return match ($this->kondisi_ruangan) {
            'baik' => 'Baik',
            'perbaikan' => 'Perbaikan',
            'rusak_berat' => 'Rusak berat',
            default => ucfirst($this->kondisi_ruangan),
        };
    }
}
