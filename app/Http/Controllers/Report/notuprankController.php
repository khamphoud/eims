<?php

namespace App\Http\Controllers\Report;

use App\Exports\NoUprankExport;
use App\Http\Controllers\Controller;
use App\Models\EmpOfferuprank;
use App\Models\Uprank;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class notuprankController extends Controller
{
    public function rpnuprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $om = $request->input('offermonth');
        $oy = $request->input('offeryear');
        $nm = $request->input('month');
        $ny = $request->input('year');
        $offers = EmpOfferuprank::select('emp_id')
        ->whereMonth('date_offeruprank',$om)
        ->whereYear('date_offeruprank',$oy)
        ->where('r_status',0)
        ->get();

        $upranks = Uprank::select('emp_id')
        ->whereMonth('date_uprank',$nm) 
        ->whereYear('date_uprank',$ny)
        ->get();

        // dd($upranks);
        $arr = [];
        $arr_data = [];
        foreach($offers as $item){
            foreach($upranks as $items){
                if($items->emp_id != $item->emp_id){
                    $data = array_push($arr, $item);
                }
            }
        }

        $arr_data = array_unique($arr);
        // dd($arr_data);
        return view('report.rpuprank.rpnuprank', compact(['offers','upranks','arr_data']));
    }
    public function export_nuprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $om = $request->input('offermonth');
        $oy = $request->input('offeryear');
        $nm = $request->input('month');
        $ny = $request->input('year');
        $offers = EmpOfferuprank::select('emp_id')
        ->whereMonth('date_offeruprank',$om)
        ->whereYear('date_offeruprank',$oy)
        ->where('r_status',0)
        ->get();

        $upranks = Uprank::select('emp_id')
        ->whereMonth('date_uprank',$nm) 
        ->whereYear('date_uprank',$ny)
        ->get();

        // dd($upranks);
        $arr = [];
        $arr_data = [];
        foreach($offers as $item){
            foreach($upranks as $items){
                if($items->emp_id != $item->emp_id){
                    $data = array_push($arr, $item);
                }
            }
        }

        $arr_data = array_unique($arr);

        return Excel::download(new NoUprankExport($offers, $upranks), "ລາຍງານຂໍ້ມູນພະນັກງານບໍ່ຖືກເລື່ອນຊັ້ນ.xlsx");
    }
    public function PDF_nuprank(Request $request){
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $om = $request->input('offermonth');
        $oy = $request->input('offeryear');
        $nm = $request->input('month');
        $ny = $request->input('year');
        $offers = EmpOfferuprank::select('emp_id')
        ->whereMonth('date_offeruprank',$om)
        ->whereYear('date_offeruprank',$oy)
        ->where('r_status',0)
        ->get();

        $upranks = Uprank::select('emp_id')
        ->whereMonth('date_uprank',$nm) 
        ->whereYear('date_uprank',$ny)
        ->get();

        // dd($upranks);
        $arr = [];
        $arr_data = [];
        foreach($offers as $item){
            foreach($upranks as $items){
                if($items->emp_id != $item->emp_id){
                    $data = array_push($arr, $item);
                }
            }
        }

        $arr_data = array_unique($arr);

        $data = [
            'offers' => $offers,
            'upranks' => $upranks
        ];
        $pdf = mb_convert_encoding(View::make('report.rpuprank.printnuprank', $data), 'HTML-ENTITIES','UTF-8');
        return Pdf::loadHTML($pdf)->stream('ລາຍງານຂໍ້ມູນພະນັກງານບໍ່ຖືກເລື່ອນຊັ້ນ.pdf');
    }
}
