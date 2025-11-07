<?php

if (!function_exists('numberToRupiah')) {
    function numberToRupiah(float $angka): string
    {
        return "Rp " . number_format($angka, 0, ',', '.');
    }
}
