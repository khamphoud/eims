<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\HusbandWife;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class husband_wifeController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຜົວ-ເມຍພະນັກງານ
     */
    public function index()
    {
      $emps = Employee::all();
        return view('emp_data.husband_wife.index', compact('emps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຜົວ-ເມຍພະນັກງານ

   /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນຜົວ-ເມຍລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'hwname' => 'required',
            'date_b' => 'required',
            'ethicity' => 'required',
            'career' => 'required',
            'workplace' => 'nullable',
            'num_marriage' => 'required',
            'date_marriage' => 'required',
            'doc_marriage' => 'required',
            'address' => 'required',
            'emp_id' => 'required',
            'hw_status' => 'required'
            
        ]);

        if($request->hasFile('doc_marriage')){

          $doc_m = $request->file('doc_marriage');
          $filedoc_m = time().'_'.$doc_m->getClientOriginalName();
          $doc_m->move('assets/doc/doc-marry/',$filedoc_m);
        }else{
          dd('error');
        }
        

        $huswi = new HusbandWife;
        $huswi->hwname = $request->hwname;
        $huswi->date_b = $request->date_b;
        $huswi->ethicity = $request->ethicity;
        $huswi->career = $request->career;
        $huswi->workplace = $request->workplace;
        $huswi->num_marriage = $request->num_marriage;
        $huswi->date_marriage = $request->date_marriage;
        $huswi->doc_marriage = $filedoc_m;
        $huswi->address = $request->address;
        $huswi->emp_id = $request->emp_id;
        $huswi->hw_status = $request->hw_status;
        $huswi->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນຜົວ-ເມຍລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຜົວ-ເມຍພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ
     */
    public function render() {
        $huswis = HusbandWife::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່-ນາມສະກຸນ</th>
              <th class="text-center">ວ/ດ/ປເກີດ</th>
              <th class="text-center">ຊົນເຜົ່າ</th>
              <th class="text-center">ອາຊີບ</th>
              <th class="text-center">ບ່ອນປະຈຳການ</th>
              <th class="text-center">ທີ່ຢູ່</th>
              <th class="text-center">ວ/ດ/ປສ້າງຄອບຄົວ</th>
              <th class="text-center">ເປັນຜົວ/ເມຍ</th>
              <th class="text-center">ສະຖານະ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($huswis as $huswi){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$huswi->hwname.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($huswi->date_b)).'</td>
              <td class="text-center">'.$huswi->ethicity.'</td>
              <td class="text-center">'.$huswi->career.'</td>
              <td class="text-center">'.$huswi->workplace.'</td>
              <td class="text-center">'.$huswi->address.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($huswi->date_marriage)).'</td>
              <td class="text-center">'.$huswi->emp->flname.'</td>
              <td class="text-center">'.$huswi->hw_status.'</td>
              <td class="text-center text-nowrap">
             
                <span><a href="/assets/doc/doc-marry/'.$huswi->doc_marriage.'" target="_blank" role="button" class="btn btn-sm btn-info" style="font-size: 12px;">
                  <i class="bi bi-files"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a data-bs-toggle="modal" href="#Edit_Husband_Wife_Modal" id="'.$huswi->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$huswi->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຜົວ-ເມຍພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຜົວ-ເມຍພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $huswi = HusbandWife::find($id);
        return response()->json(
          $huswi
        ); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຜົວ-ເມຍພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນຜົວ-ເມບພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
      $request->validate([
        'hwname' => 'required',
        'date_b' => 'required',
        'ethicity' => 'required',
        'career' => 'required',
        'workplace' => 'nullable',
        'num_marriage' => 'required',
        'date_marriage' => 'required',
        'address' => 'required',
        'emp_id' => 'required',
        'hw_status' => 'required',
        
    ]);

        $huswi = HusbandWife::find($request->huswi_id);
        if(!empty($request->doc_marriage))
        {
        unlink('assets/doc/doc-marry/'.$request->doc_marriage_hidden);
        $doc_m = $request->doc_m;
        $filedoc_m = time()."_".$doc_m->getClientOriginalName();
        $doc_m->move('assets/doc/doc-marry/',$filedoc_m);
        }else{
            $filedoc_m = $request->doc_marriage_hidden;
        }
        $huswi->hwname = $request->hwname;
        $huswi->date_b = $request->date_b;
        $huswi->ethicity = $request->ethicity;
        $huswi->career = $request->career;
        $huswi->workplace = $request->workplace;
        $huswi->num_marriage = $request->num_marriage;
        $huswi->date_marriage = $request->date_marriage;
        $huswi->doc_marriage = $filedoc_m;
        $huswi->address = $request->address;
        $huswi->emp_id = $request->emp_id;
        $huswi->hw_status = $request->hw_status;
        $huswi->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນຜົວ-ເມບພະນັກງານໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນຜົວ-ເມຍພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
    
        $huswi = HusbandWife::find($id);
        $doc_marry = public_path('assets/doc/doc-marry/'.$huswi->doc_marriage);
        if(file_exists($doc_marry)){
        unlink($doc_marry);
        } 
      $huswi->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນຜົວ-ເມຍພະນັກງານໃນຖານຂໍ້ມູນ
}

