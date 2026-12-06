<?php

namespace App\Helpers;

class Format
{
    public static function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}