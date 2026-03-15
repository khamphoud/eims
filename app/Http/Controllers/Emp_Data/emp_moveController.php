<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmpMove;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class emp_moveController extends Controller
{
        /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງການຍົກຍ້າຍພະນັກງານ
     */
    public function index()
    {
        $emps = Employee::all();
        $ranks = Rank::all();
        $deps = Department::all();
        return view('emp_data.emp_move.index', compact('emps', 'ranks', 'deps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງການຍົກຍ້າຍພະນັກງານ

     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນການຍົກຍ້າຍພະນັກງານລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'from_dep' => 'required',
            'to_dep' => 'required',
            'doc_move' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);

        if($request->hasFile('doc_move')){

          $doc_move = $request->file('doc_move');
          $filedoc_move = time().'_'.$doc_move->getClientOriginalName();
          $doc_move->move('assets/doc/doc-move/',$filedoc_move);
        }else{
          dd('error');
        }
        

        $empmove = new EmpMove;
        $empmove->from_dep = $request->from_dep;
        $empmove->to_dep = $request->to_dep;
        $empmove->doc_move = $filedoc_move;
        $empmove->rank_id = $request->rank_id;
        $empmove->emp_id = $request->emp_id;
        $empmove->save();

        $emp = Employee::find($request->emp_id);
        $emp->dep_id = $request->to_dep;
        $emp->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນການຍົກຍ້າຍພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນການຍົກຍ້າຍພະນັກງານລົງໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນໃາສະແດງຢູ່ໃນຕາຕະລາງ
     */
    public function render() {
        $empmoves = EmpMove::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ພະນັກງານ</th>
              <th class="text-center">ຊັ້ນ</th>
              <th class="text-center">ຈາກພະແນກ</th>
              <th class="text-center">ໄປພະແນກ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($empmoves as $empmove){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$empmove->emp->flname.'</td>
              <td class="text-center">'.$empmove->rank->rank_name.'</td>
              <td class="text-center">'.$empmove->olddep->dep_name.'</td>
              <td class="text-center">'.$empmove->newdep->dep_name.'</td>
              <td class="text-center">
                <span>
                <a href="/assets/doc/doc-move/'.$empmove->doc_move.'" target="_blank" role="button" class="btn btn-info btn-sm" style="font-size: 12px;"><i class="bi bi-files"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a data-bs-toggle="modal" href="#Edit_Empmove_Modal" id="'.$empmove->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$empmove->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນໃາສະແດງຢູ່ໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // ຟັງຊັນດຶງຂໍ້ມູນພະແນກຕາມໄອດີພະນັກງານໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມເພີ່ມ-ແກ້ໄຂ
    public function getdep(string $id)
    {
        $data = Employee::select('employees.*', 'ranks.rank_name','departments.dep_name')
        ->join('ranks', 'ranks.id','=','employees.rank_id')
        ->join('departments', 'departments.id','=','employees.dep_id')->where('employees.id',$id)->first();
        return response()->json($data);
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະແນກຕາມໄອດີພະນັກງານໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມເພີ່ມ-ແກ້ໄຂ

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນໄປສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $empmove = EmpMove::find($id);
        return response()->json(
          $empmove
        ); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນໄປສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'from_dep' => 'required',
            'to_dep' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);


        $empmove = EmpMove::find($request->empmove_id);
        if(!empty($request->doc_move))
        {
        unlink('assets/doc/doc-offeruprank/'.$request->doc_move_hidden);
        $doc_move = $request->doc_move;
        $filedoc_move = time()."_".$doc_move->getClientOriginalName();
        $doc_move->move('assets/doc/doc-move/',$filedoc_move);
        }else{
            $filedoc_move = $request->doc_move_hidden;
        }
        $empmove->from_dep = $request->from_dep;
        $empmove->to_dep = $request->to_dep;
        $empmove->doc_move = $filedoc_move;
        $empmove->rank_id = $request->rank_id;
        $empmove->emp_id = $request->emp_id;
        $empmove->update();

        $emp = Employee::find($request->emp_id);
        $emp->dep_id = $request->to_dep;
        $emp->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນການຍົກຍ້າຍພະນັກງານສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
    
        $empmove = EmpMove::find($id);
        $doc_move = public_path('assets/doc/doc-move/'.$empmove->doc_move);
        if(file_exists($doc_move)){
        unlink($doc_move);
        } 
      $empmove->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໃນຖານຂໍ້ມູນ
}
