<?php

namespace App\Http\Controllers\Report;

use App\Exports\UprankExport;
use App\Http\Controllers\Controller;
use App\Models\Uprank;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class uprankController extends Controller
{
    public function rpuprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mur = $request->input('month');
        $ur = $request->input('year');
        $upranks = Uprank::with('emp','rank')
        ->whereMonth('date_uprank',$mur)
        ->whereYear('date_uprank',$ur)
        ->get();
        return view('report.rpuprank.rpuprank', compact('upranks'));
    }
    public function export_uprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mur = $request->input('month');
        $ur = $request->input('year');
        $upranks = Uprank::with('emp','rank')
        ->whereMonth('date_uprank',$mur)
        ->whereYear('date_uprank',$ur)
        ->get();
        return Excel::download(new UprankExport($upranks), "ລາຍງານການເລື່ອນຊັ້ນ.xlsx");
    }
    public function PDF_uprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mur = $request->input('month');
        $ur = $request->input('year');
        $upranks = Uprank::with('emp','rank')
        ->whereMonth('date_uprank',$mur)
        ->whereYear('date_uprank',$ur)
        ->get();
        $data = [
            'upranks' => $upranks
        ];
        $pdf = mb_convert_encoding(View::make('report.rpuprank.printuprank', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານການເລື່ອນຊັ້ນ.pdf');
    }
}
