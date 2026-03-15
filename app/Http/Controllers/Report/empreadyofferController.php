<?php

namespace App\Http\Controllers\Report;

use App\Exports\ReadyOfferExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class empreadyofferController extends Controller
{
    public function rprdoffer(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rdy = $request->input('year');
        $rdoffers = Employee::select('employees.*')
        ->whereBetween('created_at',[2015-01-01, $rdy])
        ->get();
        // return $rdoffers;
        return view('report.rpuprank.rprdoffer', compact('rdoffers'));
    }
    public function export_rdoffer(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rdy = $request->input('year');
        $rdoffers = Employee::select('employees.*')
        ->whereBetween('created_at',[2015-01-01,$rdy])
        ->get();
        return Excel::download(new ReadyOfferExport($rdoffers), "ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ.xlsx");
    }
    public function PDF_rdoffer(Request $request) {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $rdy = $request->input('year');
        $rdoffers = Employee::select('employees.*')
        ->whereBetween('created_at',[2015-01-01,$rdy])
        ->get();
        $data = [
            'rdoffers' => $rdoffers
        ];
        $pdf = mb_convert_encoding(View::make('report.rpuprank.printrdoffer', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂເລື່ອນຊັ້ນ.pdf');
    }

}
