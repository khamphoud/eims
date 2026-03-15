<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DepEmpExport implements FromView
{
    
    protected $checked;
    

    public function __construct($deps)
    {
        $this->checked = $deps;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpemp.exceldepemp', [
            'deps' => $this->checked,
        ]);
    }
}
