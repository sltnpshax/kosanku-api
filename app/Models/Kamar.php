<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kamar extends Model
{
    protected $fillable = [
        'nomor_kamar',
        'tipe',
        'harga_bulanan',
        'status',
        'fasilitas',
    ];

    protected function casts(): array
    {
        return [
            'harga_bulanan' => 'integer',
        ];
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class);
    }
}
