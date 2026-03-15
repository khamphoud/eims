<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use App\Models\PositionPhuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class pophukController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຕຳແໜ່ງພັກ
     */
    public function index()
    {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        return view('basic_data.position_phuk.index');
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຕຳແໜ່ງພັກ


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນຕຳແໜ່ງພັກລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'num_pop' => 'required',
            'pop_name' => 'required'
        ]);

        $pop = new PositionPhuk;
        $pop->num_pop = $request->num_pop;
        $pop->pop_name = $request->pop_name;
        $pop->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນຕຳແໜ່ງພັກສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນຕຳແໜ່ງພັກລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ
     */
    public function render() {
        $pops = PositionPhuk::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table text-nowrap w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ເລກລຳດັບຕຳແໜ່ງພັກ</th>
              <th class="text-center">ຊື່ຕຳແໜ່ງພັກ</th>';
              if(Auth::user()->role == "admin"){
                  $output.='<th class="text-center">ຈັດການ</th>';
                }
            $output.='</tr>
          </thead>
          <tbody>';
          foreach($pops as $pop){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$pop->num_pop.'</td>
              <td class="text-center">'.$pop->pop_name.'</td>';
              if(Auth::user()->role == "admin"){
                  
                  $output.='<td class="text-center">
                  <span><a data-bs-toggle="modal" href="#Edit_Position_Phuk_Modal" id="'.$pop->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$pop->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>
                  </td>';
                }
              
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }

    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງພັກຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $pop = PositionPhuk::find($id);
        return response()->json($pop); 
    }

    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຕຳແໜ່ງພັກຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'num_pop' => 'required',
            'pop_name' => 'required'
        ]);

        $pop = PositionPhuk::find($request->pop_id);
        $pop->num_pop = $request->num_pop;
        $pop->pop_name = $request->pop_name;
        $pop->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນຕຳແໜ່ງພັກສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        $pop = PositionPhuk::find($id);
        $pop->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງພັກໃນຖານຂໍ້ມູນ
}
