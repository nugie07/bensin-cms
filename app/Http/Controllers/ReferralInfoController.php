<?php

namespace App\Http\Controllers;

use App\Models\Uma\UmaTblUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use App\Constants\Constant;
use DB;

class ReferralInfoController extends Controller
{
    public function index(){
        return view('referral-info.main');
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
                
                if($value->is_delete ==  Constant::DELETE_IS_DELETE){
                    $button_name = 'Suspend';
                }else{
                    $button_name = 'Active';
                }

                $nestedData['Nama User']            = $value->name;
                $nestedData['Phone']                = $value->phone_number;
                $nestedData['Email']                = $value->email;
                $nestedData['Last Order']           = (!empty($value->last_login)) ? date('d-m-Y',strtotime($value->last_login)) : "-" ;
                $nestedData['Last Login']           = (!empty($value->last_login)) ? date('d-m-Y',strtotime($value->last_login)) : "-" ;
                $nestedData['Action']               = '<a href="/referral-info/detail-order-referral-info/'.$value->user_id.'">
                                                            <button type="button" class="btn btn-sm btn-primary link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                                List Order
                                                            </button>
                                                        </a>
                                                        <a 
                                                            href="javascript:void(0)"
                                                            data-href="/referral-info/delete-referral-info/'.$value->user_id.'"
                                                            data-good="" 
                                                            data-toggle="modal" 
                                                            data-target="#delete-user">
                                                            <button class="btn btn-sm btn-primary link-button">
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


}
