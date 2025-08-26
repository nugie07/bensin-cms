<?php

namespace App\Services;

use App\Services\TelegramHandler;
use App\Services\Implemen\TelegramImpl;

use App\Constants\Constant;
use App\Models\Users;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use DB;


class TelegramService implements TelegramImpl{
    // private $base = env('TELEGRAM_API_KEY');

    public function bothTelegram($pesan)
    {
        // $url                        = "https://api.telegram.org/bot1784337162:AAEunlm2aq-cXSoN6tzZl_x8P8ORIuR5kZs/sendMessage";
        $url                        = env('TELEGRAM_API_URI').env('TELEGRAM_API_KEY')."/sendMessage";
        $chat_id                    = env('TELEGRAM_API_CHAT_ID');
        $client                     = new \GuzzleHttp\Client();

        $results                    = $client->request('POST', $url, 
                                    [
                                        'headers' => [
                                            "Content-Type"  => 'application/json',
                                            "Accept"        => 'application/json'
                                        ],
                                        'json' => [
                                            'chat_id'     => env('TELEGRAM_API_CHAT_ID'),
                                            'text'        => $pesan,
                                        ]
                                    ]);
        $statusCode             = $results->getStatusCode();
        $content                = $results->getBody();
        
        return $statusCode;
    }

}
