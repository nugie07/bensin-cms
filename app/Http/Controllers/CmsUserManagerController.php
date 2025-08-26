<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Models\Uma\UmaTblUser;
use App\Models\Gco\GcoTblCountry;
use App\Models\Gco\GcoTblFuelType;
use App\Models\Gco\GcoTblSellerFuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DB;

class CmsUserManagerController extends Controller
{
    public function index(){
        return view('cms-user-manager.main');
    }

    public function getData(Request $request)
    {
        $columns = array( 
            0 => 'uma.uma_tbl_user.name', 
            1 => 'uma.uma_tbl_user.email',
            2 => 'gco.gco_tbl_country.name',
            3 => 'uma.uma_tbl_user.phone_number'
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $filter         = $_POST['filter'];


        $datanya        = UmaTblUser::select("uma.uma_tbl_user.*")
                            ->with('country')
                            ->where('uma.uma_tbl_user.role_id',Constant::SYSTEM_ADMIN)
                            ->join('gco.gco_tbl_country', 'gco.gco_tbl_country.country_id', '=', 'uma.uma_tbl_user.country_id')
                            ->orderBy($namaOrder,$ordering)                 
                            ->offset($start)
                            ->limit($limit);

        if(!empty($search)){
            $datanya        = $datanya->where(function($query) use ($search) {
                                $query->where('uma.uma_tbl_user.name','like','%' . $search . '%')
                                    ->orWhere('uma.uma_tbl_user.email','like','%' . $search . '%')
                                    ->orWhere('uma.uma_tbl_user.phone_number','ilike','%' . $search . '%');
                                $query->orwhereHas('country', function($q) use($search) {
                                        $q->where("name","like","%".$search."%" );
                                    });
                            });
        }

        $datanya          = $datanya->get()->toJson();

        $total            = UmaTblUser::select("uma.uma_tbl_user.*")
                                ->join('gco.gco_tbl_country', 'gco.gco_tbl_country.country_id', '=', 'uma.uma_tbl_user.country_id')
                                ->where('uma.uma_tbl_user.role_id',Constant::SYSTEM_ADMIN);

        if(!empty($search)){
            $total        = $total->where(function($query) use ($search) {
                                $query->where('uma.uma_tbl_user.name','like','%' . $search . '%')
                                    ->orWhere('uma.uma_tbl_user.email','like','%' . $search . '%')
                                    ->orWhere('uma.uma_tbl_user.phone_number','ilike','%' . $search . '%');
                                $query->orwhereHas('country', function($q) use($search) {
                                        $q->where("name","like","%".$search."%" );
                                    });
                            });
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
                $nestedData['Name']         = $value->name;
                $nestedData['Email']        = $value->email;
                $nestedData['Country']      = $value->country->name;
                $nestedData['Phone Number'] = $value->phone_number;
                $nestedData['Status']      = ($value->is_delete == '0') ? "Active" : 'Deactivate';
                $nestedData['Action']       = '<a href="/cms-user-manager/edit-cms-user-manager/'.$value->user_id.'">
                                                <button type="button" class="btn btn-sm btn link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                    <i class="fa fa-pencil-alt" style="color:#1b3759;"></i> 
                                                </button>
                                            </a>
                                            <a href="javascript:void(0)"
                                                data-href="/cms-user-manager/delete-cms-user-manager/'.$value->user_id.'"
                                                data-good="" 
                                                data-toggle="modal" 
                                                data-target="#delete-cms-user-manager">
                                                <button type="button" class="btn btn-sm" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-trash-alt" style="color:red;"></i> 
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


    public function formAdd(){
        $country = GcoTblCountry::get();
        return view('cms-user-manager.add-cms-user-manager')
            ->with('country',$country);
    }

    public function saveData(Request $request){ 

        try {

            DB::beginTransaction();
            $response = UmaTblUser::create([
                'name'                  => $request->nama,
                'role_id'               => Constant::SYSTEM_ADMIN,
                'country_id'            => $request->country,
                'email'                 => $request->email,
                'phone_number'          => $request->phone_number,
                'platform_id'           => Constant::PLATFORM_SATU,
                'password'              => Hash::make($request->password)
            ]);

            DB::commit();
            Session::flash('success', "Insert Sukses!");
            return redirect('cms-user-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Insert Gagal!");
            return redirect('cms-user-manager/add-cms-user-manager')->withInput();
        }

    }

    public function formEdit($id){
        $detail = UmaTblUser::where('user_id',$id)
                    ->where('uma.uma_tbl_user.role_id',Constant::SYSTEM_ADMIN)
                    ->first();

        $country = GcoTblCountry::get();
        return view('cms-user-manager.edit-cms-user-manager')
            ->with('country',$country)
            ->with('value',$detail);
    }

    public function editData(Request $request){ 

        try {

            DB::beginTransaction();
            
            $detail = UmaTblUser::where('user_id',$request->id)->first();
            $detail->update([
                'name'                  => $request->nama,
                'country_id'            => $request->country,
                'email'                 => $request->email,
                'phone_number'          => $request->phone_number,
                'password'              => Hash::make($request->password)
            ]);

            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('cms-user-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Update Gagal!");
            return redirect('cms-user-manager/edit-cms-user-manager/'.$request->id)->withInput();
        }
    }



    public function deleteData($id){
        try {

            DB::beginTransaction();
            $response                   = UmaTblUser::find($id);
            $response->update([
                'is_delete'     => Constant::DELETE_IS_DELETE,
            ]);

            $response->delete();

            DB::commit();
            Session::flash('success', 'Delete Data Sukses');
            return redirect('cms-user-manager');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Delete Data Gagal');
            return redirect('cms-user-manager');
        }

    }

}
