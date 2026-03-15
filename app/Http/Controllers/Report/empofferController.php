<?php

namespace App\Http\Controllers\Report;

use App\Exports\EmpOfferExport;
use App\Http\Controllers\Controller;
use App\Models\EmpOfferuprank;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class empofferController extends Controller
{
    public function rpoffer(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('month');
        $oo = $request->input('year');
        $offers = EmpOfferuprank::with('emp')
        ->whereMonth('date_offeruprank',$mm)
        ->whereYear('date_offeruprank',$oo)
        ->get(); 
        return view('report.rpuprank.rpoffer', compact('offers'));
    }
    public function export_offer(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('month');
        $oo = $request->input('year');
        $offers = EmpOfferuprank::with('emp')
        ->whereMonth('date_offeruprank',$mm)
        ->whereYear('date_offeruprank',$oo)
        ->get(); 
        return Excel::download(new EmpOfferExport($offers), "ລາຍງານຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນ.xlsx");
    }
    public function PDF_offer(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mm = $request->input('month');
        $oo = $request->input('year');
        $offers = EmpOfferuprank::with('emp')
        ->whereMonth('date_offeruprank',$mm)
        ->whereYear('date_offeruprank',$oo)
        ->get(); 
        $data = [
            'offers' => $offers
        ];
        $pdf = mb_convert_encoding(View::make('report.rpuprank.printoffer', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນ.pdf');
    }
}
