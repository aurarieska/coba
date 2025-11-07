<?php 

namespace App\Http\Controllers;

use App\Http\Controllers\Controller; // pastikan ini ada kalau Controller di namespace ini

class HelperController extends Controller
{
    public function toRupiah()
    {
        $angka = 250000;
        $result = numberToRupiah($angka);

        return response()->json([
            'result' => $result
        ]);
    }

    public function toNumber()
    {
        $rupiah = "Rp 1.250.000";
        $result = rupiahToNumber($rupiah);

        return response()->json([
            'result' => $result
        ]);
    }

    // -----------------------------
    // RANDOM STRING
    // -----------------------------
    public function randomString()
    {
        $result = generateRandomString(16);

        return response()->json([
            'result' => $result
        ]);
    }

    // -----------------------------
    // TELEGRAM TOKEN
    // -----------------------------
    public function token()
    {
        $token = get_token();

        return response()->json([
            'token' => $token
        ]);
    }

    public function sendTelegram()
    {
        $chat_id = "5251364152";
        $message = "tes bot tm11 aura";

        $status = send_msg_telegram($chat_id, $message);

        return response()->json([
            'success' => $status
        ]);
    }
}
