<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CWExport implements FromView
{
    
    protected $checked;
    protected $checked1;
    protected $checked2;
    protected $checked3;
    protected $checked4;
    protected $checked5;
    protected $checked6;
    protected $checked7;
    protected $checked8;
    protected $checked9;

    public function __construct($report, $rankcounts, $sumrank, $totalrank, $cwcount, $collect, $dec, $inc, $dehw, $inhw)
    {
        $this->checked = $report;
        $this->checked1 = $rankcounts;
        $this->checked2 = $sumrank;
        $this->checked3 = $totalrank;
        $this->checked4 = $cwcount;
        $this->checked5 = $collect;
        $this->checked6 = $dec;
        $this->checked7 = $inc;
        $this->checked8 = $dehw;
        $this->checked9 = $inhw;
    
    }
   
    public function view(): View
    {
        return view('report.rpsathiti.excelcw', [
            'report' => $this->checked,
            'rankcounts' => $this->checked1,
            'sumrank' => $this->checked2,
            'totalrank' => $this->checked3,
            'cwcount' => $this->checked4,
            'collect' => $this->checked5,
            'dec' => $this->checked6,
            'inc' => $this->checked7,
            'dehw' => $this->checked8,
            'inhw' => $this->checked9,
        ]);
    }
}
