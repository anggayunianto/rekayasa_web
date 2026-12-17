<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lamaran extends Model
{
    protected $fillable = [
        'lowongan_id',
        'pelamar_id',
        'tanggal_lamaran',
        'cv_path',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lamaran' => 'date',
        ];
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(Pelamar::class);
    }
}
