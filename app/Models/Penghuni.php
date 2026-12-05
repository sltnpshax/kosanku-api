<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penghuni extends Model
{
    protected $fillable = [
        'kamar_id',
        'nama_lengkap',
        'no_hp',
        'nik',
        'tanggal_masuk',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date:Y-m-d',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }
}
