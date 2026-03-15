<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class departmentController extends Controller
{
  
    // ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະແນກ
    public function index()
    {
        if(Auth::user()->role != 'admin'){
            if(Auth::user()->role != 'director'){
                return redirect('/');
            }
        }
        return view('basic_data.departments.index');
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະແນກ
    
    public function create()
    {
        //
    }


    //  ຟັງຊັນເພີ່ມຂໍ້ມູນພະແນກລົງໃນຖານຂໍ້ມູນ
    public function store(Request $request)
    {
        $request->validate([
            'dep_name' => 'required',
            'tel_dep' => 'required'
        ]);

        $dep = new Department;
        $dep->dep_name = $request->dep_name;
        $dep->tel_dep = $request->tel_dep;
        $dep->save();
        
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນພະແນກສຳເລັດ'
        ]);
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນພະແນກລົງໃນຖານຂໍ້ມູນ


    // ຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງໃນຕາຕະລາງ
    public function render() {
        $deps = Department::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table text-nowrap w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່ພະແນກ</th>
              <th class="text-center">ເບີໂທພະແນກ</th>';
              if(Auth::user()->role == 'admin'){
            $output .='<th class="text-center">ຈັດການ</th>';
              }
              $output .='</tr>
          </thead>
          <tbody>';
          foreach($deps as $dep){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$dep->dep_name.'</td>
              <td class="text-center">'.$dep->tel_dep.'</td>';

                if(Auth::user()->role == 'admin'){
            $output .='<td class="text-center">
                    <span><a data-bs-toggle="modal" href="#Edit_Department_Modal" id="'.$dep->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                    <i class="bi bi-pencil-square"></i></a>
                    </span>
                    <span><a href="#" id="'.$dep->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                    <i class="bi bi-trash"></i></a>
                    </span>
                    </td>';
                }
              
                $output .='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງໃນຕາຕະລາງ


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

   
    // ຟັງຊັນດຶງຂໍ້ມູນພະແນກເພື່ອໄປສະແດງໃນຟອມແກ້ໄຂ
    public function edit(string $id)
    {
        $dep = Department::find($id);
        return response()->json($dep); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະແນກເພື່ອໄປສະແດງໃນຟອມແກ້ໄຂ

    
    // ຟັງຊັນອັບເດດຂໍ້ມູນພະແນກໃນຖານຂໍ້ມູນ
    public function update(Request $request)
    {
        $request->validate([
            'dep_name' => 'required',
            'tel_dep' => 'required'
        ]);

        $dep = Department::find($request->dep_id);
        $dep->dep_name = $request->dep_name;
        $dep->tel_dep = $request->tel_dep;
        $dep->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນພະແນກສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນພະແນກໃນຖານຂໍ້ມູນ


    // ຟັງຊັນລົບຂໍ້ມູນພະແນກໃນຖານຂໍ້ມູນ
    public function destroy($id)
{
    // Delete logic here
    
    $dep = Department::find($id);
    $dep->delete();
}
    // ຈົບຟັງຊັນລົບຂໍ້ມູນພະແນກໃນຖານຂໍ້ມູນ

}
