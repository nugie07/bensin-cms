<?php

namespace App\Exports;

use App\Constants\Constant;
use App\Models\Dma\DmaTblDriver;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\Dom\DomTblOrder;

class Reporting implements FromView, ShouldAutoSize, WithEvents
{
    public function __construct($params=[])
    {
        $this->search       = $params['search'];
        $this->driver       = $params['driver'];
        $this->tanggal      = $params['tanggal'];
        $this->status       = $params['status'];
        $this->button       = $params['button'];
        $this->tanggal_end        = $params['tanggal_end'];
    }

    public function view(): View
    {
       
        $search             = $this->search;
        $driver             = $this->driver;
        $tanggal            = $this->tanggal;
        $button             = $this->button;
        $status             = $this->status;
        $tanggal_end            = $this->tanggal_end;

        if(!empty($tanggal)){
            $tanggal           = date('Y-m-d', strtotime($tanggal));
        }

        if(!empty($tanggal_end)){
            $tanggal_end    = date('Y-m-d', strtotime($tanggal_end));
        }

        $datanya        = DomTblOrder::with(['user','product','driver'])
                            // ->where('dom.dom_tbl_order.status',Constant::ORDER_DONE)
                            ->where('is_delete',false);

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
                if(!empty($status)){
                    $datanya = $datanya->where("dom.dom_tbl_order.status","=",$status);
                }
                if(!empty($tanggal) && !empty($tanggal_end)){
                    $datanya = $datanya->whereDate('order_time', '>=', $tanggal)
                                        ->whereDate('order_time', '<=', $tanggal_end);
                }
            }
        }

        $datanya        = $datanya->get()->toJson();

        return view('reporting.exports.reporting')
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
