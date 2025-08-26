<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Models\Gco\GcoTblFuelType;
use App\Models\Gco\GcoTblSellerFuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use DB;

class ProductSettingsController extends Controller
{
    public function index(){
        return view('product-settings.main');
    }


    public function getData(Request $request)
    {
        $columns = array( 
            0 =>'gco.gco_tbl_fuel_type.name', 
            1 =>'gco.gco_tbl_seller_fuel.name',
            2=> 'gco.gco_tbl_fuel_type.price',
            3=> 'gco.gco_tbl_fuel_type.update_time',
            4=> 'gco.gco_tbl_fuel_type.is_delete',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $filter         = $_POST['filter'];


        $datanya            = GcoTblFuelType::select("gco.gco_tbl_fuel_type.*")
                            ->with('brandOrSeller')
                            ->where('gco_tbl_fuel_type.is_delete',Constant::DELETE_NOT_IS_DELETE)
                            ->leftjoin('gco.gco_tbl_seller_fuel', 'gco.gco_tbl_seller_fuel.id', '=', 'gco.gco_tbl_fuel_type.seller_id')
                            ->orderBy($namaOrder,$ordering)                 
                            ->offset($start)
                            ->limit($limit)
                            ->withTrashed();

        if(!empty($search)){
            if($filter == 'name'){
                $datanya = $datanya->where("gco.gco_tbl_fuel_type.name","like","%".$search."%");
            }elseif($filter == 'brand'){
                $datanya = $datanya->WhereHas('brandOrSeller', function($q) use ($search) {
                                $q->where( 'name', "like", "%".$search."%");
                            });
            }elseif($filter == 'harga'){
                $datanya = $datanya->where("gco.gco_tbl_fuel_type.price","like","%".$search."%");
            }elseif($filter == 'status'){
                if($search == 'Active'){
                    $status = 0;
                }else if($search == 'Deactive'){
                    $status = 1;
                }
                $datanya = $datanya->where("gco.gco_tbl_fuel_type.is_delete",$status);
            }
        }

        $datanya          = $datanya->get()->toJson();

        $total            = GcoTblFuelType::with('brandOrSeller')
                            ->withTrashed();

        if(!empty($search)){
            if($filter == 'name'){
                $total = $total->where("gco.gco_tbl_fuel_type.name","like","%".$search."%");
            }elseif($filter == 'status'){
                if($search == 'Active'){
                    $status = 0;
                }else if($search == 'Deactive'){
                    $status = 1;
                }
                $total = $total->where("gco.gco_tbl_fuel_type.is_delete",$status);
            }elseif($filter == 'brand'){
                $total = $total->WhereHas('brandOrSeller', function($q) use ($search) {
                                $q->where( 'name', "like", "%".$search."%");
                            });
            }elseif($filter == 'harga'){
                $total = $total->where("price","like","%".$search."%");
            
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
                $nestedData['Product Name']         = $value->name;
                if($value->brand_or_seller){
                    $nestedData['Brand']                = $value->brand_or_seller->name;
                }else{
                    $nestedData['Brand']                = "";
                }
                $nestedData['Harga Per Liter']      = $value->price;
                $nestedData['Last Update']          = date('d-m-Y',strtotime($value->update_time));
                $nestedData['Status']               = ($value->is_delete == '0') ? "Active" : 'Deactivate';
                $nestedData['Action']               = '<a href="/product-settings/edit-product-settings/'.$value->id.'">
                                                        <button type="button" class="btn btn-sm btn link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i class="fa fa-pencil-alt" style="color:#1b3759;"></i> 
                                                        </button>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                        data-href="/product-settings/delete-product-settings/'.$value->id.'"
                                                        data-good="" 
                                                        data-toggle="modal" 
                                                        data-target="#delete-product-settings">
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
        $brand = GcoTblSellerFuel::get();
        return view('product-settings.add-product-settings')
            ->with('brand',$brand);
    }

    public function saveProductSettings(Request $request){ 
        try {

            DB::beginTransaction();
            $response = GcoTblFuelType::create([
                'name'                  => $request->nama_product,
                'description'           => $request->description,
                'seller_id'             => $request->brand,
                'price'                 => $request->harga_jual,
                'total_price'           => $request->harga_jual,
            ]);

            DB::commit();
            Session::flash('success', "Insert Sukses!");
            return redirect('product-settings');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR INSERT DATA PRODUCT:' . $th);
            Session::flash('error', "Insert Gagal!");
            return redirect('product-settings/add-product-settings')->withInput();
        }
    }

    public function formEdit($id){
        $detail = GcoTblFuelType::where('id',$id)
                    ->withTrashed()
                    ->first();

        $brand = GcoTblSellerFuel::get();
        return view('product-settings.edit-product-settings')
            ->with('brand',$brand)
            ->with('value',$detail);
    }

    public function editProductSettings(Request $request){ 
        try {

            DB::beginTransaction();
            $detail = GcoTblFuelType::find($request->id);
            $detail->update([
                'name'                  => $request->nama_product,
                'description'           => $request->description,
                'seller_id'             => $request->brand,
                'price'                 => $request->harga_jual,
            ]);

            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('product-settings');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR UPDATE DATA PRODUCT:' . $th);
            Session::flash('error', "Update Gagal!");
            return redirect('product-settings/edit-product-settings/'.$request->id)->withInput();
        }
    }



    public function deleteProductSettings($id){
        
        try {

            DB::beginTransaction();
            $response                   = GcoTblFuelType::find($id);
            
            if($response->is_delete == '1'){
                $status = '0';
            }else{
                $status = '1';
            }

            $response->update([
                'is_delete'     => $status,
            ]);

            $response->delete();

            DB::commit();
            Session::flash('success', 'Update Status Sukses');
            return redirect('product-settings');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Update Status Gagal');
            Log::debug('ERROR DELETE DATA PRODUCT:' . $th);
            return redirect('product-settings');
        }

    }

}
