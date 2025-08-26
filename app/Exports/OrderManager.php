<?php

namespace App\Exports;

use App\Constants\Constant;
use App\Models\Dom\DomTblOrder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OrderManager implements FromView, ShouldAutoSize, WithEvents
{
    public function __construct($params=[])
    {
        $this->search       = $params['search'];
        $this->status       = $params['status'];
        $this->tanggal      = $params['tanggal'];
        $this->button       = $params['button'];
    }

    public function view(): View
    {
       
        $search             = $this->search;
        $status             = $this->status;
        $tanggal            = $this->tanggal;
        $button             = $this->button;

        if(!empty($tanggal)){
            $tanggal    = date('Y-m-d', strtotime($tanggal));
        }

        $datanya        = DomTblOrder::with(['user','product','driver'])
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

        return view('order-manager.exports.order-manager')
                 ->with('rows', json_decode($datanya, false));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRangeHead = 'A1:D1'; // All headers
                $cellRange = 'A:D';
                $event->sheet->getDelegate()->getStyle($cellRangeHead)->getFont()->setSize(14);
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(12);
                $event->sheet->getDelegate()->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $event->sheet->getDelegate()->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $event->sheet->getPageSetup()->setFitToPage(true);
                $event->sheet->getPageMargins()->setTop(0.50);
                $event->sheet->getPageMargins()->setRight(0.2);
                $event->sheet->getPageMargins()->setLeft(0.2);
                $event->sheet->getPageMargins()->setBottom(0.50);  
            },
        ];
    }
}
