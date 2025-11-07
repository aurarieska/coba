<?php

if (!function_exists('rupiahToNumber')) {
    function rupiahToNumber(string $rupiah): int
    {
        $clean = preg_replace('/[^0-9]/', '', $rupiah);
        return intval($clean);
    }
}
