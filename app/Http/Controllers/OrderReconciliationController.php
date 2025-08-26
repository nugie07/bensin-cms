<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\Dom\DomTblPiusiReport;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\PiusiService;
use App\Exports\OrderReconciliation;
use DB;

class OrderReconciliationController extends Controller
{

    private $piusiService;
    public function __construct(){
        $this->piusiService = new PiusiService();
    }

    public function index(){
        return view('order-reconciliation.main');
    }

    public function getData(Request $request){
        $columns = array( 
            0 => 'date_time', 
            1 => 's_n', 
            2 => 'pump',
            3 => 'reg_number',
            4 => 'odometer',
            5 => 'measure_unit',
            6 => 'driver_name', 
            7 => 'quality',
            8 => 'driver_id',
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $_POST['search'];
        $tanggal        = $_POST['tanggal'];
        $button         = $_POST['button'];

        if(!empty($tanggal)){
            $tanggal    = date('Y-m-d', strtotime($tanggal));
        }

        $datanya        = DomTblPiusiReport::orderBy($namaOrder,$ordering)
                            ->offset($start)
                            ->limit($limit);

        if(!empty($tanggal)){
            $tanggal    = date('Y-m-d', strtotime($tanggal));
        }
        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $datanya        = $datanya->where(function($query) use ($search) {
                                        $query->where('s_n','like','%' . $search . '%')
                                                ->orWhere('pump','like','%' . $search . '%')
                                                ->orWhere('reg_number','like','%' . $search . '%')
                                                ->orWhere('odometer','like','%' . $search . '%')
                                                ->orWhere('driver_name','like','%' . $search . '%')
                                                ->orWhere('quality','like','%' . $search . '%')
                                                ->orWhere('device_id','like','%' . $search . '%')
                                                ->orWhere('measure_unit','like','%' . $search . '%');
                                    });
                }
                if(!empty($tanggal)){
                    $datanya = $datanya->whereDate('date_time', '=', $tanggal);
                }
            }
        }
        $datanya        = $datanya->get()->toJson();

        $total          = DomTblPiusiReport::select('*');

        if(!empty($button)){
            if($button == "search"){
                if(!empty($search)){
                    $total        = $total->where(function($query) use ($search) {
                                        $query->where('s_n','like','%' . $search . '%')
                                                ->orWhere('pump','like','%' . $search . '%')
                                                ->orWhere('reg_number','like','%' . $search . '%')
                                                ->orWhere('odometer','like','%' . $search . '%')
                                                ->orWhere('driver_name','like','%' . $search . '%')
                                                ->orWhere('quality','like','%' . $search . '%')
                                                ->orWhere('device_id','like','%' . $search . '%')
                                                ->orWhere('measure_unit','like','%' . $search . '%');
                                    });
                }
                if(!empty($tanggal)){
                    $total = $total->whereDate('date_time', '=', $tanggal);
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
                $nestedData['Date Time']            = date('d-m-Y h:i:s',strtotime($value->date_time));
                $nestedData['SN']                   = $value->s_n ; 
                $nestedData['Pump']                 = $value->pump ; 
                $nestedData['Register Number']      = $value->reg_number ; 
                $nestedData['Odometer']             = $value->odometer;
                $nestedData['Measure Unit']         = $value->measure_unit ; 
                $nestedData['Driver Name']          = $value->driver_name ;
                $nestedData['Quality']              = number_format($value->quality,0);
                $nestedData['Device Id']            = $value->device_id ;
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

        $file_name       = "Order Reconciliation.xlsx";
        return Excel::download(new OrderReconciliation(['search'=>$search,
        'status'=>$status,'tanggal'=>$tanggal,'button'=>$button]), $file_name);
    }

}
