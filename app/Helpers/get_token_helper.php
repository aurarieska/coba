<?php

if (!function_exists('get_token')) {
    function get_token(): string
    {
        return getenv('TELEGRAM_BOT_TOKEN') ?: '';
    }
}
