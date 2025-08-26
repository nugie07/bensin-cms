<?php

namespace App\Http\Controllers;

use App\Models\Uma\UmaTblUser;
use App\Models\Dom\DomTblOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use App\Constants\Constant;
use DB;

class CustomerDatabaseController extends Controller
{
    public function index(){
        return view('customer-database.main');
    }


    public function getData(Request $request)
    {
        $columns = array( 
            0 =>'name', 
            1 =>'phone_number',
            2=> 'email',
            3=> 'last_login',
            4=> 'last_login',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $filter         = $_POST['filter'];


        $datanya            = UmaTblUser::where('role_id',Constant::CUSTOMER)
                            ->withTrashed()
                            ->orderBy($namaOrder,$ordering)                 
                            ->offset($start)
                            ->limit($limit);

        if(!empty($search)){
            if($filter == 'nama'){
                $datanya = $datanya->where("name","like","%".$search."%");
            }elseif($filter == 'phone'){
                $datanya = $datanya->where("phone_number","like","%".$search."%");
            }elseif($filter == 'email'){
                $datanya = $datanya->where("email","like","%".$search."%");;
            }
        }

        $datanya          = $datanya->get()->toJson();

        $total            = UmaTblUser::where('role_id',Constant::CUSTOMER)
                            ->withTrashed();

        if(!empty($search)){
            if($filter == 'nama'){
                $total = $total->where("name","like","%".$search."%");
            }elseif($filter == 'phone'){
                $total = $total->where("phone_number","like","%".$search."%");
            }elseif($filter == 'email'){
                $total = $total->where("email","like","%".$search."%");;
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
                
                $ambil_last_order = DomTblOrder::orderBy('create_time','desc')
                                    ->where('user_id',$value->user_id)
                                    ->first();
                $warna_button     = '';
                if($value->status ==  Constant::STATUS_SUSPENDED){
                    $button_name        = 'Active';
                    $warna_button       = 'btn-success';
                }else{
                    $button_name        = 'Suspend';
                    $warna_button       = 'btn-danger';
                }

                $nestedData['Nama User']            = $value->name;
                $nestedData['Phone']                = $value->phone_number;
                $nestedData['Email']                = $value->email;
                $nestedData['Last Order']           = (!empty($ambil_last_order->create_time)) ? date('d-m-Y',strtotime($ambil_last_order->create_time)) : "-" ;
                $nestedData['Last Login']           = (!empty($value->last_login)) ? date('d-m-Y',strtotime($value->last_login)) : "-" ;
                $nestedData['Action']               = '<a href="/customer-database/detail-order-customer-database/'.$value->user_id.'">
                                                            <button type="button" class="btn btn-sm btn-info link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                                List Order
                                                            </button>
                                                        </a>
                                                        <a 
                                                            href="javascript:void(0)"
                                                            data-href="/customer-database/delete-customer-database/'.$value->user_id.'"
                                                            data-good="" 
                                                            data-toggle="modal" 
                                                            data-target="#delete-user">
                                                            <button class="btn btn-sm '.$warna_button.' link-button">
                                                            '.$button_name.'
                                                            </button>
                                                        </a>';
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

    public function formAddPromo(){
        return view('customer-database.add-customer-database');
    }

    public function savePromo(Request $request){
        try {

            DB::beginTransaction();
            $save = Promo::create([
                'promo_name'            => $request->promo_name,
                'company_vendor'        => $request->company_vendor,
                'code'                  => $request->code,
                'qty'                   => $request->qty,
                'percentage'            => $request->percentage,
                'expired'               => date('Y-m-d',strtotime($request->expired)),
                'description'           => $request->description,
                'status'                => $request->status,
                'minimum_pembelian'     => $request->minimum_pembelian,
            ]);


            DB::commit();
            Session::flash('success', "Insert Sukses!");
            return redirect('customer-database');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Insert Gagal!");
            return redirect('customer-database/add-customer-database')->withInput();
        }
    }

    public function formEditPromo($id){
        $dataOutput = Promo::where('id', $id)
                    ->first();

        return view('customer-database.edit-customer-database')
                ->with('value', $dataOutput);
    }

    public function editPromo(Request $request){
        try {

            DB::beginTransaction();
            $response                   = Promo::find($request->id);
            $response->update([
                'promo_name'            => $request->promo_name,
                'company_vendor'        => $request->company_vendor,
                'code'                  => $request->code,
                'qty'                   => $request->qty,
                'percentage'            => $request->percentage,
                'expired'               => date('Y-m-d',strtotime($request->expired)),
                'description'           => $request->description,
                'status'                => $request->status,
                'minimum_pembelian'     => $request->minimum_pembelian,
            ]);


            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('customer-database');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Update Gagal!");
            return redirect('customer-database/add-customer-database')->withInput();
        }
    }


    public function deletePromo($id){
        try {

            DB::beginTransaction();
            $response                   = Promo::find($id);
            
            if($response->status == '1'){
                $status = '1';
            }else{
                $status = '0';
            }

            $response->update([
                'status'     => $status,
            ]);

            $response->delete();

            DB::commit();
            Session::flash('success', 'Delete Sukses');
            return redirect('customer-database');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Delete Gagal');
            return redirect('customer-database');
        }

    }

    public function getDetailData($id){
        $datanya            = UmaTblUser::where('role_id',Constant::CUSTOMER)
                            ->where('user_id',$id)
                            ->withTrashed()
                            ->first();
        return view('customer-database.detail-list-order')
                ->with('detail', $datanya);
    }

    public function getDataOrderCustomer(Request $request)
    {
        $columns = array( 
            0 => 'gco.gco_tbl_fuel_type.name', 
            1 => 'order_time',
            2 => 'liter',
            3 => 'dom.dom_tbl_order.total_price',
            4 => 'status',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $filter         = $_POST['filter'];
        $user_id        = $_POST['user_id'];


        $datanya            = DomTblOrder::where('user_id',$user_id)
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->with('product')
                            ->orderBy($namaOrder,$ordering)                 
                            ->offset($start)
                            ->limit($limit);

        if(!empty($search)){
            if($filter == 'nama'){
                $datanya = $datanya->where("name","like","%".$search."%");
            }elseif($filter == 'phone'){
                $datanya = $datanya->where("phone_number","like","%".$search."%");
            }elseif($filter == 'email'){
                $datanya = $datanya->where("email","like","%".$search."%");;
            }
        }

        $datanya          = $datanya->get()->toJson();

        $total            = DomTblOrder::where('user_id',$user_id)
                            ->join('gco.gco_tbl_fuel_type', 'dom.dom_tbl_order.product_id', '=', 'gco.gco_tbl_fuel_type.id')
                            ->with('product');

        if(!empty($search)){
            if($filter == 'nama'){
                $total = $total->where("name","like","%".$search."%");
            }elseif($filter == 'phone'){
                $total = $total->where("phone_number","like","%".$search."%");
            }elseif($filter == 'email'){
                $total = $total->where("email","like","%".$search."%");;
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
                if($value->status ==  Constant::ORDER_DRAFT){
                    $status = 'DRAFT';
                }else if($value->status ==  Constant::ORDER_WAITING){
                    $status = 'WAITING';
                }else if($value->status ==  Constant::ORDER_PAYMENT_SUCCESS){
                    $status = 'PAYMENT SUCCESS';
                }else if($value->status ==  Constant::ORDER_PAYMENT_FAILED){
                    $status = 'PAYMENT FAILED';
                }else if($value->status ==  Constant::ORDER_CONFIRM){
                    $status = 'CONFIRM';
                }else if($value->status ==  Constant::ORDER_CANCEL){
                    $status = 'CANCEL';
                }else if($value->status ==  Constant::ORDER_ONPROGRESS){
                    $status = 'ONPROGRESS';
                }else if($value->status ==  Constant::ORDER_SAMPAI_TUJUAN){
                    $status = 'SAMPAI TUJUAN';
                }else if($value->status ==  Constant::ORDER_DONE){
                    $status = 'DONE';
                }else if($value->status ==  Constant::ORDER_CANCEL_DRAFT){
                    $status = 'CANCEL DRAFT';
                }else{
                    $status = '';
                }

                $nestedData['Product']            = $value->product->name;
                $nestedData['Waktu Order']        = (!empty($value->order_time)) ? date('d-m-Y',strtotime($value->order_time)) : "-" ;
                $nestedData['Liter']              = $value->liter;
                $nestedData['Total Harga']        = $value->total_price;
                $nestedData['Status']             = $status;
                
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

    public function deleteCustomerDatabase($id){

        try {

            DB::beginTransaction();
            $response       = UmaTblUser::where('user_id',$id)
                            ->where('role_id',Constant::CUSTOMER)
                            ->withTrashed()
                            ->first();

            if($response->status ==  Constant::STATUS_ACTIVE){
                $status = Constant::STATUS_SUSPENDED;
            }else{
                $status = Constant::STATUS_ACTIVE;
            }

            $response->update([
                'status'     => $status,
            ]); 

            DB::commit();
            Session::flash('success', 'Update Status Sukses');
            return redirect('customer-database');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Update Status Gagal');
            return redirect('customer-database');
        }

    }
}
