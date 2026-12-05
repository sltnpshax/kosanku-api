<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Kamar;
use InvalidArgumentException;

class SewaKamarCalculator
{
    private const float BIAYA_ADMIN = 25000.0;
    private const float DISKON_TAHUNAN = 0.10;

    public function __construct(
        private readonly Kamar $kamar
    ) {}

    public function hitungTotalTagihan(int $durasiBulan): array
    {
        if ($durasiBulan < 1) {
            throw new InvalidArgumentException('Durasi sewa minimal 1 bulan.');
        }

        $subtotal = (float) $this->kamar->harga_bulanan * $durasiBulan;
        $potongan = $this->hitungDiskon($subtotal, $durasiBulan);
        $totalBayar = ($subtotal - $potongan) + self::BIAYA_ADMIN;

        return [
            'nomor_kamar' => $this->kamar->nomor_kamar,
            'tipe' => $this->kamar->tipe,
            'durasi_bulan' => $durasiBulan,
            'subtotal' => $subtotal,
            'diskon' => $potongan,
            'biaya_admin' => self::BIAYA_ADMIN,
            'total_bayar' => $totalBayar,
        ];
    }

    private function hitungDiskon(float $subtotal, int $durasiBulan): float
    {
        if ($durasiBulan >= 12) {
            return $subtotal * self::DISKON_TAHUNAN;
        }

        return 0.0;
    }
}
