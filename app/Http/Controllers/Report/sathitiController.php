<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Exports\EmpExport;
use App\Exports\CWExport;
use App\Models\Children;
use App\Models\HusbandWife;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class sathitiController extends Controller
{
    public function rpempstht(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $data = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $data->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $data->sortBy('nrank')->pluck('rank');
    $em = Carbon::now()->format('m');
    $ey = Carbon::now()->format('Y');
    $deemp = Employee::where(['emp_status' => 'ປົດປະຈຳການ'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    $inemp = Employee::where(['emp_status' => 'ເຂົ້າໃໝ່'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    // return $totalrank;
        return view('report.rpsathiti.rpempsathiti', 
        compact(['rankcounts','report','totalrank','sumrank','inemp','deemp']));
    }

    public function export_emp(Request $request){

        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $data = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $data->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $data->sortBy('nrank')->pluck('rank');
    $em = Carbon::now()->format('m');
    $ey = Carbon::now()->format('Y');
    $deemp = Employee::where(['emp_status' => 'ປົດປະຈຳການ'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    $inemp = Employee::where(['emp_status' => 'ເຂົ້າໃໝ່'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    // $date = Carbon::now()->format('m/Y');
    return Excel::download(new EmpExport($report, $rankcounts, $sumrank, $totalrank, $deemp, $inemp), "ລາຍງານສະຖິຕິພະນັກງານຂອງກົມສື່ສານປະຈຳເດືອນ.xlsx");

    }
    public function PDFEmp(Request $request)
    {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $dada = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $dada->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $dada->sortBy('nrank')->pluck('rank');
    $em = Carbon::now()->format('m');
    $ey = Carbon::now()->format('Y');
    $deemp = Employee::where(['emp_status' => 'ປົດປະຈຳການ'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    $inemp = Employee::where(['emp_status' => 'ເຂົ້າໃໝ່'])
    ->whereMonth('updated_at', $em)
    ->whereYear('updated_at', $ey)
    ->get()->count();
    $data = [
        'report' => $report,
        'rankcounts' => $rankcounts,
        'sumrank' => $sumrank,
        'totalrank' => $totalrank,
        'deemp' => $deemp,
        'inemp' => $inemp
    ];

    // $pdf = Pdf::loadView('report.rpsathiti.printemp', $data);
    // return $pdf->stream('ລາຍງາສະຖິຕິພະນັກງານຂອງກົມສື່ສານປະຈຳເດືອນ.pdf');
    $pdf = mb_convert_encoding(View::make('report.rpsathiti.printemp', $data), 'HTML-ENTITIES','UTF-8');
        return PDF::loadHTML($pdf)->stream('ລາຍງາສະຖິຕິພະນັກງານຂອງກົມສື່ສານປະຈຳເດືອນ.pdf');
    }

    public function rpcwstht(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $data = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $data->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $data->sortBy('nrank')->pluck('rank');
    
        $cws = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('husband_wives', 'employees.id', '=', 'husband_wives.emp_id')
        ->join('childrens', 'employees.id', '=', 'childrens.emp_id')
        ->join(DB::raw('(SELECT husband_wives.emp_id, COUNT(*) AS total_husbandwives_of_emp FROM husband_wives WHERE hw_status != "ປິດ" GROUP BY emp_id) AS hw_counts'), function ($join) {
            $join->on('employees.id', '=', 'hw_counts.emp_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'husband_wives.hwname as hw_name',
            'childrens.cname as c_name',
            DB::raw('COUNT(*) AS total_child'),
            'hw_counts.total_husbandwives_of_emp'
        )
        ->where('childrens.c_status', '!=', 'ປິດ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','husband_wives.emp_id', 'childrens.emp_id')
        ->get();
       
        $collect =[];
        $cws->each(function($item) use (&$collect){
            $collect[$item['d_name']]=[
                'hwtotal'=>$item['total_husbandwives_of_emp'],
                'ctotal'=>$item['total_child']
            ];
        });
        $cwcount = $cws->sortBy('d_name')->pluck('d_name')->unique();

        $cwm = Carbon::now()->format('m');
        $cwy = Carbon::now()->format('Y');
        $dec = Children::where(['c_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inc = Children::where(['c_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $dehw = HusbandWife::where(['hw_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inhw = HusbandWife::where(['hw_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        return view('report.rpsathiti.rpchildwifesathiti', 
        compact(['rankcounts','report','totalrank','sumrank','cwcount','collect','dec','inc','dehw','inhw']));
    }
    public function export_cw(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
       $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $data = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $data->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $data->sortBy('nrank')->pluck('rank');
    
        $cws = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('husband_wives', 'employees.id', '=', 'husband_wives.emp_id')
        ->join('childrens', 'employees.id', '=', 'childrens.emp_id')
        ->join(DB::raw('(SELECT husband_wives.emp_id, COUNT(*) AS total_husbandwives_of_emp FROM husband_wives WHERE hw_status != "ປິດ" GROUP BY emp_id) AS hw_counts'), function ($join) {
            $join->on('employees.id', '=', 'hw_counts.emp_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'husband_wives.hwname as hw_name',
            'childrens.cname as c_name',
            DB::raw('COUNT(*) AS total_child'),
            'hw_counts.total_husbandwives_of_emp'
        )
        ->where('childrens.c_status', '!=', 'ປິດ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','husband_wives.emp_id', 'childrens.emp_id')
        ->get();
       
        $collect =[];
        $cws->each(function($item) use (&$collect){
            $collect[$item['d_name']]=[
                'hwtotal'=>$item['total_husbandwives_of_emp'],
                'ctotal'=>$item['total_child']
            ];
        });
        $cwcount = $cws->sortBy('d_name')->pluck('d_name')->unique();

        $cwm = Carbon::now()->format('m');
        $cwy = Carbon::now()->format('Y');
        $dec = Children::where(['c_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inc = Children::where(['c_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $dehw = HusbandWife::where(['hw_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inhw = HusbandWife::where(['hw_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
    return Excel::download(new CWExport($report, $rankcounts, $sumrank, $totalrank, $cwcount, $collect, $dec, $inc, $dehw, $inhw), 'ລາຍງານສະຖິຕິ(ລູກ-ເມຍ)ຂອງກົມສື່ສານປະຈຳເດືອນ.xlsx'); 
    }
    public function PDFCW(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $monthly = $request->input('empmonthly');
        $emps = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
        ->join(DB::raw('(SELECT dep_id, COUNT(*) AS total_employees_in_department, SUM(CASE WHEN gender = "f" THEN 1 ELSE 0 END) AS female_count_in_department FROM employees WHERE emp_status != "ປົດປະຈຳການ" GROUP BY dep_id) AS dep_counts'), function ($join) {
            $join->on('employees.dep_id', '=', 'dep_counts.dep_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'ranks.rank_name as r_name',
            'ranks.num_rank as n_rank',
            DB::raw('COUNT(*) AS total_emp_rank'),
            DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) AS female_count_rank'),
            'dep_counts.total_employees_in_department',
            'dep_counts.female_count_in_department'
        )
        ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','employees.rank_id')
        ->get();
       
        $report =[];
        $emps->each(function($item) use (&$report){
            $report[$item['d_name']][$item['r_name']]=[
                'ddtotal'=>$item['total_employees_in_department'],
                'ddfemale'=>$item['female_count_in_department'],
                'rtotal'=>$item['total_emp_rank'],
                'rfemale'=>$item['female_count_rank']
            ];
        });
        $rankcounts = $emps->sortBy('n_rank')->pluck('r_name')->unique();

    $data = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
    ->join('ranks', 'employees.rank_id', '=', 'ranks.id')
    ->select('ranks.rank_name as rank','ranks.num_rank as nrank', DB::raw('COUNT(employees.id) as total_employees'), DB::raw('SUM(CASE WHEN employees.gender = "f" THEN 1 ELSE 0 END) as female_employees'))
    ->where('employees.emp_status', '!=', 'ປົດປະຈຳການ')
    ->whereBetween('employees.created_at',[2010-01-01, $monthly])
    ->groupBy('ranks.id')
    
    ->get();
    $sumrank = [];
    $data->each(function($item) use (&$sumrank){
        $sumrank[$item['rank']]=[
            'ttrank'=>$item['total_employees'],
            'ttfemale'=>$item['female_employees']
        ];
    });
    $totalrank = $data->sortBy('nrank')->pluck('rank');
    
        $cws = Employee::join('departments', 'employees.dep_id', '=', 'departments.id')
        ->join('husband_wives', 'employees.id', '=', 'husband_wives.emp_id')
        ->join('childrens', 'employees.id', '=', 'childrens.emp_id')
        ->join(DB::raw('(SELECT husband_wives.emp_id, COUNT(*) AS total_husbandwives_of_emp FROM husband_wives WHERE hw_status != "ປິດ" GROUP BY emp_id) AS hw_counts'), function ($join) {
            $join->on('employees.id', '=', 'hw_counts.emp_id');
        })
        ->select(
            'departments.dep_name as d_name',
            'husband_wives.hwname as hw_name',
            'childrens.cname as c_name',
            DB::raw('COUNT(*) AS total_child'),
            'hw_counts.total_husbandwives_of_emp'
        )
        ->where('childrens.c_status', '!=', 'ປິດ')
        ->whereBetween('employees.created_at',[2010-01-01, $monthly])
        ->groupBy('employees.dep_id','husband_wives.emp_id', 'childrens.emp_id')
        ->get();
       
        $collect =[];
        $cws->each(function($item) use (&$collect){
            $collect[$item['d_name']]=[
                'hwtotal'=>$item['total_husbandwives_of_emp'],
                'ctotal'=>$item['total_child']
            ];
        });
        $cwcount = $cws->sortBy('d_name')->pluck('d_name')->unique();

        $cwm = Carbon::now()->format('m');
        $cwy = Carbon::now()->format('Y');
        $dec = Children::where(['c_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inc = Children::where(['c_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $dehw = HusbandWife::where(['hw_status' => 'ປິດ'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
        $inhw = HusbandWife::where(['hw_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $cwm)
        ->whereYear('updated_at', $cwy)
        ->get()->count();
    $data = [
        'report' => $report,
        'rankcounts' => $rankcounts,
        'sumrank' => $sumrank,
        'totalrank' => $totalrank,
        'cwcount' => $cwcount,
        'collect' => $collect,
        'dec' => $dec,
        'inc' => $inc,
        'dehw' => $dehw,
        'inhw' => $inhw,
    ];
    $pdf = mb_convert_encoding(View::make('report.rpsathiti.printcw', $data), 'HTML-ENTITIES','UTF-8');
        return PDF::loadHTML($pdf)->stream('ລາຍງາສະຖິຕິ(ລູກ-ເມຍ)ຂອງກົມສື່ສານປະຈຳເດືອນ.pdf');
    }
}

