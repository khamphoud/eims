<?php

namespace App\Http\Controllers\Basic_Data;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class userController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຜູ້ໃຊ້ງານ
     */
    public function index()
    {

      if(Auth::user()->role != 'admin'){
        if(Auth::user()->role != 'director'){
            return redirect('/');
        }
    }
        $emps = Employee::all();
        return view('basic_data.users.index', compact('emps'));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນຜູ້ໃຊ້ງານ



  /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'emp_id' => 'required',
            'mail' => 'required',
            'password' => 'required',
            'role' => 'required',
            'tel' => 'required'
        ]);

        $user = new User;
        $user->emp_id = $request->emp_id;
        $user->mail = $request->mail;
        $user->password = $request->password;
        $user->role = $request->role;
        $user->tel = $request->tel;
        $user->save();
        return response()->json([
            'status' => 200,
            'msg' => 'ເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ


    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບຈາກຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ
     */
    public function render() {
        $users = User::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຊື່ພະນັກງານ</th>
              <th class="text-center">ອີເມວຜູ້ໃຊ້ງານ</th>
              <th class="text-center">ສິດຜູ້ໃຊ້ງານ</th>
              <th class="text-center">ເບີໂທຜູ້ໃຊ້ງານ</th>';
              if(Auth::user()->role == "admin"){

                $output.='<th class="text-center">ຈັດການ</th>';
              }
            $output.='</tr>
          </thead>
          <tbody>';
          foreach($users as $user){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center">'.$user->emp->flname.'</td>
              <td class="text-center">'.$user->mail.'</td>
              <td class="text-center">'.$user->role.'</td>
              <td class="text-center">'.$user->tel.'</td>';
              if(Auth::user()->role == "admin"){

                $output.='<td class="text-center">
                <span><a data-bs-toggle="modal" href="#Edit_User_Modal" id="'.$user->id.'" role="button" class="btn btn-warning btn-sm edit" style="font-size: 12px;">
                <i class="bi bi-pencil-square"></i></a>
                </span>
                <span><a href="#" id="'.$user->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                <i class="bi bi-trash"></i></a>
                </span>
                </td>';
              }
              
            $output.='</tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບຈາກຖານຂໍ້ມູນມາສະແດງໃນຕາຕະລາງ

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບມາສະແດງຢູ່ຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
        $user = User::find($id);
        return response()->json($user); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບມາສະແດງຢູ່ຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັດເດດຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ
     */
    public function update(Request $request)
    {
        $request->validate([
            'emp_id' => 'required',
            'mail' => 'required',
            'password' => 'required',
            'role' => 'required',
            'tel' => 'required'
        ]);

        $user = User::find($request->user_id);
        $user->emp_id = $request->emp_id;
        $user->mail = $request->mail;
       
        if($request->password == null){
          $user->password = $request->passwordhd;
        }else{
          $user->password = $request->password;
        }
        $user->role = $request->role;
        $user->tel = $request->tel;
        $user->update();
        return response()->json([
            'status' => 200,
            'msg' => 'ອັບເດດຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບສຳເລັດ'
        ]); 
    }
    // ຈົບຟັງຊັນອັດເດດຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໃນຖານຂໍ້ມູນ
}
