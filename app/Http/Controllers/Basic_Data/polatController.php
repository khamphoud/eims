<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use App\Models\PositionLat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class polatController extends Controller
{
   
    
    // ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຕຳແໜ່ງລັດ
    public function index()
    {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        return view('basic_data.position_lat.index');
    }

    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຕຳແໜ່ງລັດ

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    
    // ຟັງຊັນເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດລົງຖານຂໍ້ມູນ
    public function store(Request $request)
    {
        $request->validate([
            'num_pol' => 'required',
            'pol_name' => 'required'
        ]);

        $pol = new PositionLat;
        $pol->num_pol = $request->num_pol;
        $pol->pol_name = $request->pol_name;
        $pol->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດສຳເລັດ'
        ]); 
    }

    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດລົງຖານຂໍ້ມູນ

    
   
    // ຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງໃນຕາຕະລາງ
    public function render() {
        $pols = PositionLat::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table text-nowrap w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ເລກລຳດັບຕຳແໜ່ງລັດ</th>
              <th class="text-center">ຊື່ຕຳແໜ່ງລັດ</th>';
              if(Auth::user()->role == "admin"){

                  $output.='<th class="text-center">ຈັດການ</th>';
                }
            $output.='</tr>
          </thead>
          <tbody>';
          foreach($pols as $pol){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$pol->num_pol.'</td>
              <td class="text-center">'.$pol->pol_name.'</td>';
                if(Auth::user()->role == "admin"){

                    $output.='<td class="text-center">
                    <span><a data-bs-toggle="modal" href="#Edit_Position_Lat_Modal" id="'.$pol->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                    <i class="bi bi-pencil-square"></i></a>
                    </span>
                    <span><a href="#" id="'.$pol->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                    <i class="bi bi-trash"></i></a>
                    </span>
                    </td>';
                }
              
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }

    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງໃນຕາຕະລາງ


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    
    // ຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງລັດເພື່ອໄປສະແດງຢູ່ຟອມແກ້ໄຂ
    public function edit(string $id)
    {
        $pol = PositionLat::find($id);
        return response()->json($pol); 
    }

    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງລັດເພື່ອໄປສະແດງຢູ່ຟອມແກ້ໄຂ
    

    // ຟັງຊັນອັບເດດຂໍ້ມູນຕຳແໜ່ງລັດໃນຖານຂໍ້ມູນ
    public function update(Request $request)
    {
        $request->validate([
            'num_pol' => 'required',
            'pol_name' => 'required'
        ]);

        $pol = PositionLat::find($request->pol_id);
        $pol->num_pol = $request->num_pol;
        $pol->pol_name = $request->pol_name;
        $pol->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນຕຳແໜ່ງລັດສຳເລັດ'
        ]); 
    }

    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນຕຳແໜ່ງລັດໃນຖານຂໍ້ມູນ

    
    // ຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງລັດໃນຖານຂໍ້ມູນ
    public function destroy(string $id)
    {
        $pol = PositionLat::find($id);
        $pol->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງລັດໃນຖານຂໍ້ມູນ
}
