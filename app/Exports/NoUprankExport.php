<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class NoUprankExport implements FromView
{
    
    protected $checked;
    protected $checked1;
    

    public function __construct($offers,$upranks)
    {
        $this->checked = $offers;
        $this->checked1 = $upranks;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpuprank.excelnuprank', [
            'offers' => $this->checked,
            'upranks' => $this->checked1,
        ]);
    }
}
