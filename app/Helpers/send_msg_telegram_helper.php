<?php

if (!function_exists('send_msg_telegram')) {
    function send_msg_telegram(string $chat_id, string $message): bool
    {
        $token = get_token();
        if (!$token) return false;

        $url = "https://api.telegram.org/bot{$token}/sendMessage";

        $params = [
            'chat_id' => $chat_id,
            'text'    => $message
        ];

        $response = file_get_contents($url . "?" . http_build_query($params));

        return $response ? true : false;
    }
}
