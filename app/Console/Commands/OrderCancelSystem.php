<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Constants\Constant;
use App\Models\Dom\DomTblOrder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use DB;

class OrderCancelSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'canceled:system';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel Order By System';
    private $piusiService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();  
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        
        $datetoday      = Carbon::now()->format('Y-m-d');
        $dt             = Carbon::now();
        $dateFilter     = $dt->subMinutes(10);

        $response       = DomTblOrder::where('status',Constant::ORDER_PAYMENT_SUCCESS)
                            ->whereDate('order_time','<=',$datetoday)
                            ->whereTime('order_time','<',$dateFilter);

        $response->update([
            'status'     => Constant::ORDER_CANCEL
        ]);

    }
}
