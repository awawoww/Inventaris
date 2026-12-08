<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanKerusakan extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'kode_laporan',
        'user_id',
        'ruangan_id',
        'asset_id',
        'judul_laporan',
        'deskripsi',
        'tingkat_kerusakan',
        'foto_bukti',
        'status_verifikasi',
        'status_perbaikan',
        'catatan_tindak_lanjut',
        'tanggal_laporan',
        'verified_at',
        'processed_at',
        'completed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_laporan' => 'datetime',
            'verified_at' => 'datetime',
            'processed_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'laporan_id');
    }

    public function statusLabel(): string
    {
        return match ($this->status_perbaikan) {
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status_perbaikan),
        };
    }

    public function tingkatLabel(): string
    {
        return match ($this->tingkat_kerusakan) {
            'ringan' => 'Ringan',
            'sedang' => 'Sedang',
            'berat' => 'Berat',
            default => ucfirst($this->tingkat_kerusakan),
        };
    }

    public function verifikasiLabel(): string
    {
        return match ($this->status_verifikasi) {
            'terverifikasi' => '✓ Terverifikasi',
            'ditolak' => 'Ditolak',
            default => 'Menunggu verifikasi',
        };
    }
}
