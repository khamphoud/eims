<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReadyOfferExport implements FromView
{
    
    protected $checked;
    

    public function __construct($rdoffers)
    {
        $this->checked = $rdoffers;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpuprank.excelrdoffer', [
            'rdoffers' => $this->checked,
        ]);
    }
}
