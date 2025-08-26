<?php

namespace App\Exports;

use App\Constants\Constant;
use App\Models\Dom\DomTblPiusiReport;
use App\Models\Dom\DomTblOrder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OrderReconciliation implements FromView, ShouldAutoSize, WithEvents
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

        $datanya        = DomTblPiusiReport::orderBy('date_time','desc');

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

        return view('order-reconciliation.exports.order-reconciliation')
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
