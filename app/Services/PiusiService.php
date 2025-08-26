<?php

namespace App\Services;


use App\Services\PiusiHandler;
use App\Services\Implemen\PiusiServiceImpl;


class PiusiService implements PiusiServiceImpl{
    private $base = 'api';

    public function loginPiusi()
    {
        return PiusiHandler::requestWithoutAccessToken("POST","{$this->base}/auth/token",[
            "client_id" => "PIUSI-2820-YFUSD",
            "client_secret" => "416DB0452041AA43CCE7989F8A524C81"
        ]);
    }

    public function cekTransaksi($start_date)
    {
        return PiusiHandler::request("POST","{$this->base}/v1/transactions/1/9999999",[
            "start_date"  => $start_date
        ]);
    }
    

}
