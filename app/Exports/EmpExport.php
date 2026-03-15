<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class EmpExport implements FromView
{
    
    protected $checked;
    protected $checked1;
    protected $checked2;
    protected $checked3;
    protected $checked4;
    protected $checked5;

    public function __construct($report, $rankcounts, $sumrank, $totalrank, $deemp, $inemp)
    {
        $this->checked = $report;
        $this->checked1 = $rankcounts;
        $this->checked2 = $sumrank;
        $this->checked3 = $totalrank;
        $this->checked4 = $deemp;
        $this->checked5 = $inemp;
    
    }
   
    public function view(): View
    {
        return view('report.rpsathiti.excelemp', [
            'report' => $this->checked,
            'rankcounts' => $this->checked1,
            'sumrank' => $this->checked2,
            'totalrank' => $this->checked3,
            'deemp' => $this->checked4,
            'inemp' => $this->checked5,
        ]);
    }
}
