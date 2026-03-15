<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AllEmpExport implements FromView
{
    
    protected $checked;
    

    public function __construct($emps)
    {
        $this->checked = $emps;
        
    
    }
   
    public function view(): View
    {
        
        return view('report.rpemp.excelallemp', [
            'emps' => $this->checked,
        ]);
    }
}
