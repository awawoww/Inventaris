<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'ruangan_id',
        'kategori_id',
        'kode_asset',
        'nama_asset',
        'jumlah',
        'kondisi_asset',
        'keterangan',
    ];

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class);
    }

    public function kondisiLabel(): string
    {
        return match ($this->kondisi_asset) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak ringan',
            'rusak_sedang' => 'Rusak sedang',
            'rusak_berat' => 'Rusak berat',
            default => ucfirst($this->kondisi_asset),
        };
    }
}
