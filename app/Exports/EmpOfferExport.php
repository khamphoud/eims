<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class EmpOfferExport implements FromView
{
    
    protected $checked;
    

    public function __construct($offers)
    {
        $this->checked = $offers;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpuprank.exceloffer', [
            'offers' => $this->checked,
        ]);
    }
}
