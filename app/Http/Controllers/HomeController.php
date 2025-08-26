<?php

namespace App\Http\Controllers;

use App\Models\Dom\DomTblOrder;
use App\Models\Dma\DmaTblDriver;
use App\Models\Uma\UmaTblUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use App\Constants\Constant;
use App\Services\Response;
use DataTables;
use DB;
use \stdClass;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function viewHome()
    {
        //new order
        $new_order           = DB::table('dom.dom_tbl_order')->select(DB::raw('count(*) as new_order'))
                                ->where('status', Constant::ORDER_PAYMENT_SUCCESS)
                                ->first();

        //in progress
        $in_progress         = DB::table('dom.dom_tbl_order')->select(DB::raw('count(*) as in_progress'))
                                ->where('status', Constant::ORDER_ONPROGRESS)
                                ->first();

        //Completed
        $completed           = DB::table('dom.dom_tbl_order')->select(DB::raw('count(*) as completed'))
                                ->where('status', Constant::ORDER_DONE)
                                ->first();

        //canceled
        $order_cancel        = DB::table('dom.dom_tbl_order')->select(DB::raw('count(*) as order_cancel'))
                                ->where('status', Constant::ORDER_CANCEL)
                                ->first();


        //total driver aktif
        $total_driver_aktif  =  DB::table('dma.dma_tbl_driver')->select(DB::raw('count(*) as total_driver_aktif'))
                                ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', 'dma.dma_tbl_driver.user_id')
                                ->where('uma.uma_tbl_user.status', Constant::STATUS_ACTIVE)
                                ->first();


        //total driver
        $total_driver        = DB::table('dma.dma_tbl_driver')->select(DB::raw('count(*) as total_driver'))
                                ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', 'dma.dma_tbl_driver.user_id')
                                // ->where('uma.uma_tbl_user.status', Constant::STATUS_ACTIVE)
                                ->first();


        $report                         = new stdClass();
        $report->new_order              = $new_order->new_order; 
        $report->in_progress            = $in_progress->in_progress; 
        $report->completed              = $completed->completed;
        $report->order_cancel           = $order_cancel->order_cancel;
        $report->total_driver           = $total_driver->total_driver;
        $report->total_driver_aktif           = $total_driver_aktif->total_driver_aktif;

        $data = json_decode(json_encode($report));
        
        return view('dashboard')
            ->with('datas',$data);
    }


    public function getData(Request $request)
    {
        $columns = array( 
            0 =>'uma.uma_tbl_user.name', 
            1 =>'order_time',
            2=> 'gco.gco_tbl_fuel_type.name',
            3=> 'liter',
            4=> 'dom.dom_tbl_order.total_price',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $filter         = $_POST['filter'];


        $datanya          = DomTblOrder::orderBy($namaOrder,$ordering)
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_order.user_id')
                            ->with('user','product')
                            ->offset($start)
                            ->limit($limit);
        $datanya          = $datanya->get()->toJson();

        $total            = DomTblOrder::orderBy($namaOrder,$ordering)
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_order.user_id')
                            ->with('user','product');

        $total3           = $total->paginate(10)->toJson();


        $total2         = json_decode($total3);
        $dataOutput     = json_decode($datanya);

        $totalData      = $total2->total;
        $totalFiltered  = $totalData;
        $data           = array();
        if($totalData > 0)
        {
            foreach ($dataOutput as $key => $value)
            {

                $nestedData['Username']           = $value->user->name;
                $nestedData['Order Date']         = date('d-m-Y', strtotime($value->order_time));
                $nestedData['Product']            = $value->product->name;
                $nestedData['Liter']              = $value->liter;
                $nestedData['Amount']             = $value->total_price;
                $data[] = $nestedData;
            }
        }
    
        $json_data = array(
            "draw"            => intval($request->input('draw')),  
            "recordsTotal"    => intval($totalData),  
            "recordsFiltered" => intval($totalFiltered), 
            "data"            => $data   
            );
    
        return $json_data;

    }
    
}
