<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $fillable = [
        'nama_bidang',
        'deskripsi',
    ];

    public function lowongans(): HasMany
    {
        return $this->hasMany(Lowongan::class);
    }
}
