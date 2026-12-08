<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gedung extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'kode_gedung',
        'nama_gedung',
        'jumlah_lantai',
    ];

    public function ruangans(): HasMany
    {
        return $this->hasMany(Ruangan::class);
    }
}
