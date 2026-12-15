<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Tagihan;
use InvalidArgumentException;

class StokKasirService
{
    public function hitungSaldoMutasi(Barang $barang, string $tipe, int $jumlah): int
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah mutasi stok minimal 1.');
        }

        $stokAwal = (int) $barang->stok_saat_ini;

        return match ($tipe) {
            'masuk' => $stokAwal + $jumlah,
            'keluar' => $this->kurangiStok($stokAwal, $jumlah),
            'penyesuaian' => $jumlah,
            default => throw new InvalidArgumentException('Tipe mutasi stok tidak valid.'),
        };
    }

    private function kurangiStok(int $stokAwal, int $jumlah): int
    {
        if ($jumlah > $stokAwal) {
            throw new InvalidArgumentException('Stok barang tidak mencukupi untuk pengeluaran ini.');
        }

        return $stokAwal - $jumlah;
    }

    public function hitungTotalTagihan(Tagihan $tagihan): float
    {
        $tagihan->loadMissing(['detailTindakan', 'detailObat']);

        $totalTindakan = $tagihan->detailTindakan->sum(function ($item) {
            return (int) $item->jumlah * (float) $item->harga;
        });

        $totalObat = $tagihan->detailObat->sum(function ($item) {
            return (int) $item->jumlah * (float) $item->harga_satuan;
        });

        return round((float) ($totalTindakan + $totalObat), 2);
    }
}