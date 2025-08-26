<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Exports\Reporting;
use App\Models\Dom\DomTblOrder;
use App\Models\Dma\DmaTblDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB;

class ReportingController extends Controller
{
    public function index(){

        $drivers = DmaTblDriver::where([
                        [ 'dma_tbl_driver.is_delete', false ],
                    ])
                    ->where('available',true)
                    ->with('user')
                    ->join('uma.uma_tbl_user', 'dma.dma_tbl_driver.user_id', '=', 'uma.uma_tbl_user.user_id')
                    ->get();
        $data['drivers'] = json_decode($drivers->toJson(), false);
        $data['status'] = [
            Constant::ORDER_DRAFT                => "Draft",
            Constant::ORDER_WAITING              => "Waiting for Payment",
            Constant::ORDER_PAYMENT_SUCCESS      => "Payment Success",
            Constant::ORDER_PAYMENT_FAILED       => "Payment Failed",
            Constant::ORDER_CONFIRM              => "Confirmed by Driver",
            Constant::ORDER_CANCEL               => "Canceled",
            Constant::ORDER_ONPROGRESS           => "On Progress",
            Constant::ORDER_SAMPAI_TUJUAN        => "Arrived",
            Constant::ORDER_DONE                 => "Done",
            Constant::ORDER_CANCEL_DRAFT         => "Canceled from Draft",
            Constant::ORDER_CANCELED_BY_CUSTOMER => "Canceled By Cust",
        ];
                    
        return view('reporting.main')
            ->with($data);
    }

