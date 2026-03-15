<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Children;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class childrenController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນລູກພະນັກງານ
     */
    public function index()
    {   
        $emps = Employee::all();
        return view('emp_data.children.index', compact('emps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນລູກພະນັກງານ

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນລູກພະນັກງານລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'cname' => 'required',
            'date_b' => 'required',
            'career' => 'required',
            'workplace' => 'nullable',
            'address' => 'required',
            'emp_id' => 'required',
            'c_status' => 'required'
        ]);

       
        

        $child = new Children;
        $child->cname = $request->cname;
        $child->date_b = $request->date_b;
        $child->career = $request->career;
        $child->workplace = $request->workplace;
        $child->address = $request->address;
        $child->emp_id = $request->emp_id;
        $child->c_status = $request->c_status;
        $child->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນລູກຂອງພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນລູກພະນັກງານລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນລູກພະນັກງານມາສະແດງຢູ່ໃນຕາຕະລາງ
     */
    public function render() {
        $childs = Children::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່-ນາມສະກຸນ</th>
              <th class="text-center">ວ/ດ/ປເກີດ</th>
              <th class="text-center">ອາຊີບ</th>
              <th class="text-center">ບ່ອນປະຈຳການ</th>
              <th class="text-center">ທີ່ຢູ່ປັດຈຸບັນ</th>
              <th class="text-center">ເປັນລູກຂອງ</th>
              <th class="text-center">ສະຖານະ</th>';
              if(Auth::user()->role == "admin"){

                  $output.='<th class="text-center">ຈັດການ</th>';
                }
            $output.='</tr>
          </thead>
          <tbody>';
          foreach($childs as $child){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$child->cname.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($child->date_b)).'</td>
              <td class="text-center">'.$child->career.'</td>
              <td class="text-center">'.$child->workplace.'</td>
              <td class="text-center">'.$child->address.'</td>
              <td class="text-center">'.$child->emp->flname.'</td>
              <td class="text-center">'.$child->c_status.'</td>';
                if(Auth::user()->role == "admin"){

                    $output.='<td class="text-center">
                    
                    <span><a data-bs-toggle="modal" href="#Edit_Child_Modal" id="'.$child->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                    <i class="bi bi-pencil-square"></i></a>
                    </span>
                    <span><a href="#" id="'.$child->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                    <i class="bi bi-trash"></i></a>
                    </span>
                    </td>';
                }
              
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນລູກພະນັກງານມາສະແດງຢູ່ໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນລູກພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $child = Children::find($id);
        return response()->json($child); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນລູກພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນລູກພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'cname' => 'required',
            'date_b' => 'required',
            'career' => 'required',
            'workplace' => 'nullable',
            'address' => 'required',
            'emp_id' => 'required',
            'c_status' => 'required'
        ]);

       
        

        $child = Children::find($request->child_id);
        $child->cname = $request->cname;
        $child->date_b = $request->date_b;
        $child->career = $request->career;
        $child->workplace = $request->workplace;
        $child->address = $request->address;
        $child->emp_id = $request->emp_id;
        $child->c_status = $request->c_status;
        $child->update();
       
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນລູກຂອງພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນລູກພະນັກງານໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນລູກພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        $child = Children::find($id);
    
        $child->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນລູກພະນັກງານໃນຖານຂໍ້ມູນ
}
