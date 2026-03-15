<?php

namespace App\Http\Controllers\Report;

use App\Exports\EmpStudyExport;
use App\Http\Controllers\Controller;
use App\Models\EmpStudy;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class empstudyController extends Controller
{
    public function rpstudy(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rm = $request->input('month');
        $rr = $request->input('year');
        $students = EmpStudy::with('emp')
        ->whereMonth('date_send',$rm)
        ->whereYear('date_send',$rr)
        ->get();
        return view('report.rpstudy.rpstudy', compact('students'));
    }


    public function export_study(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rm = $request->input('month');
        $rr = $request->input('year');
        $students = EmpStudy::with('emp')
        ->whereMonth('date_send',$rm)
        ->whereYear('date_send',$rr)
        ->get();
        return Excel::download(new EmpStudyExport($students), "ລາຍງານຂໍ້ມູນພະນັກງານໄປຮຽນ.xlsx");
    }

    public function PDF_study(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rm = $request->input('month');
        $rr = $request->input('year');
        $students = EmpStudy::with('emp')
        ->whereMonth('date_send',$rm)
        ->whereYear('date_send',$rr)
        ->get();
        $data = [
            'students' => $students
        ];
        $pdf = mb_convert_encoding(View::make('report.rpstudy.printstudy', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານໄປຮຽນ.pdf');
    }
}
