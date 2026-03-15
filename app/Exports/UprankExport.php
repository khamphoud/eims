<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class UprankExport implements FromView
{
    
    protected $checked;
    

    public function __construct($upranks)
    {
        $this->checked = $upranks;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpuprank.exceluprank', [
            'upranks' => $this->checked,
        ]);
    }
}
