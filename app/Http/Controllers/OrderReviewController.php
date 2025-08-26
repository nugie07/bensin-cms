<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Exports\OrderReview;
use App\Models\Dom\DomTblReview;
use App\Models\Dma\DmaTblDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB;

class OrderReviewController extends Controller
{
    public function index(){
        return view('order-review.main');
    }

    public function getData(Request $request)
    {
        $columns = array( 
            0 => 'review_id', 
            1 => 'uma.uma_tbl_user.name',
            2 => 'uma.uma_tbl_user.phone_number',
            3 => 'dom.dom_tbl_order.order_time',
            4 => 'dom.dom_tbl_order.latitude',
            5 => 'gco.gco_tbl_fuel_type.name', 
            6 => 'dom.dom_tbl_order.total_price',
            7 => 'star',
            8 => 'note',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');

        $datanya        = DomTblReview::with(['user','product','order'])
                            ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_review.user_id') 
                            ->join('dom.dom_tbl_order', 'dom.dom_tbl_order.id', '=', 'dom.dom_tbl_review.order_id') 
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->where('dom.dom_tbl_review.is_delete',false)
                            ->offset($start)
                            ->limit($limit)
                            ->orderBy($namaOrder,$ordering);

        $datanya        = $datanya->get()->toJson();

        $total          = DomTblReview::with(['user','product'])
                            ->where('is_delete',false);
        $total3         = $total->paginate(10)->toJson();


        $total2         = json_decode($total3);
        $dataOutput     = json_decode($datanya);
        $totalData      = $total2->total;
        $totalFiltered  = $totalData;
        $data           = array();
        if($totalData > 0)
        {
            foreach ($dataOutput as $key => $value)
            {
                $bintang = "";
                for($i=1;$i<=$value->star;$i++){
                    $bintang = $bintang."<i class='fa fa-star' aria-hidden='true' style='color:red;'></i>";
                }

                $nestedData['Order Id']             = $value->review_id;
                $nestedData['Customer Name']        = (!empty($value->user)) ? $value->user->name : "-" ; 
                $nestedData['Customer Phone No']    = (!empty($value->user)) ? $value->user->phone_number : "-" ; 
                $nestedData['Tanggal Order']        = date('d-m-Y h:i:s',strtotime($value->order->order_time)) ;
                $nestedData['Lokasi']               = $value->order->latitude;
                $nestedData['Detail Order']         = (!empty($value->order->product)) ? $value->order->product->name.' - '.$value->order->liter." Liter" : $value->order->product->liter." Liter";
                $nestedData['Nominal']              = number_format($value->order->total_price,0);
                $nestedData['Review']               = $bintang;
                $nestedData['Customer Note']        = $value->note;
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

    
    public function excel(Request $request)
    {

        $search  = $request->search;
        $status  = $request->status;
        $tanggal = $request->tanggal;
        $button  = $request->button;

        $file_name       = "Order Review.xlsx";
        return Excel::download(new OrderReview(), $file_name);
    }


}
