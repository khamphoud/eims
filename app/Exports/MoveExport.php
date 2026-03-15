<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MoveExport implements FromView
{
    
    protected $checked;
    

    public function __construct($moves)
    {
        $this->checked = $moves;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpmove.excelmove', [
            'moves' => $this->checked,
        ]);
    }
}