    public function getData(Request $request)
    {
        $columns = array( 
            0 => 'dom.dom_tbl_order.id', 
            1 => 'uma.uma_tbl_user.name',
            2 => 'uma.uma_tbl_user.phone_number',
            3 => 'order_time',
            4 => 'latitude',
            5 => 'gco.gco_tbl_fuel_type.name', 
            6 => 'dom.dom_tbl_order.total_price',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $driver         = $_POST['driver'];
        $tanggal        = $_POST['tanggal'];
        $status         = $_POST['status'];
        $tanggal_end    = $_POST['tanggal_end'];
        $button         = $_POST['button'];

        if(!empty($tanggal)){
            $tanggal    = date('Y-m-d', strtotime($tanggal));
        }

        if(!empty($tanggal_end)){
            $tanggal_end    = date('Y-m-d', strtotime($tanggal_end));
        }

        $datanya        = DomTblOrder::with(['user','product','driver'])
                            ->select('dom.dom_tbl_order.*')
                            ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_order.user_id') 
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->orderBy($namaOrder,$ordering)  
                            ->where('dom.dom_tbl_order.is_delete',false)
                            // ->where('dom.dom_tbl_order.status',Constant::ORDER_DONE)
                            ->offset($start)
                            ->limit($limit);

        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $datanya      = $datanya->where(function($query) use ($search) {
                            $query->where('address','like','%' . $search . '%')
                                ->orWhere('dom.dom_tbl_order.total_price','like','%' . $search . '%');
                            $query->orwhereHas('user', function($q) use($search) {
                                $q->where("name","like","%".$search."%" )
                                    ->orwhere("phone_number","like","%".$search."%");
                                });
                            $query->orwhereHas('product', function($q) use($search) {
                                $q->where("name","like","%".$search."%" );
                            });
                    });
                }

            }else if($button == "filter"){
                if(!empty($driver)){
                    $datanya = $datanya->where("dom.dom_tbl_order.driver_id","=",$driver);
                }
                if($status >= 0){
                    $datanya = $datanya->where("dom.dom_tbl_order.status","=",$status);
                }

                if(!empty($tanggal) && !empty($tanggal_end)){
                    $datanya = $datanya->whereDate('order_time', '>=', $tanggal)
                                        ->whereDate('order_time', '<=', $tanggal_end);
                }
            }
        }

        $datanya        = $datanya->get()->toJson();

        $total          = DomTblOrder::with(['user','product','driver'])
                            // ->where('dom.dom_tbl_order.status',Constant::ORDER_DONE)
                            ->where('is_delete',false);
                            
        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $total      = $total->where(function($query) use ($search) {
                                        $query->where('address','like','%' . $search . '%')
                                            ->orWhere('dom.dom_tbl_order.total_price','like','%' . $search . '%');
                                        $query->orwhereHas('user', function($q) use($search) {
                                            $q->where("name","like","%".$search."%" )
                                                ->orwhere("phone_number","like","%".$search."%");
                                            });
                                        $query->orwhereHas('product', function($q) use($search) {
                                            $q->where("name","like","%".$search."%" );
                                        });
                                });
                }

            }else if($button == "filter"){
                if(!empty($driver)){
                    $total = $total->where("dom.dom_tbl_order.driver_id","=",$driver);
                }
                if($status >= 0){
                    $total = $total->where("dom.dom_tbl_order.status","=",$status);
                }

                if(!empty($tanggal) && !empty($tanggal_end)){
                    $total = $total->whereDate('order_time', '>=', $tanggal)
                                   ->whereDate('order_time', '<=', $tanggal_end);
                }
            }
        }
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
                $status = "";

                $arrStatus = [
                    Constant::ORDER_DRAFT                => "Draft",
                    Constant::ORDER_WAITING              => "Waiting for Payment",
                    Constant::ORDER_PAYMENT_SUCCESS      => "Payment Success",
                    Constant::ORDER_PAYMENT_FAILED       => "Payment Failed",
                    Constant::ORDER_CONFIRM              => "Confirmed by Driver",
                    Constant::ORDER_CANCEL               => "Canceled",
                    Constant::ORDER_ONPROGRESS           => "On Progress",
                    Constant::ORDER_SAMPAI_TUJUAN        => "Arrived",
                    Constant::ORDER_DONE                 => "Done",
                    Constant::ORDER_CANCEL_DRAFT         => "Canceled from Draft",
                    Constant::ORDER_CANCELED_BY_CUSTOMER => "Canceled By Cust",
                ];

                // if($value->status ==  Constant::ORDER_MANAGER_NEW_ORDER){
                //     $status = '<input type="button" data-id="'.$value->id.'" class="btn btn-primary btn-sm " id="" value="New Order">';
                // }else if($value->status ==  Constant::ORDER_MANAGER_DRIVER_ASSIGNED){                    
                //     $status = '<input type="button" data-id="'.$value->id.'" data-driver="'.$value->driver->user->name.'" class="btn btn-info btn-sm btn-driver-assign" id="btn-driver-assign" value="Driver Assigned">';
                // }else if($value->status ==  Constant::ORDER_DONE){                    
                //     $status = '<input type="button" data-id="'.$value->id.'" class="btn btn-success btn-sm btn-driver-completed" id="btn-completed" value="Completed">';
                // }else if($value->status ==  Constant::ORDER_MANAGER_CANCELED || $value->status ==  Constant::ORDER_CANCELED_BY_CUSTOMER || $value->status == Constant::ORDER_CANCEL){
                //     $status = '<button type="button" data-id="'.$value->id.'" class="btn btn-sm btn-danger btn-cancel" id="btn-cancel" value="Cancel">
                //                     Cancel 
                //                 </button>';
                // } else if ($value->status == Contant::ORDER_PAYMENT_SUCCESS) {
                //     $status = '<input type="button" data-id="'.$value->id.'" class="btn btn-success btn-sm " id="" value="Order Paid">';
                // }

                $nestedData['Order Id']             = $value->id;
                $nestedData['Customer Name']        = (!empty($value->user)) ? $value->user->name : "-" ; 
                $nestedData['Customer Phone No']    = (!empty($value->user)) ? $value->user->phone_number : "-" ; 
                $nestedData['Driver Name']          = (!empty($value->driver)) ? $value->driver->user->name : "-" ;
                $nestedData['Tanggal Order']        = date('d-m-Y h:i:s',strtotime($value->order_time)) ;
                $nestedData['Lokasi']               = $value->address;
                $nestedData['Detail Order']         = (!empty($value->product)) ? $value->product->name.' - '.$value->liter." Liter" : $value->liter." Liter";
                $nestedData['Nominal']              = number_format($value->total_price,0);
                $nestedData['Status']               = $arrStatus[$value->status];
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
        $driver  = $request->driver;
        $tanggal = $request->tanggal;
        $tanggal_end = $request->tanggal_end;
        $button  = $request->button;
        $status  = $request->status;

        $file_name       = "Reporting.xlsx";
        return Excel::download(new Reporting(['search'=>$search,
        'driver'=>$driver,'status'=>$status,'tanggal'=>$tanggal,'tanggal_end'=>$tanggal_end,'button'=>$button]), $file_name);
    }
    

}
