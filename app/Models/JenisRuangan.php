<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisRuangan extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'nama_jenis',
    ];

    public function ruangans(): HasMany
    {
        return $this->hasMany(Ruangan::class);
    }
}
