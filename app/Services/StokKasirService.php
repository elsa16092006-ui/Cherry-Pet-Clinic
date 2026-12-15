<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\Tagihan;
use App\Support\StokKasirStatus;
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
            StokKasirStatus::MUTASI_MASUK => $stokAwal + $jumlah,
            StokKasirStatus::MUTASI_KELUAR => $this->kurangiStok($stokAwal, $jumlah),
            StokKasirStatus::MUTASI_PENYESUAIAN => $jumlah,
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

    public function isStokMenipis(Barang $barang): bool
    {
        return (int) $barang->stok_saat_ini <= (int) $barang->stok_minimum;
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

    public function hitungSisaTagihan(Tagihan $tagihan): float
    {
        if ($tagihan->status_tagihan === StokKasirStatus::TAGIHAN_DIBATALKAN) {
            return 0.0;
        }

        $tagihan->loadMissing('pembayaran');

        $totalTagihan = round((float) $tagihan->total_tagihan, 2);
        $totalBayar = round((float) $tagihan->pembayaran->sum('nominal'), 2);
        $sisa = round($totalTagihan - $totalBayar, 2);

        return max(0.0, $sisa);
    }

    public function tentukanStatusTagihan(Tagihan $tagihan): string
    {
        if ($tagihan->status_tagihan === StokKasirStatus::TAGIHAN_DIBATALKAN) {
            return StokKasirStatus::TAGIHAN_DIBATALKAN;
        }

        $tagihan->loadMissing('pembayaran');

        $totalBayar = round((float) $tagihan->pembayaran->sum('nominal'), 2);
        $totalTagihan = round((float) $tagihan->total_tagihan, 2);

        if ($totalBayar <= 0) {
            return StokKasirStatus::TAGIHAN_BELUM_LUNAS;
        }

        if ($totalBayar >= $totalTagihan) {
            return StokKasirStatus::TAGIHAN_LUNAS;
        }

        return StokKasirStatus::TAGIHAN_SEBAGIAN;
    }
}