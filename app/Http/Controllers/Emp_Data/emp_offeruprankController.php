<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmpOfferuprank;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class emp_offeruprankController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ
     */
    public function index()
    {
        $emps = Employee::all();
        $ranks = Rank::all();
        return view('emp_data.emp_offeruprank.index', compact('emps', 'ranks'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ

     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'date_up_rank' => 'required',
            'date_offeruprank' => 'required',
            'performance' => 'required',
            'doc_offeruprank' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);

        if($request->hasFile('doc_offeruprank')){

          $doc_offeruprank = $request->file('doc_offeruprank');
          $filedoc_offeruprank = time().'_'.$doc_offeruprank->getClientOriginalName();
          $doc_offeruprank->move('assets/doc/doc-offeruprank/',$filedoc_offeruprank);
        }else{
          dd('error');
        }
        

        $empofur = new EmpOfferuprank;
        $empofur->date_up_rank = $request->date_up_rank;
        $empofur->date_offeruprank = $request->date_offeruprank;
        $empofur->performance = $request->performance;
        $empofur->doc_offeruprank = $filedoc_offeruprank;
        $empofur->rank_id = $request->rank_id;
        $empofur->emp_id = $request->emp_id;
        $empofur->save();

        

        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ໃນຕາຕະລາງ
     */
    public function render() {
        $empofurs = EmpOfferuprank::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ພະນັກງານ</th>
              <th class="text-center">ຊັ້ນ</th>
              <th class="text-center">ວ/ດ/ປເລື່ອນຊັ້ນລ່າສຸດ</th>
              <th class="text-center">ວ/ດ/ປສະເໜີເລື່ອນຊັ້ນ</th>
              <th class="text-center">ຜົນງານ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($empofurs as $empofur){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$empofur->emp->flname.'</td>
              <td class="text-center">'.$empofur->rank->rank_name.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($empofur->date_up_rank)).'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($empofur->date_offeruprank)).'</td>
              <td class="text-center">'.$empofur->performance.'</td>
              <td class="text-center">
                <span>
                <a href="/assets/doc/doc-offeruprank/'.$empofur->doc_offeruprank.'" target="_blank" role="button" class="btn btn-sm btn-info" style="font-size: 12px;"><i class="bi bi-files"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a data-bs-toggle="modal" href="#Edit_Empofur_Modal" id="'.$empofur->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$empofur->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງຢູ່ໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // ຟັງຊັນດຶງຂໍ້ມູນຊັ້ນຕາມໄອດີພະນັກງານມາສະແດງໃນຟອມເພີ່ມ-ແກ້ໄຂ
    public function getrank(string $id)
    {
        $data = Employee::select('employees.*','ranks.rank_name')
        ->join('ranks','ranks.id','=','employees.rank_id')->where('employees.id',$id)->first();
        return response()->json($data);
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຊັ້ນຕາມໄອດີພະນັກງານມາສະແດງໃນຟອມເພີ່ມ-ແກ້ໄຂ

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນໄປສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $empofur = EmpOfferuprank::find($id);
        return response()->json($empofur); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນໄປສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'date_up_rank' => 'required',
            'date_offeruprank' => 'required',
            'performance' => 'required',
            'rank_id' => 'required',
            'emp_id' => 'required'
            
        ]);


        $empofur = EmpOfferuprank::find($request->empofur_id);
        if(!empty($request->doc_offeruprank))
        {
        unlink('assets/doc/doc-offeruprank/'.$request->doc_offeruprank_hidden);
        $doc_offeruprank = $request->doc_offeruprank;
        $filedoc_offeruprank = time()."_".$doc_offeruprank->getClientOriginalName();
        $doc_offeruprank->move('assets/doc/doc-offeruprank/',$filedoc_offeruprank);
        }else{
            $filedoc_offeruprank = $request->doc_offeruprank_hidden;
        }
        $empofur->date_up_rank = $request->date_up_rank;
        $empofur->date_offeruprank = $request->date_offeruprank;
        $empofur->performance = $request->performance;
        $empofur->doc_offeruprank = $filedoc_offeruprank;
        $empofur->rank_id = $request->rank_id;
        $empofur->emp_id = $request->emp_id;
        $empofur->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
    
        $empofur = EmpOfferuprank::find($id);
        $doc_offeruprank = public_path('assets/doc/doc-offeruprank/'.$empofur->doc_offeruprank);
        if(file_exists($doc_offeruprank)){
        unlink($doc_offeruprank);
        } 
      $empofur->delete();
    }
    // ຈົໍບຟັງຊັນລົບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໃນຖານຂໍ້ມູນ
}
