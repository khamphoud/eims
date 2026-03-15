<?php

namespace App\Http\Controllers\Emp_Data;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PositionLat;
use App\Models\PositionPhuk;
use App\Models\Rank;
use App\Models\Unit;
use App\Models\EmployeePositionLat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class employeeController extends Controller
{
    /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະນັກງານ
     */
    public function index()
    {

      // dd(EmployeePositionLat::get());
        // $emp = Employee::all();
       
        
        return view('emp_data.employees.index');
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຂໍ້ມູນພະນັກງານ

   /**
     * ຟັງຊັນສະແດງໜ້າຕ່າງຟອມເພີ່ມ
     */
    public function create()
    {

        if(Auth::user()->role != 'admin'){
          return redirect('/');
        }
        $ranks = Rank::all();
        $deps = Department::all();
        $units = Unit::all();
        $pops = PositionPhuk::all();
        $pols = PositionLat::all();
        return view('emp_data.employees.create',compact(['ranks','deps','units','pops','pols']));
    }
    // ຈົບຟັງຊັນສະແດງໜ້າຕ່າງຟອມເພີ່ມ

    /**
     * ຟັງຊັນເພີ່ມຂໍ້ມູນພະນັກງານລົງໃນຖານຂໍ້ມູນ
     */
    public function store(Request $request)
    {
        $request->validate([
            'flname' => 'required',
            'rank_id' => 'required',
            'ethnicity' => 'required',
            'date_B' => 'required',
            'date_R' => 'required',
            'date_P' => 'required',
            'date_S' => 'nullable',
            'date_up_rank' => 'required',
            'num_up_rank' => 'required',
            'dep_id' => 'required',
            'unit_id' => 'required',
            'pop_id' => 'required',
            'foreign_language' => 'nullable',
            'rank_theory' => 'nullable',
            'rank_culture' => 'required',
            'subject_name' => 'nullable',
            'edu_rank' => 'nullable',
            'school_name' => 'nullable',
            'date_backup' => 'nullable',
            'date_perfect' => 'nullable',
            'date_Y' => 'required',
            'date_W' => 'nullable',
            'status' => 'required',
            'B_village' => 'required',
            'B_district' => 'required',
            'B_province' => 'required',
            'C_village' => 'required',
            'C_district' => 'required',
            'C_province' => 'required',
            'image' => 'required',
            'CV' => 'required',
            'emp_status' => 'required',
            'pol_id' => 'required|array',
            'gender' => 'required'
        ]);

        if($request->hasFile('image')){

          $image = $request->file('image');
          $fileimage = time().'_'.$image->getClientOriginalName();
          $image->move('assets/img/',$fileimage);
        }else{
          dd('error');
        }
        if($request->hasFile('CV')){

          $CV = $request->file('CV');
          $fileCV = time().'_'.$CV->getClientOriginalName();
          $CV->move('assets/doc/doc-emp/',$fileCV);
        }else{
          dd('error');
        }
        

        $emp = new Employee;
        $emp->flname = $request->flname;
        $emp->rank_id = $request->rank_id;
        $emp->ethnicity = $request->ethnicity;
        $emp->date_B = $request->date_B;
        $emp->date_R = $request->date_R;
        $emp->date_P = $request->date_P;
        $emp->date_S = $request->date_S;
        $emp->date_up_rank = $request->date_up_rank;
        $emp->num_up_rank = $request->num_up_rank;
        $emp->dep_id = $request->dep_id;
        $emp->unit_id = $request->unit_id;
        $emp->pop_id = $request->pop_id;
        $emp->foreign_language = $request->foreign_language;
        $emp->rank_theory = $request->rank_theory;
        $emp->rank_culture = $request->rank_culture;
        $emp->subject_name = $request->subject_name;
        $emp->edu_rank = $request->edu_rank;
        $emp->school_name = $request->school_name;
        $emp->date_backup = $request->date_backup;
        $emp->date_perfect = $request->date_perfect;
        $emp->date_Y = $request->date_Y;
        $emp->date_W = $request->date_W;
        $emp->status = $request->status;
        $emp->B_village = $request->B_village;
        $emp->B_district = $request->B_district;
        $emp->B_province = $request->B_province;
        $emp->C_village = $request->C_village;
        $emp->C_district = $request->C_district;
        $emp->C_province = $request->C_province;
        $emp->image = $fileimage;
        $emp->CV = $fileCV;
        $emp->emp_status = $request->emp_status;
        $emp->gender = $request->gender;
        $emp->save();
        $emp->pols()->attach($request->pol_id);
        // return response()->json([
        //     'status' => 200,
        //     'msg' => 'ເພີ່ມຂໍ້ມູນພະນັກງານສຳເລັດ'
        // ]); 
        return redirect('/emp/index')->with('success', 'ເພີ່ມຂໍ້ມູນພະນັກງານສຳເລັດ');
    }
    // ຈົບຟັງຊັນເພີ່ມຂໍ້ມູນພະນັກງານລົງໃນຖານຂໍ້ມູນ



    // ຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານອອກມາຕາມໄອດີພະແນກເພື່ອໄປສະແດງຢູ່ຟອມເພີ່ມ ແລະ ຟອມແກ້ໄຂ
    public function getunit(string $dep_id){
        $units = Unit::where('dep_id',$dep_id)->get();
        return response()->json($units);
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານອອກມາຕາມໄອດີພະແນກເພື່ອໄປສະແດງຢູ່ຟອມເພີ່ມ ແລະ ຟອມແກ້ໄຂ

    
    /**
     * ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ
     */
    public function render() {
        $emps = Employee::all();
        $i = 1;
        $output = '';
        $output .=' 
        <table id="datatable" class="table w-100 table-bordered border border-dark" style="font-size: 12px;">
          <thead>
            <tr>
              <th class="text-center">ລ/ດ</th>
              <th class="text-center">ຮູບ</th>
              <th class="text-center">ຊື່ພະນັກງານ</th>
              <th class="text-center">ຊັ້ນ</th>
              <th class="text-center">ວ/ດ/ປເກີດ</th>
              <th class="text-center">ວ/ດ/ປເຂົ້າຕຳຫຼວດ</th>
              <th class="text-center">ສັງກັດພະແນກ</th>
              <th class="text-center">ໜ່ວຍງານ</th>
              <th class="text-center">ຕຳແໜ່ງພັກ</th>
              <th class="text-center">ຕຳແໜ່ງລັດ</th>
              <th class="text-center">ຈັດການ</th>
            </tr>
          </thead>
          <tbody>';
          foreach($emps as $emp){
            $output .='<tr>
              <td class="text-center">'.$i++.'</td>
              <td class="text-center"><img src="/assets/img/'.$emp->image.'" alt="img" class="w-100  rounded" width="40px" height="60px"></td>
              <td class="text-center">'.$emp->flname.'</td>
              <td class="text-center">'.$emp->rank->rank_name.'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($emp->date_B)).'</td>
              <td class="text-center">'.date('d-m-Y', strtotime($emp->date_P)).'</td>
              <td class="text-center">'.$emp->dep->dep_name.'</td>
              <td class="text-center">'.$emp->unit->unit_name.'</td>
               <td class="text-center">'.$emp->pop->pop_name.'</td>
             <td class="text-center">';
              foreach($emp->pols as $pol){
                $output .='<h6><span class="badge bg-warning text-dark">'.$pol->pol_name.'</span></h6>';
              }
              $output .='</td>
              <td class="text-center text-nowrap">
              <span><a data-bs-toggle="modal" href="#Show_Employee_Modal" id="'.$emp->id.'" role="button" class="btn btn-info btn-sm showing" style="font-size: 12px;">
                  <i class="bi bi-eye"></i></a>
                </span>';
                if(Auth::user()->role == "admin"){

                  $output.='<span><a href="'.route("edit-emp","$emp->id").'" role="button" class="btn btn-warning btn-sm" style="font-size: 12px;">
                  <i class="bi bi-pencil-square"></i></a>
                  </span>
                  <span><a href="#" id="'.$emp->id.'" class="btn btn-danger btn-sm delete" style="font-size: 12px;">
                  <i class="bi bi-trash"></i></a>
                  </span>';
                }
              $output.='</td>
              
            </tr>';
          }
          $output .='</tbody></table>';
          echo $output;
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ຕາຕະລາງ

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານດ້ວຍໄອດີຈາກຖານຂໍ້ມູນໄປສະແດງຢູ່ໜ້າລາຍລະອຽດຂໍ້ມູນພະນັກງານ
     */
    public function show(string $id)
    {
        $data = Employee::select('employees.*','departments.dep_name','units.unit_name','position_phuks.pop_name','ranks.rank_name')
        ->join('departments','employees.dep_id','=','departments.id')
        ->join('units','employees.unit_id','=','units.id')
        ->join('position_phuks','employees.pop_id','=','position_phuks.id')
        ->join('ranks','employees.rank_id','=','ranks.id')
        ->where('employees.id',$id)
        ->first();
        $pols = EmployeePositionLat::select('employee_position_lat.*','position_lats.pol_name' )->join('position_lats','position_lats.id','=','employee_position_lat.position_lat_id')->get();
        // dd($data);
        return response()->json(['data'=>$data, 'pols'=>$pols]);
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານດ້ວຍໄອດີຈາກຖານຂໍ້ມູນໄປສະແດງຢູ່ໜ້າລາຍລະອຽດຂໍ້ມູນພະນັກງານ

    /**
     * ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ໜ້າຕ່າງຟອມແກ້ໄຂ
     */
    public function edit(string $id)
    {
      if(Auth::user()->role != "admin"){
        return redirect('/');
      }
        $ranks = Rank::all();
        $emp = Employee::with('pols')->find($id);
        $deps = Department::all();
        $units = Unit::where('dep_id',$emp['dep_id'])->get();
        $pops = PositionPhuk::all();
        $pols = PositionLat::all();
        return view('emp_data.employees.edit', compact(['ranks','emp','deps','units','pops','pols']));
        // return response()->json(['emp'=>$emp, 'deps'=>$deps, 'units'=>$units, 'pols'=>$pols]); 
    }
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຈາກຖານຂໍ້ມູນມາສະແດງຢູ່ໜ້າຕ່າງຟອມແກ້ໄຂ

    /**
     * ຟັງຊັນອັບເດດຂໍ້ມູນພະນັກງານໃນຖານຖານຂໍ້ມູນ
     */
    public function update(Request $request , string $id)
    {
        $request->validate([
          'flname' => 'required',
          'rank_id' => 'required',
          'ethnicity' => 'required',
          'date_B' => 'required',
          'date_R' => 'required',
          'date_P' => 'required',
          'date_S' => 'nullable',
          'date_up_rank' => 'required',
          'num_up_rank' => 'required',
          'dep_id' => 'required',
          'unit_id' => 'required',
          'pop_id' => 'required',
          'foreign_language' => 'nullable',
          'rank_theory' => 'nullable',
          'rank_culture' => 'required',
          'subject_name' => 'nullable',
          'edu_rank' => 'nullable',
          'school_name' => 'nullable',
          'date_backup' => 'nullable',
          'date_perfect' => 'nullable',
          'date_Y' => 'required',
          'date_W' => 'nullable',
          'status' => 'required',
          'B_village' => 'required',
          'B_district' => 'required',
          'B_province' => 'required',
          'C_village' => 'required',
          'C_district' => 'required',
          'C_province' => 'required',
          'emp_status' => 'required',
          'pol_id' => 'required|array',
          'gender' => 'required'
        ]);

        $emp = Employee::find($id);
        if(!empty($request->image))
        {
        unlink('assets/img/'.$request->image_hidden);
        $image = $request->image;
        $fileimage = time()."_".$image->getClientOriginalName();
        $image->move('assets/img/',$fileimage);
        }else{
            $fileimage = $request->image_hidden;
        }

        if(!empty($request->CV))
        {
        unlink('assets/doc/doc-emp/'.$request->CV_hidden);
        $CV = $request->CV;
        $fileCV = time()."_".$CV->getClientOriginalName();
        $CV->move('assets/doc/doc-emp/',$fileCV);
        }else{
            $fileCV = $request->CV_hidden;
        }
        $emp->flname = $request->flname;
        $emp->rank_id = $request->rank_id;
        $emp->ethnicity = $request->ethnicity;
        $emp->date_B = $request->date_B;
        $emp->date_R = $request->date_R;
        $emp->date_P = $request->date_P;
        $emp->date_S = $request->date_S;
        $emp->date_up_rank = $request->date_up_rank;
        $emp->num_up_rank = $request->num_up_rank;
        $emp->dep_id = $request->dep_id;
        $emp->unit_id = $request->unit_id;
        $emp->pop_id = $request->pop_id;
        $emp->foreign_language = $request->foreign_language;
        $emp->rank_theory = $request->rank_theory;
        $emp->rank_culture = $request->rank_culture;
        $emp->subject_name = $request->subject_name;
        $emp->edu_rank = $request->edu_rank;
        $emp->school_name = $request->school_name;
        $emp->date_backup = $request->date_backup;
        $emp->date_perfect = $request->date_perfect;
        $emp->date_Y = $request->date_Y;
        $emp->date_W = $request->date_W;
        $emp->status = $request->status;
        $emp->B_village = $request->B_village;
        $emp->B_district = $request->B_district;
        $emp->B_province = $request->B_province;
        $emp->C_village = $request->C_village;
        $emp->C_district = $request->C_district;
        $emp->C_province = $request->C_province;
        $emp->image = $fileimage;
        $emp->CV = $fileCV;
        $emp->emp_status = $request->emp_status;
        $emp->gender = $request->gender;
        $emp->update();
        $emp->pols()->sync($request->pol_id);
        // return response()->json([
        //     'status' => 200,
        //     'msg' => 'ອັບເດດຂໍ້ມູນພະນັກງານສຳເລັດ'
        // ]); 
        return redirect('/emp/index')->with('success', 'ອັບເດດຂໍ້ມູນພະນັກງານສຳເລັດ');
    }
    // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນພະນັກງານໃນຖານຖານຂໍ້ມູນ

    /**
     * ຟັງຊັນລົບຂໍ້ມູນພະນັກງານໃນຖານຂໍ້ມູນ
     */
    public function destroy(string $id)
    {
        $emp = Employee::find($id);
        $image = public_path('assets/img/'.$emp->image);
        if(file_exists($image)){
        unlink($image);
        } 
        $cv = public_path('assets/doc/doc-emp/'.$emp->CV);
        if(file_exists($cv)){
        unlink($cv);
        } 
        $emp->pols()->detach();
        $emp->delete();
    }
    // ຈົບຟັງຊັນລົບຂໍ້ມູນພະນັກງານໃນຖານຂໍ້ມູນ
}
