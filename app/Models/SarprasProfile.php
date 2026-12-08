<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SarprasProfile extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'kode_sarpras',
        'nama_sarpras',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
