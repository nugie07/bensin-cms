<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Dma\DmaTblDriver;
use App\Models\Dom\DomTblPiusiReport;
use App\Services\PiusiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use DB;

class PuisiDaily extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'piusi:insert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert Piusi Daily';
    private $piusiService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();  
        $this->piusiService = new PiusiService();  
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // $datetoday     = '2020-12-28';
        $datetoday      = Carbon::today();
        $start_date     = date('Y-m-d 00:00:00', strtotime($datetoday));
        $login          = $this->piusiService->loginPiusi();
        $detail_login   = json_decode($login);
        Session::put("access_token_piusi",$detail_login->access_token);

        $data_transaksi = $this->piusiService->cekTransaksi($start_date);
        if(!empty($data_transaksi)){
            DB::beginTransaction();
            try {

                foreach ($data_transaksi as $keys => $values)
                {
                    $driverData                 = DmaTblDriver::where('driver_id',$values->driver_id)->first();

                    if(!empty($driverData)){
                        $nama_driver            = $driverData->user->name;
                        $device_id              = $driverData->user->device_id;
                    }else{
                        $nama_driver            = '';
                        $device_id              = '';
                    }

                    $response = DomTblPiusiReport::create([
                        'date_time'             => date('Y-m-d h:i:s',strtotime($values->transaction_date)),
                        's_n'                   => '20100161',
                        'pump'                  => $values->pump_id,
                        'reg_number'            => $values->registration_number,
                        'odometer'              => $values->odometer,
                        'measure_unit'          => $values->quantity_unit,
                        'driver_name'           => $nama_driver,
                        'quality'               => $values->quantity,
                        'device_id'             => $device_id,
                    ]);
                }
                DB::commit();
                Log::info('SUKSES SIMPAN DATA PIUSI '.$start_date);

            } catch (\Throwable $th) {
                DB::rollBack();
                Log::info('ERROR SIMPAN DATA PIUSI ' .$start_date);
            }
        }else{
            Log::info('TIDAK ADA DATA UNTUK DISIMPAN : ' .$start_date);
        }
    }
}
