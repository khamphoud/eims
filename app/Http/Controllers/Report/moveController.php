<?php

namespace App\Http\Controllers\Report;

use App\Exports\MoveExport;
use App\Http\Controllers\Controller;
use App\Models\EmpMove;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class moveController extends Controller
{
    public function rpmove(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mv = $request->input('month');
        $v = $request->input('year');
        $moves = EmpMove::with('emp','olddep','newdep')
        ->whereMonth('created_at',$mv)
        ->whereYear('created_at', $v)
        ->get();
        return view('report.rpmove.rpmove', compact('moves'));
    }
    public function export_move(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mv = $request->input('month');
        $v = $request->input('year');
        $moves = EmpMove::with('emp','olddep','newdep')
        ->whereMonth('created_at',$mv)
        ->whereYear('created_at', $v)
        ->get();
        return Excel::download(new MoveExport($moves), "ລາຍງານການຍົກຍ້າຍພະນັກງານ.xlsx");
    }
    public function PDF_move(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $mv = $request->input('month');
        $v = $request->input('year');
        $moves = EmpMove::with('emp','olddep','newdep')
        ->whereMonth('created_at',$mv)
        ->whereYear('created_at', $v)
        ->get();
        $data = [
            'moves' => $moves
        ];
        $pdf = mb_convert_encoding(View::make('report.rpmove.printmove', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານການຍົກຍ້າຍພະນັກງານ.pdf');
    }
}
