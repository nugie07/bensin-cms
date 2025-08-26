<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Exports\OrderManager;
use App\Models\Dom\DomTblOrder;
use App\Models\Dma\DmaTblDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB;

class OrderManagerController extends Controller
{
    public function index(){

        $drivers = json_decode(
                    DmaTblDriver::where([
                            [ 'is_delete', false ],
                        ])
                        ->where('available',true)
                        ->with('user')
                        ->get()->toJson(), 
                        false
                    );

        return view('order-manager.main')
            ->with('drivers', $drivers);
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
        $tanggal        = $_POST['tanggal'];
        $button         = $_POST['button'];
        $status         = $_POST['status'];

        if(!empty($tanggal)){
            $tanggal    = date('Y-m-d', strtotime($tanggal));
        }

        $datanya        = DomTblOrder::with(['user','product','driver'])
                            ->select('dom.dom_tbl_order.*')
                            ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_order.user_id') 
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->orderBy($namaOrder,$ordering)  
                            ->whereIn('dom.dom_tbl_order.status',[
                                Constant::ORDER_SAMPAI_TUJUAN,
                                Constant::ORDER_DONE,
                                Constant::ORDER_CANCEL
                            ])
                            ->where('dom.dom_tbl_order.is_delete',false)
                            ->offset($start)
                            ->limit($limit);

        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $datanya        = $datanya->where(function($query) use ($search) {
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
                if(!empty($status)){
                    $datanya = $datanya->where("dom.dom_tbl_order.status","=",$status);
                }
                if(!empty($tanggal)){
                    $datanya = $datanya->whereDate('order_time', '=', $tanggal);
                }
            }
        }
        $datanya        = $datanya->get()->toJson();
        $total          = DomTblOrder::with(['user','product','driver'])
                        ->select('dom.dom_tbl_order.*')
                        ->join('uma.uma_tbl_user', 'uma.uma_tbl_user.user_id', '=', 'dom.dom_tbl_order.user_id') 
                        ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                        
                        ->whereIn('dom.dom_tbl_order.status',[
                            Constant::ORDER_SAMPAI_TUJUAN,
                            Constant::ORDER_DONE,
                            Constant::ORDER_CANCEL
                        ])
                        ->where('dom.dom_tbl_order.is_delete',false);
                            
        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $total        = $total->where(function($query) use ($search) {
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
                if(!empty($status)){
                    $total = $total->where("dom.dom_tbl_order.status","=",$status);
                }
                if(!empty($tanggal)){
                    $total = $total->whereDate('order_time', '=', $tanggal);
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
                $status_tulisan = "";
                if($value->status ==  Constant::ORDER_SAMPAI_TUJUAN){                    
                    $status_tulisan = '<input type="button" data-id="'.$value->id.'" data-driver="'.$value->driver->user->name.'" class="btn btn-info btn-sm btn-driver-assign" id="btn-driver-assign" value="Driver Assigned">';
                }else if($value->status ==  Constant::ORDER_DONE){                    
                    $status_tulisan = '<input type="button" data-id="'.$value->id.'" class="btn btn-success btn-sm btn-driver-completed" id="btn-completed" value="Completed">';
                }else if($value->status ==  Constant::ORDER_CANCEL){
                    $status_tulisan = '<button type="button" data-id="'.$value->id.'" class="btn btn-sm btn-danger btn-cancel" id="btn-cancel" value="Cancel">
                                    Cancel 
                                </button>';
                }

                $nestedData['Order Id']             = $value->id;
                $nestedData['Customer Name']        = (!empty($value->user)) ? $value->user->name : "-" ; 
                $nestedData['Customer Phone No']    = (!empty($value->user)) ? $value->user->phone_number : "-" ; 
                $nestedData['Tanggal Order']        = date('d-m-Y h:i:s',strtotime($value->order_time)) ;
                $nestedData['Lokasi']               = $value->address;
                $nestedData['Detail Order']         = (!empty($value->product)) ? $value->product->name.' - '.$value->liter." Liter" : $value->liter." Liter";
                $nestedData['Nominal']              = number_format($value->total_price,0);
                $nestedData['Status']               = $status_tulisan;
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

        $file_name       = "Order Manager.xlsx";
        return Excel::download(new OrderManager(['search'=>$search,
        'status'=>$status,'tanggal'=>$tanggal,'button'=>$button]), $file_name);
    }


    public function updateData(Request $request)
    {
        DB::beginTransaction();
        try {
            $data       = DomTblOrder::where([
                                [ 'is_delete', false ],
                                [ 'id','=',$request->id ],
                            ])->first();

            $data->update([
                'driver_id'   => $request->driver,
                'status'      => Constant::ORDER_MANAGER_DRIVER_ASSIGNED,
            ]);

            DB::commit();
            return redirect('/order-manager')
                ->with('success', 'Sukses mengupdate status order manager')
                ->withInput();
       
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR UPDATE ORDER MANAGER' . $request->id);
            return back()
                ->with('error', 'Error ketika update order manager');
        }
    }


    public function updateAssign(Request $request)
    {
        DB::beginTransaction();
        try {
            $data       = DomTblOrder::where([
                                [ 'is_delete', false ],
                                [ 'id','=',$request->id ],
                            ])->first();

            $data->update([
                'status'      => Constant::ORDER_MANAGER_COMPLETED,
            ]);

            DB::commit();
            return redirect('/order-manager')
                ->with('success', 'Sukses mengupdate status order manager');
       
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR ASSIGN DRIVER ORDER ID :' . $$request->id);
            return back()
                ->with('error', 'Error ketika assign driver');
        }
    }
    

}
