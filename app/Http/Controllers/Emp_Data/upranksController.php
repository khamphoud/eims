<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\EmpOfferuprank;
use App\Models\Employee;
use App\Models\Rank;
use App\Models\Uprank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class upranksController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງການເລື່ອນຊັ້ນ
     */
    public function index()
    {
        $emps = Employee::all();
        $ranks = Rank::all();
        return view('emp_data.upranks.index', compact('emps', 'ranks'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງການເລື່ອນຊັ້ນ

     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'num_uprank' => 'required',
            'date_uprank' => 'required',
            'sign_certifier' => 'required',
            'doc_certified' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);

        if($request->hasFile('doc_certified')){

          $doc_certified = $request->file('doc_certified');
          $filedoc_certified = time().'_'.$doc_certified->getClientOriginalName();
          $doc_certified->move('assets/doc/doc-uprank/',$filedoc_certified);
        }else{
          dd('error');
        }
        

        $uprank = new Uprank;
        $uprank->num_uprank = $request->num_uprank;
        $uprank->date_uprank = $request->date_uprank;
        $uprank->sign_certifier = $request->sign_certifier;
        $uprank->doc_certified = $filedoc_certified;
        $uprank->rank_id = $request->rank_id;
        $uprank->emp_id = $request->emp_id;
        $uprank->save();

        $offers = EmpOfferuprank::where('emp_id',$request->emp_id)->update(['r_status'=>1]);

        $emp = Employee::find($request->emp_id);
        $emp->rank_id = $request->rank_id;
        $emp->num_up_rank = $request->num_uprank;
        $emp->date_up_rank = $request->date_uprank;
        $emp->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນການເລື່ອນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ

    
    /**
     * ຈົບຟັງຊັນດຶງຂໍ້ມູນການເລື່ອນຊັ້ນຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ
     */
    public function render() {
        $upranks = Uprank::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ພະນັກງານ</th>
              <th class="text-center">ຊັ້ນ</th>
              <th class="text-center">ເລກທີ</th>
              <th class="text-center">ວ/ດ/ປເລື່ອນຊັ້ນ</th>
              <th class="text-center">ຜູ້ເຊັນອະນຸມັດ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($upranks as $uprank){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$uprank->emp->flname.'</td>
              <td class="text-center">'.$uprank->rank->rank_name.'</td>
              <td class="text-center">'.$uprank->num_uprank.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($uprank->date_uprank)).'</td>
              <td class="text-center">'.$uprank->sign_certifier.'</td>
              <td class="text-center">
             
                <span><a href="/assets/doc/doc-uprank/'.$uprank->doc_certified.'" target="_blank" role="button" class="btn btn-info btn-sm" style="font-size: 12px;">
                  <i class="bi bi-files"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a data-bs-toggle="modal" href="#Edit_Uprank_Modal" id="'.$uprank->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$uprank->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນການເລື່ອນຊັ້ນຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $uprank = Uprank::find($id);
        return response()->json(
          $uprank
        ); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'num_uprank' => 'required',
            'date_uprank' => 'required',
            'sign_certifier' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);


        $uprank = Uprank::find($request->uprank_id);
        if(!empty($request->doc_certified))
        {
        unlink('assets/doc/doc-uprank/'.$request->doc_certified_hidden);
        $doc_certified = $request->doc_certified;
        $filedoc_certified = time()."_".$doc_certified->getClientOriginalName();
        $doc_certified->move('assets/doc/doc-uprank/',$filedoc_certified);
        }else{
            $filedoc_certified = $request->doc_certified_hidden;
        }
        $uprank->num_uprank = $request->num_uprank;
        $uprank->date_uprank = $request->date_uprank;
        $uprank->sign_certifier = $request->sign_certifier;
        $uprank->doc_certified = $filedoc_certified;
        $uprank->rank_id = $request->rank_id;
        $uprank->emp_id = $request->emp_id;
        $uprank->update();

        $offers = EmpOfferuprank::where('emp_id',$request->emp_id)->update(['r_status'=>1]);

        $emp = Employee::find($request->emp_id);
        $emp->rank_id = $request->rank_id;
        $emp->num_up_rank = $request->num_uprank;
        $emp->date_up_rank = $request->date_uprank;
        $emp->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນການເລື່ອນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
    
        $uprank = Uprank::find($id);
        $doc_certified = public_path('assets/doc/doc-uprank/'.$uprank->doc_certified);
        if(file_exists($doc_certified)){
        unlink($doc_certified);
        } 
      $uprank->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນການເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
}
