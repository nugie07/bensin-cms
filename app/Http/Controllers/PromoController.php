<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Uma\UmaTblUser;
use App\Models\Nma\TableNotification;
use App\Services\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Constants\Constant;
use DB;
use Validator;
use DataTables;

class PromoController extends Controller
{
    public function index(){
        return view('promo.main');
    }


    public function getData(Request $request)
    {
        $columns = array( 
            0 =>'promo_name', 
            3 =>'minimum_pembelian',
            4 => 'expired_time',
            5 => 'status',
        );
        $search         = $request->search;
        $filter         = $request->filter;

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
                
        $response       = Promo::select('*')
                            ->orderBy($namaOrder,$ordering);

        if(!empty($search)){
            if($filter == 'PromoName'){
                $response = $response->where("promo_name","like","%".$search."%");
            }elseif($filter == 'Minimum'){
                $response = $response->where("minimum_pembelian","like","%".$search."%");
            }elseif($filter == 'Status'){
                if($search == 'Active'){
                    $status = 1;
                }else{
                    $status = 0;
                }
                $response = $response->where("status","=",$status);
            }
        }

        $response   = $response->latest()
                        ->get();

        return DataTables::of($response)
            ->editColumn('expired_time', function ($response) {
                return date('d-m-Y', strtotime($response->expired_time));
            })
            ->editColumn('created_at', function ($response) {
                return date('d-m-Y H:i:s', strtotime($response->created_at));
            })
            ->editColumn('updated_at', function ($response) {
                return date('d-m-Y H:i:s', strtotime($response->updated_at));
            })
            ->addColumn('button_img_thumb', function ($row) {
                $button_img_thumb           = '';
                if($row->img_thumb != ''){
                    // tambahan untuk edit
                    $button_img_thumb           = $button_img_thumb.'<button type="button" class="btn btn-primary btn-sm link-button" id="view_image_path" data-url="'.$row->img_thumb.'" data-toggle="tooltip" data-placement="top">View</button>'; 
                }
                return $button_img_thumb;
            })
            ->addColumn('button_img_header', function ($row) {
                $button_img_header           = '';
                if($row->img_header != ''){
                    // tambahan untuk edit
                    $button_img_header           = $button_img_header.'<button type="button" class="btn btn-primary btn-sm link-button" id="view_image_path" data-url="'.$row->img_header.'" data-toggle="tooltip" data-placement="top">View</button>'; 
                }
                return $button_img_header;
            })
            ->addColumn('keterangan_status', function ($row) {
                if($row->status == '1') {
                    return "Active" ;
                }else{
                    return 'Deactivate';
                }
            })
            ->addColumn('action', function ($row) {
                $warna_button       = '';
                if($row->status == '1'){
                    $button_name = 'Deactivate';
                    $warna_button       = 'btn-danger';
                }else{
                    $button_name = 'Active';
                    $warna_button       = 'btn-success';
                }

                $action_text = '';

                // tambahan untuk edit
                $action_text            = $action_text.'<a href="/promo/edit-promo/'.$row->id.'">
                                                <button type="button" class="btn btn-sm btn-info link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                    View Usage 
                                                </button>
                                            </a>'; 

                // tambahan untuk update status
                $action_text            = $action_text.'<a 
                                            href="javascript:void(0)"
                                            data-href="/promo/update-status-promo/'.$row->id.'"
                                            data-good="" 
                                            data-toggle="modal" 
                                            data-target="#delete-user">
                                            <button class="btn btn-sm '.$warna_button.' link-button">
                                            '.$button_name.'
                                            </button>
                                        </a>'; 

                return $action_text;
            })
            ->rawColumns(['action','button_img_header','button_img_thumb'])
            ->make(true);

    }

    public function formAddPromo(){
        return view('promo.add-promo');
    }

