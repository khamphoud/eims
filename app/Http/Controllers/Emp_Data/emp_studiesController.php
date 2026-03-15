<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmpStudy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class emp_studiesController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະນັກງານໄປຮຽນ
     */
    public function index()
    {
        $emps = Employee::all();
        return view('emp_data.emp_studies.index', compact('emps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະນັກງານໄປຮຽນ

   /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນພະນັກງານໄປຮຽນລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'num_send' => 'required',
            'date_send' => 'required',
            'major' => 'required',
            'school_year' => 'required',
            'level_edu' => 'required',
            'system_edu' => 'required',
            'status_edu' => 'required',
            'scholarship' => 'required',
            'country' => 'required',
            'place_study' => 'required',
            'doc_send' => 'required',
            'emp_id' => 'required'
            
        ]);

        if($request->hasFile('doc_send')){

          $doc_send = $request->file('doc_send');
          $filedoc_send = time().'_'.$doc_send->getClientOriginalName();
          $doc_send->move('assets/doc/doc-study/',$filedoc_send);
        }else{
          dd('error');
        }
        

        $empstud = new EmpStudy;
        $empstud->num_send = $request->num_send;
        $empstud->date_send = $request->date_send;
        $empstud->major = $request->major;
        $empstud->school_year = $request->school_year;
        $empstud->level_edu = $request->level_edu;
        $empstud->system_edu = $request->system_edu;
        $empstud->status_edu = $request->status_edu;
        $empstud->scholarship = $request->scholarship;
        $empstud->country = $request->country;
        $empstud->place_study = $request->place_study;
        $empstud->doc_send = $filedoc_send;
        $empstud->emp_id = $request->emp_id;
        $empstud->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນພະນັກງານໄປຮຽນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນພະນັກງານໄປຮຽນລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ໃນຕາຕະລາງ
     */
    public function render() {
        $empstuds = EmpStudy::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່-ນາມສະກຸນ</th>
              <th class="text-center">ວ/ດ/ປສົ່ງ</th>
              <th class="text-center">ເລກທີສົ່ງ</th>
              <th class="text-center">ສາຂາວິຊາຮຽນ</th>
              <th class="text-center">ໄລຍະເວລາ</th>
              <th class="text-center">ລະດັບ</th>
              <th class="text-center">ລະບົບ</th>
              <th class="text-center">ສະຖານະ</th>
              <th class="text-center">ທຶນ</th>
              <th class="text-center">ປະເທດ</th>
              <th class="text-center">ຊື່ໂຮງຮຽນ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($empstuds as $empstud){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$empstud->emp->flname.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($empstud->date_send)).'</td>
              <td class="text-center">'.$empstud->num_send.'</td>
              <td class="text-center">'.$empstud->major.'</td>
              <td class="text-center">'.$empstud->school_year.'</td>
              <td class="text-center">'.$empstud->level_edu.'</td>
              <td class="text-center">'.$empstud->system_edu.'</td>
              <td class="text-center">';
              if($empstud->status_edu == "ສຳເລັດການສຶກສາ"){
                $output .= '<span class="badge bg-success">'.$empstud->status_edu.'</span>';
              }else{
              $output .= '<span class="badge bg-warning text-dark">'.$empstud->status_edu.'</span>';
              }
              $output .='</td>
              <td class="text-center">'.$empstud->scholarship.'</td>
              <td class="text-center">'.$empstud->country.'</td>
              <td class="text-center">'.$empstud->place_study.'</td>
              <td class="text-center">
                <span><a href="/assets/doc/doc-study/'.$empstud->doc_send.'" target="_blank" role="button" class="btn btn-info btn-sm" style="font-size: 12px;">
                  <i class="bi bi-files"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a data-bs-toggle="modal" href="#Edit_EmpStudy_Modal" id="'.$empstud->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$empstud->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້
     */
    public function edit(string $id)
    {
        $empstud = EmpStudy::find($id);
        return response()->json(
          $empstud
        ); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
      $request->validate([
            'num_send' => 'required',
            'date_send' => 'required',
            'major' => 'required',
            'school_year' => 'required',
            'level_edu' => 'required',
            'system_edu' => 'required',
            'status_edu' => 'required',
            'scholarship' => 'required',
            'country' => 'required',
            'place_study' => 'required',
            'emp_id' => 'required'
            
        ]);

        $empstud = EmpStudy::find($request->empstud_id);
        if(!empty($request->doc_send))
        {
        unlink('assets/doc/doc-study/'.$request->doc_send_hidden);
        $doc_send = $request->doc_send;
        $filedoc_send = time()."_".$doc_send->getClientOriginalName();
        $doc_send->move('assets/doc/doc-study/',$filedoc_send);
        }else{
            $filedoc_send = $request->doc_send_hidden;
        }
        $empstud->num_send = $request->num_send;
        $empstud->date_send = $request->date_send;
        $empstud->major = $request->major;
        $empstud->school_year = $request->school_year;
        $empstud->level_edu = $request->level_edu;
        $empstud->system_edu = $request->system_edu;
        $empstud->status_edu = $request->status_edu;
        $empstud->scholarship = $request->scholarship;
        $empstud->country = $request->country;
        $empstud->place_study = $request->place_study;
        $empstud->doc_send = $filedoc_send;
        $empstud->emp_id = $request->emp_id;
        $empstud->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນພະນັກງານໄປຮຽນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
    
        $empstud = EmpStudy::find($id);
        $doc_send = public_path('assets/doc/doc-study/'.$empstud->doc_send);
        if(file_exists($doc_send)){
        unlink($doc_send);
        } 
      $empstud->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນພະນັກງານໄປຮຽນໃນຖານຂໍ້ມູນ
}
