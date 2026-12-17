<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $fillable = [
        'perusahaan_id',
        'bidang_id',
        'judul_lowongan',
        'deskripsi',
        'lokasi',
        'jenis_pekerjaan',
        'gaji',
        'tanggal_dibuka',
        'tanggal_ditutup',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dibuka' => 'date',
            'tanggal_ditutup' => 'date',
        ];
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }
}
