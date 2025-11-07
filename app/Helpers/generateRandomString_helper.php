<?php

if (!function_exists('generateRandomString')) {
    function generateRandomString(int $length = 16): string
    {
        return bin2hex(random_bytes($length / 2));
    }
}
