<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AllEmpExport;
use App\Exports\DepEmpExport;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class empdataController extends Controller
{
    public function rpallemp(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rq = $request->input('monthly');
        $emps = Employee::select('employees.*','ranks.num_rank')
        ->join('ranks','ranks.id','=','employees.rank_id')
        ->whereBetween('employees.created_at',[2010-01-01, $rq])
        ->get()->sortBy('num_rank');
        return view('report.rpemp.rpallemp', compact('emps'));
    }
    public function export_all(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rq = $request->input('monthly');
        $emps = Employee::select('employees.*','ranks.num_rank')
        ->join('ranks','ranks.id','=','employees.rank_id')
        ->whereBetween('employees.created_at',[2010-01-01, $rq])
        ->get()->sortBy('num_rank');

        return Excel::download(new AllEmpExport($emps), "ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດຂອງກົມສື່ສານ.xlsx");
    }
    public function PDF_all(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rq = $request->input('monthly');
        $emps = Employee::select('employees.*','ranks.num_rank')
        ->join('ranks','ranks.id','=','employees.rank_id')
        ->whereBetween('employees.created_at',[2010-01-01, $rq])
        ->get()->sortBy('num_rank');
        $data = [
            'emps' => $emps
        ];
        $pdf = mb_convert_encoding(View::make('report.rpemp.printallemp', $data), 'HTML-ENTITIES','UTF-8');
        return PDF::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດຂອງກົມສື່ສານ.pdf');
    }

    public function rpdepemp(Request $request){

        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('monthly');
        $deps = Department::with(['employees','rank','unit'])
        ->whereBetween('created_at',[2010-01-01, $mm])
        ->get();
        return view('report.rpemp.rpdepemp', compact('deps'));
    }
    public function export_dep(Request $request){

        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('monthly');
        $deps = Department::with(['employees','rank','unit'])
        ->whereBetween('created_at',[2010-01-01, $mm])
        ->get();
        return Excel::download(new DepEmpExport($deps), "ລາຍງານຂໍ້ມູນພະນັກງານແຍກຕາມພະແນກ.xlsx");
    }
    public function PDF_dep(Request $request){

        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('monthly');
        $deps = Department::with(['employees','rank','unit'])
        ->whereBetween('created_at',[2010-01-01, $mm])
        ->get();
        $data = [
            'deps' => $deps
        ];
        $pdf = mb_convert_encoding(View::make('report.rpemp.printdepemp', $data), 'HTML-ENTITIES','UTF-8');
        return PDF::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານແຍກຕາມພະແນກ.pdf');
    }



    public function rphistory(Request $request){
       
        $qq = $request->input('monthly');
        $emps = Employee::select('employees.*')->whereBetween('employees.created_at',[2010-01-01,$qq])->get();
        return view('report.rpemp.rphistory', compact('emps'));
    }

    public function search_history(Request $request)
    {
       
        $query = $request->input('query');
        $results = Employee::where('employees.flname', 'LIKE', '%' . $query . '%')
        ->join('ranks','ranks.id','=','employees.rank_id')
        ->get();
        
        return response()->json($results);
    }
}
