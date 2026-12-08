<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'nama_kategori',
    ];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
}
