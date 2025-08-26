<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\Dom\DomTblReview;

class OrderReview implements FromView, ShouldAutoSize, WithEvents
{
    public function __construct($params=[])
    {
        
    }

    public function view(): View
    {
        $datanya        = DomTblReview::with(['user','product','order'])
                            ->orderBy('review_id','desc')  
                            ->where('is_delete',false);
        $datanya        = $datanya->get()->toJson();

        return view('order-review.exports.order-review')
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
