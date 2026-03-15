<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use App\Models\Rank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class rankController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຊັ້ນ
     */
    public function index()
    {
      if(Auth::user()->role != 'admin'){
        if(Auth::user()->role != 'director'){
            return redirect('/');
        }
    }
        return view('basic_data.ranks.index');
    }

    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຊັ້ນ
   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນຊັ້ນລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'num_rank' => 'required',
            'rank_name' => 'required',
            'level_rank' => 'required',
            'short_name' => 'required'
        ]);

        $rank = new Rank;
        $rank->num_rank = $request->num_rank;
        $rank->rank_name = $request->rank_name;
        $rank->level_rank = $request->level_rank;
        $rank->short_name = $request->short_name;
        $rank->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນຊັ້ນລົງໃນຖານຂໍ້ມູນ


    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ
     */
    public function render() {
        $ranks = Rank::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table text-nowrap w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ເລກລຳດັບຊັ້ນ</th>
              <th class="text-center">ຂັ້ນ</th>
              <th class="text-center">ຊື່ຊັ້ນ</th>
              <th class="text-center">ຊື່ຫຍໍ້</th>';
              if(Auth::user()->role == "admin"){

                $output.='<th class="text-center">ຈັດການ</th>';
              }
            $output.='</tr>
          </thead>
          <tbody>';
          foreach($ranks as $r){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$r->num_rank.'</td>
              <td class="text-center">'.$r->level_rank.'</td>
              <td class="text-center">'.$r->rank_name.'</td>
              <td class="text-center">'.$r->short_name.'</td>';
              if(Auth::user()->role == "admin"){
              $output.='<td class="text-center">
                <span><a data-bs-toggle="modal" href="#Edit_Rank_Modal" id="'.$r->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                </span>
                <span><a href="#" id="'.$r->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                    <i class="bi bi-trash"></i></a>
                </span>
              </td>';
              }
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
    $rank = Rank::find($id);
    return response()->json($rank); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນມາສະແດງໃນຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'num_rank' => 'required',
            'rank_name' => 'required',
            'level_rank' => 'required',
            'short_name' => 'required'
        ]);

        $rank = Rank::find($request->rank_id);
        $rank->num_rank = $request->num_rank;
        $rank->rank_name = $request->rank_name;
        $rank->level_rank = $request->level_rank;
        $rank->short_name = $request->short_name;
        $rank->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນຊັ້ນສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນຊັ້ນໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        $rank = Rank::find($id);
        $rank->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນໃນຖານຂໍ້ມູນ
}
