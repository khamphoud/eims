<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
   public function login_page()
    {
        return view('auth.login');
    }
   public function login(Request $request)
    {

        $request->validate([
            'mail' => 'required',
            'password' => 'required'
        ]);
        if(Auth::attempt($request->only('mail','password'))){

            return redirect('/');
        }
        return redirect('login')->withError('ອີເມວ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ !');
    }


    public function profile(string $id){
        $emps = Employee::all();
        $user = User::find($id);
        return view('auth.profile', compact(['emps','user']));
    }
        /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'mail' => 'required',
            'password' => 'required',
        ]);

        $user = User::find($id);
        // $user->emp_id = $request->emp_id;
        $user->mail = $request->mail;
       
        if($request->password == null){
          $user->password = $request->passwordhd;
        }else{
          $user->password = $request->password;
        }
        // $user->role = $request->role;
        $user->tel = $request->tel;
        $user->update();
        return redirect()->back()->with('success', 'ອັບເດດຂໍ້ມູນຜູ້ໃຊ້ງານສຳເລັດ');
    }


    public function index()
    {
        $emps = Employee::all();
        $deps = Department::all();
        $totalemp = Employee::select('employees.*')->where('employees.emp_status','!=', 'ປົດປະຈຳການ')->get()->count();
        $femaleemp = Employee::select('employees.*')->where('employees.gender','!=', 'm')->get()->count();
        $em = Carbon::now()->format('m');
        $ey = Carbon::now()->format('Y');
        $deemp = Employee::where(['emp_status' => 'ປົດປະຈຳການ'])
        ->whereMonth('updated_at', $em)
        ->whereYear('updated_at', $ey)
        ->get()->count();
        $inemp = Employee::where(['emp_status' => 'ເຂົ້າໃໝ່'])
        ->whereMonth('updated_at', $em)
        ->whereYear('updated_at', $ey)
        ->get()->count();
        return view('index', compact(['emps','deps','totalemp','femaleemp','deemp','inemp']));
    }


    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect('login'); 
    }
}
