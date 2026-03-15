<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class unitController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນໜ່ວຍງານ
     */
    public function index()
    {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        $deps = Department::all();
        return view('basic_data.units.index', compact('deps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນໜ່ວຍງານ


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນໜ່ວຍງານລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required',
            'dep_id' => 'required'
        ]);

        $unit = new Unit;
        $unit->unit_name = $request->unit_name;
        $unit->dep_id = $request->dep_id;
        $unit->save();
        
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນໜ່ວຍງານສຳເລັດ'
        ]);
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນໜ່ວຍງານລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ
     */
    public function render() {
        $units = Unit::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table text-nowrap w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່ໜ່ວຍງານ</th>
              <th class="text-center">ຂື້ນກັບພະແນກ</th>';
                if(Auth::user()->role == "admin"){
              $output .='<th class="text-center">ຈັດການ</th>';
                }
            $output .='</tr>
                </thead>
                <tbody>';
          foreach($units as $unit){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$unit->unit_name.'</td>
              <td class="text-center">'.$unit->dep->dep_name.'</td>';
              if(Auth::user()->role == "admin"){

                  $output.='<td class="text-center">
                  <span><a data-bs-toggle="modal" href="#Edit_Unit_Modal" id="'.$unit->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$unit->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>
                  </td>';
                } 
              
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $unit = Unit::find($id);
        return response()->json($unit);
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'unit_name' => 'required',
            'dep_id' => 'required'
        ]);

        $unit = Unit::find($request->unit_id);
        $unit->unit_name = $request->unit_name;
        $unit->dep_id = $request->dep_id;
        $unit->update();
        
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນໜ່ວຍງານສຳເລັດ'
        ]);
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        // Delete logic here
        $unit = Unit::find($id);
        $unit->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນໜ່ວຍງານໃນຖານຂໍ້ມູນ
}
