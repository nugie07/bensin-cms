<?php

namespace App\Services;


use App\Services\ApiHandler;
use App\Services\TelegramHandler;
use App\Services\Implemen\HashPasswordImpl;


class HashPassword implements HashPasswordImpl{
    private $base   = 'api';

    public function hashPassword($password)
    {
        return ApiHandler::requestWithoutAccessToken("GET","{$this->base}/utils/uma/bcrypt?string_to_hash={$password}");
    }

    public function bothTelegram($pesan)
    {
        $apikey = env('TELEGRAM_API_KEY');
        return TelegramHandler::requestWithoutAccessToken("POST","{$apikey}/sendMessage",[
            "chat_id" =>  env('TELEGRAM_API_CHAT_ID'),
            "text"    =>  $pesan
        ]);
    }
}
