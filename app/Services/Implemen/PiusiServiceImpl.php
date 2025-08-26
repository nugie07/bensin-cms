<?php

namespace App\Services\Implemen;


interface PiusiServiceImpl{
    //get paspor
    public function loginPiusi();
    //paspor
    public function cekTransaksi($start_date);
}
