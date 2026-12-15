<?php

namespace App\Support;

class StokKasirStatus
{
    public const MUTASI_MASUK = 'masuk';
    public const MUTASI_KELUAR = 'keluar';
    public const MUTASI_PENYESUAIAN = 'penyesuaian';

    public const TAGIHAN_BELUM_LUNAS = 'belum_lunas';
    public const TAGIHAN_SEBAGIAN = 'sebagian';
    public const TAGIHAN_LUNAS = 'lunas';
    public const TAGIHAN_DIBATALKAN = 'dibatalkan';

    public const STRUK_MENUNGGU = 'menunggu';
    public const STRUK_TERKIRIM = 'terkirim';
    public const STRUK_GAGAL = 'gagal';

    public static function tipeMutasi(): array
    {
        return [
            self::MUTASI_MASUK,
            self::MUTASI_KELUAR,
            self::MUTASI_PENYESUAIAN,
        ];
    }

    public static function statusTagihan(): array
    {
        return [
            self::TAGIHAN_BELUM_LUNAS,
            self::TAGIHAN_SEBAGIAN,
            self::TAGIHAN_LUNAS,
            self::TAGIHAN_DIBATALKAN,
        ];
    }

    public static function statusStruk(): array
    {
        return [
            self::STRUK_MENUNGGU,
            self::STRUK_TERKIRIM,
            self::STRUK_GAGAL,
        ];
    }
}