    public function savePromo(Request $request){

        $validator = Validator::make($request->all(), 
                [ 
                    'img_thumbnails'            => 'required|image|mimes:jpg,jpeg,png|max:'.Constant::MAX_IMAGE_SIZE,
                    'img_header'                => 'required|image|mimes:jpg,jpeg,png|max:'.Constant::MAX_IMAGE_SIZE,
                ]);   

        if ($validator->fails()) {    
            Session::flash('error', $validator->errors());
            return redirect('promo/add-promo')->withInput();                 
        }  

        try {

            DB::beginTransaction();
            $response = Promo::create([
                'promo_name'            => $request->promo_name,
                'max_potongan'          => $request->max_potongan,
                'percentage'            => $request->percentage,
                'expired_time'          => date('Y-m-d',strtotime($request->expired)),
                'description'           => $request->description,
                'status'                => false,
                'minimum_pembelian'     => $request->minimum_pembelian,
            ]);

            $filename       = "";
            if($request->hasfile('img_thumbnails'))
            {
                $filename                   = Storage::putFile("/public/product", $request->file('img_thumbnails'));
                $response->update([
                    'img_thumb' => $filename
                ]);
            }

            $filename       = "";
            if($request->hasfile('img_header'))
            {
                $filename                   = Storage::putFile("/public/product", $request->file('img_header'));
                $response->update([
                    'img_header' => $filename
                ]);
            }

            DB::commit();
            Session::flash('success', "Insert Sukses!");
            return redirect('promo');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR INSERT DATA PROMO:' . $th);
            Session::flash('error', "Insert Gagal!");
            return redirect('promo/add-promo')->withInput();
        }
    }

    public function formEditPromo($id){
        $dataOutput = Promo::where('id', $id)
                    ->first();

        return view('promo.edit-promo')
                ->with('value', $dataOutput);
    }

    public function editPromo(Request $request){
        $this->validate($request, [
            'img_thumbnails'    => 'nullable|image|mimes:jpg,jpeg,png|max:'.Constant::MAX_IMAGE_SIZE,
            'img_header'        => 'nullable|image|mimes:jpg,jpeg,png|max:'.Constant::MAX_IMAGE_SIZE,
        ]);

        try {

            DB::beginTransaction();
            $response                   = Promo::find($request->id);
           
            $response->update([
                'promo_name'            => $request->promo_name,
                'max_potongan'          => $request->max_potongan,
                'percentage'            => $request->percentage,
                'expired_time'          => date('Y-m-d',strtotime($request->expired)),
                'description'           => $request->description,
                'status'                => false,
                'minimum_pembelian'     => $request->minimum_pembelian,
            ]);

            $filename       = "";
            if($request->hasfile('img_thumbnails'))
            {
                $filename                   = Storage::putFile("/public/product", $request->file('img_thumbnails'));
                $response->update([
                    'img_thumb' => $filename
                ]);
            }

            $filename       = "";
            if($request->hasfile('img_header'))
            {
                $filename                   = Storage::putFile("/public/product", $request->file('img_header'));
                $response->update([
                    'img_header' => $filename
                ]);
            }

            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('promo');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR UPDATE DATA PROMO:' . $th);
            Session::flash('error', "Update Gagal!");
            return redirect('promo/add-promo')->withInput();
        }
    }


    public function updatePromo($id){

        try {

            DB::beginTransaction();
            $response                   = Promo::find($id);
            
            if($response->status == '1'){
                $status = '0';
            }else{
                $status = '1';
            }

            $response->update([
                'status'     => $status,
            ]);

            //kalau actived promo baru send message
            if($status == '1'){
                // send promo ke customer
                $dataCustomer       = UmaTblUser::where('role_id',Constant::CUSTOMER)
                                        ->where('status',Constant::STATUS_ACTIVE)                        
                                        ->get();
                $listToken          = json_decode($dataCustomer->toJson(), false);
                $fcmRegIds          = array();

                $data_promo_detail = Promo::where('id',$id)->first();

                foreach ($listToken as $key => $list) {
                    //masukin list array
                    if($list->fcm_token != ''){

                        array_push($fcmRegIds, $list->fcm_token);

                        TableNotification::create([
                            'judul'             => 'Notifikasi Promo',
                            'deskripsi'         => $data_promo_detail->promo_name.'-'.$data_promo_detail->description,
                            'user_id'           => $list->user_id,
                            'create_time'       => now()
                        ]);

                    }
                }

                if($fcmRegIds){
                    // send notif ke mobile
                    $getMessage      = Notification::messageNotification($fcmRegIds, $data_promo_detail);
                    $returnsendorder = Notification::sendNotification($getMessage);
                    //end send notif

                    Log::info($returnsendorder);

                    if($returnsendorder == false){
                        Log::critical("failed send Notification  : {$data_promo_detail->promo_name} ");
                    }

                }else{
                    Log::critical("failed send Notification  : {$data_promo_detail->promo_name} ");
                }
            }

            DB::commit();
            Session::flash('success', 'Update Status Sukses');
            return redirect('promo');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR DELETE DATA PROMO:' . $th);
            Session::flash('error', 'Update Status Gagal');
            return redirect('promo');
        }

    }


}
