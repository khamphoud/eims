<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class EmpStudyExport implements FromView
{
    
    protected $checked;
    

    public function __construct($students)
    {
        $this->checked = $students;
        
    
    }
   
    public function view(): View
    {
        return view('report.rpstudy.excelstudy', [
            'students' => $this->checked,
        ]);
    }
}
