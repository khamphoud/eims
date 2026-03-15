<?php

use App\Http\Controllers\Report\empdataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Basic_Data\departmentController;
use App\Http\Controllers\Basic_Data\unitController;
use App\Http\Controllers\Basic_Data\rankController;
use App\Http\Controllers\Basic_Data\pophukController;
use App\Http\Controllers\Basic_Data\polatController;
use App\Http\Controllers\Basic_Data\userController;
use App\Http\Controllers\Emp_Data\employeeController;
use App\Http\Controllers\Emp_Data\childrenController;
use App\Http\Controllers\Emp_Data\husband_wifeController;
use App\Http\Controllers\Emp_Data\emp_studiesController;
use App\Http\Controllers\Emp_Data\upranksController;
use App\Http\Controllers\Emp_Data\emp_offeruprankController;
use App\Http\Controllers\Emp_Data\emp_moveController;
use App\Http\Controllers\Report\sathitiController;
use App\Http\Controllers\Report\empstudyController;
use App\Http\Controllers\Report\empreadyofferController;
use App\Http\Controllers\Report\empofferController;
use App\Http\Controllers\Report\uprankController;
use App\Http\Controllers\Report\notuprankController;
use App\Http\Controllers\Report\moveController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::group(['middleware'=>'guest'], function(){
    Route::get('login', [AuthController::class, 'login_page'])->name('login');  
    Route::post('login', [AuthController::class, 'login'])->name('login');
});


Route::group(['middleware'=>'auth','role:admin'], function(){
    Route::get('/', [AuthController::class, 'index'])->name('index');
    Route::get('/profile/{id}', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile/update/{id}', [AuthController::class, 'update'])->name('update-profile');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dep/index', [departmentController::class, 'index'])->name('index-dep');
Route::post('/dep/store', [departmentController::class, 'store'])->name('store-dep');
Route::get('/dep/render', [departmentController::class, 'render'])->name('render-dep');
Route::get('/dep/edit/{id}', [departmentController::class, 'edit'])->name('edit-dep');
Route::post('/dep/update', [departmentController::class, 'update'])->name('update-dep');
Route::post('/dep/delete/{id}', [departmentController::class, 'destroy'])->name('delete-dep');


Route::get('/unit/index', [unitController::class, 'index'])->name('index-unit');
Route::post('/unit/store', [unitController::class, 'store'])->name('store-unit');
Route::get('/unit/render', [unitController::class, 'render'])->name('render-unit');
Route::get('/unit/edit/{id}', [unitController::class, 'edit'])->name('edit-unit');
Route::post('/unit/update', [unitController::class, 'update'])->name('update-unit');
Route::post('/unit/delete/{id}', [unitController::class, 'destroy'])->name('delete-unit');


Route::get('/rank/index', [rankController::class, 'index'])->name('index-rank');
Route::post('/rank/store', [rankController::class, 'store'])->name('store-rank');
Route::get('/rank/render', [rankController::class, 'render'])->name('render-rank');
Route::get('/rank/edit/{id}', [rankController::class, 'edit'])->name('edit-rank');
Route::post('/rank/update', [rankController::class, 'update'])->name('update-rank');
Route::post('/rank/delete/{id}', [rankController::class, 'destroy'])->name('delete-rank');

Route::get('/pop/index', [pophukController::class, 'index'])->name('index-pop');
Route::post('/pop/store', [pophukController::class, 'store'])->name('store-pop');
Route::get('/pop/render', [pophukController::class, 'render'])->name('render-pop');
Route::get('/pop/edit/{id}', [pophukController::class, 'edit'])->name('edit-pop');
Route::post('/pop/update', [pophukController::class, 'update'])->name('update-pop');
Route::post('/pop/delete/{id}', [pophukController::class, 'destroy'])->name('delete-pop');


Route::get('/pol/index', [polatController::class, 'index'])->name('index-pol');
Route::post('/pol/store', [polatController::class, 'store'])->name('store-pol');
Route::get('/pol/render', [polatController::class, 'render'])->name('render-pol');
Route::get('/pol/edit/{id}', [polatController::class, 'edit'])->name('edit-pol');
Route::post('/pol/update', [polatController::class, 'update'])->name('update-pol');
Route::post('/pol/delete/{id}', [polatController::class, 'destroy'])->name('delete-pol');

Route::get('/user/index', [userController::class, 'index'])->name('index-user');
Route::post('/user/store', [userController::class, 'store'])->name('store-user');
Route::get('/user/render', [userController::class, 'render'])->name('render-user');
Route::get('/user/edit/{id}', [userController::class, 'edit'])->name('edit-user');
Route::post('/user/update', [userController::class, 'update'])->name('update-user');
Route::post('/user/delete/{id}', [userController::class, 'destroy'])->name('delete-user');

Route::get('/emp/index', [employeeController::class, 'index'])->name('index-emp');
Route::get('/emp/create', [employeeController::class, 'create'])->name('create-emp');
Route::post('/emp/store', [employeeController::class, 'store'])->name('store-emp');
Route::get('/emp/getunit/{dep_id}', [employeeController::class, 'getunit'])->name('getunit-emp');
Route::get('/emp/render', [employeeController::class, 'render'])->name('render-emp');
Route::get('/emp/show/{id}', [employeeController::class, 'show'])->name('show-emp');
Route::get('/emp/edit/{id}', [employeeController::class, 'edit'])->name('edit-emp');
Route::put('/emp/update/{id}', [employeeController::class, 'update'])->name('update-emp');
Route::post('/emp/delete/{id}', [employeeController::class, 'destroy'])->name('delete-emp');

Route::get('/child/index', [childrenController::class, 'index'])->name('index-child');
Route::post('/child/store', [childrenController::class, 'store'])->name('store-child');
Route::get('/child/render', [childrenController::class, 'render'])->name('render-child');
Route::get('/child/edit/{id}', [childrenController::class, 'edit'])->name('edit-child');
Route::post('/child/update', [childrenController::class, 'update'])->name('update-child');
Route::post('/child/delete/{id}', [childrenController::class, 'destroy'])->name('delete-child');

Route::get('/huswi/index', [husband_wifeController::class, 'index'])->name('index-huswi');
Route::post('/huswi/store', [husband_wifeController::class, 'store'])->name('store-huswi');
Route::get('/huswi/render', [husband_wifeController::class, 'render'])->name('render-huswi');
Route::get('/huswi/edit/{id}', [husband_wifeController::class, 'edit'])->name('edit-huswi');
Route::post('/huswi/update', [husband_wifeController::class, 'update'])->name('update-huswi');
Route::post('/huswi/delete/{id}', [husband_wifeController::class, 'destroy'])->name('delete-huswi');

Route::get('/empstud/index', [emp_studiesController::class, 'index'])->name('index-empstud');
Route::post('/empstud/store', [emp_studiesController::class, 'store'])->name('store-empstud');
Route::get('/empstud/render', [emp_studiesController::class, 'render'])->name('render-empstud');
Route::get('/empstud/edit/{id}', [emp_studiesController::class, 'edit'])->name('edit-empstud');
Route::post('/empstud/update', [emp_studiesController::class, 'update'])->name('update-empstud');
Route::post('/empstud/delete/{id}', [emp_studiesController::class, 'destroy'])->name('delete-empstud');


Route::get('/uprank/index', [upranksController::class, 'index'])->name('index-uprank');
Route::post('/uprank/store', [upranksController::class, 'store'])->name('store-uprank');
Route::get('/uprank/render', [upranksController::class, 'render'])->name('render-uprank');
Route::get('/uprank/edit/{id}', [upranksController::class, 'edit'])->name('edit-uprank');
Route::post('/uprank/update', [upranksController::class, 'update'])->name('update-uprank');
Route::post('/uprank/delete/{id}', [upranksController::class, 'destroy'])->name('delete-uprank');


Route::get('/empofur/index', [emp_offeruprankController::class, 'index'])->name('index-empofur');
Route::get('/empofur/getrank/{id}', [emp_offeruprankController::class, 'getrank'])->name('getrank-empofur');
Route::post('/empofur/store', [emp_offeruprankController::class, 'store'])->name('store-empofur');
Route::get('/empofur/render', [emp_offeruprankController::class, 'render'])->name('render-empofur');
Route::get('/empofur/edit/{id}', [emp_offeruprankController::class, 'edit'])->name('edit-empofur');
Route::post('/empofur/update', [emp_offeruprankController::class, 'update'])->name('update-empofur');
Route::post('/empofur/delete/{id}', [emp_offeruprankController::class, 'destroy'])->name('delete-empofur');


Route::get('/empmove/index', [emp_moveController::class, 'index'])->name('index-empmove');
Route::get('/empmove/getdep/{id}', [emp_moveController::class, 'getdep'])->name('getdep-empmove');
Route::post('/empmove/store', [emp_moveController::class, 'store'])->name('store-empmove');
Route::get('/empmove/render', [emp_moveController::class, 'render'])->name('render-empmove');
Route::get('/empmove/edit/{id}', [emp_moveController::class, 'edit'])->name('edit-empmove');
Route::post('/empmove/update', [emp_moveController::class, 'update'])->name('update-empmove');
Route::post('/empmove/delete/{id}', [emp_moveController::class, 'destroy'])->name('delete-empmove');


Route::get('/rpsathiti/rpempstht', [sathitiController::class, 'rpempstht'])->name('rpempstht');
Route::post('/rpsathiti/exportemp', [sathitiController::class, 'export_emp'])->name('export-emp');
Route::get('/rpsathiti/printemp', [sathitiController::class, 'PDFEmp'])->name('pdf-emp');
Route::get('/rpsathiti/rpcwstht', [sathitiController::class, 'rpcwstht'])->name('rpcwstht');
Route::post('/rpsathiti/exportcw', [sathitiController::class, 'export_cw'])->name('export-cw');
Route::get('/rpsathiti/printcw', [sathitiController::class, 'PDFCW'])->name('pdf-cw');

Route::get('/rpemp/rpallemp', [empdataController::class, 'rpallemp'])->name('rpallemp');
Route::post('/rpemp/exportall', [empdataController::class, 'export_all'])->name('export-all');
Route::get('/rpemp/printall', [empdataController::class, 'PDF_all'])->name('pdf-all');
Route::get('/rpemp/rpdepemp', [empdataController::class, 'rpdepemp'])->name('rpdepemp');
Route::post('/rpemp/exportdep', [empdataController::class, 'export_dep'])->name('export-dep');
Route::get('/rpemp/printdep', [empdataController::class, 'PDF_dep'])->name('pdf-dep');
Route::get('/rpemp/rphistory', [empdataController::class, 'rphistory'])->name('rphistory');
Route::get('/rpemp/search', [empdataController::class, 'search_history'])->name('search-history');

Route::get('/rpstudy/rpstudy', [empstudyController::class, 'rpstudy'])->name('rpstudy');
Route::post('/rpstudy/exportstudy', [empstudyController::class, 'export_study'])->name('export-study');
Route::get('/rpstudy/printstudy', [empstudyController::class, 'PDF_study'])->name('pdf-study');

Route::get('/rpuprank/rprdoffer', [empreadyofferController::class, 'rprdoffer'])->name('rprdoffer');
Route::post('/rpuprank/exportrdoffer', [empreadyofferController::class, 'export_rdoffer'])->name('export-rdoffer');
Route::get('/rpuprank/printrdoffer', [empreadyofferController::class, 'PDF_rdoffer'])->name('pdf-rdoffer');

Route::get('/rpuprank/rpoffer', [empofferController::class, 'rpoffer'])->name('rpoffer');
Route::post('/rpuprank/exportoffer', [empofferController::class, 'export_offer'])->name('export-offer');
Route::get('/rpuprank/printoffer', [empofferController::class, 'PDF_offer'])->name('pdf-offer');

Route::get('/rpuprank/rpuprank', [uprankController::class, 'rpuprank'])->name('rpuprank');
Route::post('/rpuprank/exportuprank', [uprankController::class, 'export_uprank'])->name('export-uprank');
Route::get('/rpuprank/printuprank', [uprankController::class, 'PDF_uprank'])->name('pdf-uprank');

Route::get('/rpuprank/rpnuprank', [notuprankController::class, 'rpnuprank'])->name('rpnuprank');
Route::post('/rpuprank/exportnuprank', [notuprankController::class, 'export_nuprank'])->name('export-nuprank');
Route::get('/rpuprank/printnuprank', [notuprankController::class, 'PDF_nuprank'])->name('pdf-nuprank');

Route::get('/rpmove/rpmove', [moveController::class, 'rpmove'])->name('rpmove');
Route::post('/rpmove/exportmove', [moveController::class, 'export_move'])->name('export-move');
Route::get('/rpmove/printmove', [moveController::class, 'PDF_move'])->name('pdf-move');
});

Route::group(['middleware'=>'auth','role:director'], function(){
    Route::get('/', [AuthController::class, 'index'])->name('index');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dep/index', [departmentController::class, 'index'])->name('index-dep');
Route::post('/dep/store', [departmentController::class, 'store'])->name('store-dep');
Route::get('/dep/render', [departmentController::class, 'render'])->name('render-dep');
Route::get('/dep/edit/{id}', [departmentController::class, 'edit'])->name('edit-dep');
Route::post('/dep/update', [departmentController::class, 'update'])->name('update-dep');
Route::post('/dep/delete/{id}', [departmentController::class, 'destroy'])->name('delete-dep');


Route::get('/unit/index', [unitController::class, 'index'])->name('index-unit');
Route::post('/unit/store', [unitController::class, 'store'])->name('store-unit');
Route::get('/unit/render', [unitController::class, 'render'])->name('render-unit');
Route::get('/unit/edit/{id}', [unitController::class, 'edit'])->name('edit-unit');
Route::post('/unit/update', [unitController::class, 'update'])->name('update-unit');
Route::post('/unit/delete/{id}', [unitController::class, 'destroy'])->name('delete-unit');


Route::get('/rank/index', [rankController::class, 'index'])->name('index-rank');
Route::post('/rank/store', [rankController::class, 'store'])->name('store-rank');
Route::get('/rank/render', [rankController::class, 'render'])->name('render-rank');
Route::get('/rank/edit/{id}', [rankController::class, 'edit'])->name('edit-rank');
Route::post('/rank/update', [rankController::class, 'update'])->name('update-rank');
Route::post('/rank/delete/{id}', [rankController::class, 'destroy'])->name('delete-rank');

Route::get('/pop/index', [pophukController::class, 'index'])->name('index-pop');
Route::post('/pop/store', [pophukController::class, 'store'])->name('store-pop');
Route::get('/pop/render', [pophukController::class, 'render'])->name('render-pop');
Route::get('/pop/edit/{id}', [pophukController::class, 'edit'])->name('edit-pop');
Route::post('/pop/update', [pophukController::class, 'update'])->name('update-pop');
Route::post('/pop/delete/{id}', [pophukController::class, 'destroy'])->name('delete-pop');


Route::get('/pol/index', [polatController::class, 'index'])->name('index-pol');
Route::post('/pol/store', [polatController::class, 'store'])->name('store-pol');
Route::get('/pol/render', [polatController::class, 'render'])->name('render-pol');
Route::get('/pol/edit/{id}', [polatController::class, 'edit'])->name('edit-pol');
Route::post('/pol/update', [polatController::class, 'update'])->name('update-pol');
Route::post('/pol/delete/{id}', [polatController::class, 'destroy'])->name('delete-pol');

Route::get('/user/index', [userController::class, 'index'])->name('index-user');
Route::post('/user/store', [userController::class, 'store'])->name('store-user');
Route::get('/user/render', [userController::class, 'render'])->name('render-user');
Route::get('/user/edit/{id}', [userController::class, 'edit'])->name('edit-user');
Route::post('/user/update', [userController::class, 'update'])->name('update-user');
Route::post('/user/delete/{id}', [userController::class, 'destroy'])->name('delete-user');

Route::get('/emp/index', [employeeController::class, 'index'])->name('index-emp');
Route::get('/emp/create', [employeeController::class, 'create'])->name('create-emp');
Route::post('/emp/store', [employeeController::class, 'store'])->name('store-emp');
Route::get('/emp/getunit/{dep_id}', [employeeController::class, 'getunit'])->name('getunit-emp');
Route::get('/emp/render', [employeeController::class, 'render'])->name('render-emp');
Route::get('/emp/show/{id}', [employeeController::class, 'show'])->name('show-emp');
Route::get('/emp/edit/{id}', [employeeController::class, 'edit'])->name('edit-emp');
Route::put('/emp/update/{id}', [employeeController::class, 'update'])->name('update-emp');
Route::post('/emp/delete/{id}', [employeeController::class, 'destroy'])->name('delete-emp');

Route::get('/child/index', [childrenController::class, 'index'])->name('index-child');
Route::post('/child/store', [childrenController::class, 'store'])->name('store-child');
Route::get('/child/render', [childrenController::class, 'render'])->name('render-child');
Route::get('/child/edit/{id}', [childrenController::class, 'edit'])->name('edit-child');
Route::post('/child/update', [childrenController::class, 'update'])->name('update-child');
Route::post('/child/delete/{id}', [childrenController::class, 'destroy'])->name('delete-child');

Route::get('/huswi/index', [husband_wifeController::class, 'index'])->name('index-huswi');
Route::post('/huswi/store', [husband_wifeController::class, 'store'])->name('store-huswi');
Route::get('/huswi/render', [husband_wifeController::class, 'render'])->name('render-huswi');
Route::get('/huswi/edit/{id}', [husband_wifeController::class, 'edit'])->name('edit-huswi');
Route::post('/huswi/update', [husband_wifeController::class, 'update'])->name('update-huswi');
Route::post('/huswi/delete/{id}', [husband_wifeController::class, 'destroy'])->name('delete-huswi');

Route::get('/empstud/index', [emp_studiesController::class, 'index'])->name('index-empstud');
Route::post('/empstud/store', [emp_studiesController::class, 'store'])->name('store-empstud');
Route::get('/empstud/render', [emp_studiesController::class, 'render'])->name('render-empstud');
Route::get('/empstud/edit/{id}', [emp_studiesController::class, 'edit'])->name('edit-empstud');
Route::post('/empstud/update', [emp_studiesController::class, 'update'])->name('update-empstud');
Route::post('/empstud/delete/{id}', [emp_studiesController::class, 'destroy'])->name('delete-empstud');


Route::get('/uprank/index', [upranksController::class, 'index'])->name('index-uprank');
Route::post('/uprank/store', [upranksController::class, 'store'])->name('store-uprank');
Route::get('/uprank/render', [upranksController::class, 'render'])->name('render-uprank');
Route::get('/uprank/edit/{id}', [upranksController::class, 'edit'])->name('edit-uprank');
Route::post('/uprank/update', [upranksController::class, 'update'])->name('update-uprank');
Route::post('/uprank/delete/{id}', [upranksController::class, 'destroy'])->name('delete-uprank');


Route::get('/empofur/index', [emp_offeruprankController::class, 'index'])->name('index-empofur');
Route::get('/empofur/getrank/{id}', [emp_offeruprankController::class, 'getrank'])->name('getrank-empofur');
Route::post('/empofur/store', [emp_offeruprankController::class, 'store'])->name('store-empofur');
Route::get('/empofur/render', [emp_offeruprankController::class, 'render'])->name('render-empofur');
Route::get('/empofur/edit/{id}', [emp_offeruprankController::class, 'edit'])->name('edit-empofur');
Route::post('/empofur/update', [emp_offeruprankController::class, 'update'])->name('update-empofur');
Route::post('/empofur/delete/{id}', [emp_offeruprankController::class, 'destroy'])->name('delete-empofur');


Route::get('/empmove/index', [emp_moveController::class, 'index'])->name('index-empmove');
Route::get('/empmove/getdep/{id}', [emp_moveController::class, 'getdep'])->name('getdep-empmove');
Route::post('/empmove/store', [emp_moveController::class, 'store'])->name('store-empmove');
Route::get('/empmove/render', [emp_moveController::class, 'render'])->name('render-empmove');
Route::get('/empmove/edit/{id}', [emp_moveController::class, 'edit'])->name('edit-empmove');
Route::post('/empmove/update', [emp_moveController::class, 'update'])->name('update-empmove');
Route::post('/empmove/delete/{id}', [emp_moveController::class, 'destroy'])->name('delete-empmove');


Route::get('/rpsathiti/rpempstht', [sathitiController::class, 'rpempstht'])->name('rpempstht');
Route::post('/rpsathiti/exportemp', [sathitiController::class, 'export_emp'])->name('export-emp');
Route::get('/rpsathiti/printemp', [sathitiController::class, 'PDFEmp'])->name('pdf-emp');
Route::get('/rpsathiti/rpcwstht', [sathitiController::class, 'rpcwstht'])->name('rpcwstht');
Route::post('/rpsathiti/exportcw', [sathitiController::class, 'export_cw'])->name('export-cw');
Route::get('/rpsathiti/printcw', [sathitiController::class, 'PDFCW'])->name('pdf-cw');

Route::get('/rpemp/rpallemp', [empdataController::class, 'rpallemp'])->name('rpallemp');
Route::post('/rpemp/exportall', [empdataController::class, 'export_all'])->name('export-all');
Route::get('/rpemp/printall', [empdataController::class, 'PDF_all'])->name('pdf-all');
Route::get('/rpemp/rpdepemp', [empdataController::class, 'rpdepemp'])->name('rpdepemp');
Route::post('/rpemp/exportdep', [empdataController::class, 'export_dep'])->name('export-dep');
Route::get('/rpemp/printdep', [empdataController::class, 'PDF_dep'])->name('pdf-dep');
Route::get('/rpemp/rphistory', [empdataController::class, 'rphistory'])->name('rphistory');
Route::get('/rpemp/search', [empdataController::class, 'search_history'])->name('search-history');

Route::get('/rpstudy/rpstudy', [empstudyController::class, 'rpstudy'])->name('rpstudy');
Route::post('/rpstudy/exportstudy', [empstudyController::class, 'export_study'])->name('export-study');
Route::get('/rpstudy/printstudy', [empstudyController::class, 'PDF_study'])->name('pdf-study');

Route::get('/rpuprank/rprdoffer', [empreadyofferController::class, 'rprdoffer'])->name('rprdoffer');
Route::post('/rpuprank/exportrdoffer', [empreadyofferController::class, 'export_rdoffer'])->name('export-rdoffer');
Route::get('/rpuprank/printrdoffer', [empreadyofferController::class, 'PDF_rdoffer'])->name('pdf-rdoffer');

Route::get('/rpuprank/rpoffer', [empofferController::class, 'rpoffer'])->name('rpoffer');
Route::post('/rpuprank/exportoffer', [empofferController::class, 'export_offer'])->name('export-offer');
Route::get('/rpuprank/printoffer', [empofferController::class, 'PDF_offer'])->name('pdf-offer');

Route::get('/rpuprank/rpuprank', [uprankController::class, 'rpuprank'])->name('rpuprank');
Route::post('/rpuprank/exportuprank', [uprankController::class, 'export_uprank'])->name('export-uprank');
Route::get('/rpuprank/printuprank', [uprankController::class, 'PDF_uprank'])->name('pdf-uprank');

Route::get('/rpuprank/rpnuprank', [notuprankController::class, 'rpnuprank'])->name('rpnuprank');
Route::post('/rpuprank/exportnuprank', [notuprankController::class, 'export_nuprank'])->name('export-nuprank');
Route::get('/rpuprank/printnuprank', [notuprankController::class, 'PDF_nuprank'])->name('pdf-nuprank');

Route::get('/rpmove/rpmove', [moveController::class, 'rpmove'])->name('rpmove');
Route::post('/rpmove/exportmove', [moveController::class, 'export_move'])->name('export-move');
Route::get('/rpmove/printmove', [moveController::class, 'PDF_move'])->name('pdf-move');
});


Route::group(['middleware'=>'auth','role:user'], function(){
    
    Route::get('/', [AuthController::class, 'index'])->name('index');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/emp/index', [employeeController::class, 'index'])->name('index-emp');
Route::get('/emp/create', [employeeController::class, 'create'])->name('create-emp');
Route::post('/emp/store', [employeeController::class, 'store'])->name('store-emp');
Route::get('/emp/getunit/{dep_id}', [employeeController::class, 'getunit'])->name('getunit-emp');
Route::get('/emp/render', [employeeController::class, 'render'])->name('render-emp');
Route::get('/emp/show/{id}', [employeeController::class, 'show'])->name('show-emp');
Route::get('/emp/edit/{id}', [employeeController::class, 'edit'])->name('edit-emp');
Route::put('/emp/update/{id}', [employeeController::class, 'update'])->name('update-emp');
Route::post('/emp/delete/{id}', [employeeController::class, 'destroy'])->name('delete-emp');

Route::get('/child/index', [childrenController::class, 'index'])->name('index-child');
Route::post('/child/store', [childrenController::class, 'store'])->name('store-child');
Route::get('/child/render', [childrenController::class, 'render'])->name('render-child');
Route::get('/child/edit/{id}', [childrenController::class, 'edit'])->name('edit-child');
Route::post('/child/update', [childrenController::class, 'update'])->name('update-child');
Route::post('/child/delete/{id}', [childrenController::class, 'destroy'])->name('delete-child');

Route::get('/huswi/index', [husband_wifeController::class, 'index'])->name('index-huswi');
Route::post('/huswi/store', [husband_wifeController::class, 'store'])->name('store-huswi');
Route::get('/huswi/render', [husband_wifeController::class, 'render'])->name('render-huswi');
Route::get('/huswi/edit/{id}', [husband_wifeController::class, 'edit'])->name('edit-huswi');
Route::post('/huswi/update', [husband_wifeController::class, 'update'])->name('update-huswi');
Route::post('/huswi/delete/{id}', [husband_wifeController::class, 'destroy'])->name('delete-huswi');

Route::get('/empstud/index', [emp_studiesController::class, 'index'])->name('index-empstud');
Route::post('/empstud/store', [emp_studiesController::class, 'store'])->name('store-empstud');
Route::get('/empstud/render', [emp_studiesController::class, 'render'])->name('render-empstud');
Route::get('/empstud/edit/{id}', [emp_studiesController::class, 'edit'])->name('edit-empstud');
Route::post('/empstud/update', [emp_studiesController::class, 'update'])->name('update-empstud');
Route::post('/empstud/delete/{id}', [emp_studiesController::class, 'destroy'])->name('delete-empstud');


Route::get('/uprank/index', [upranksController::class, 'index'])->name('index-uprank');
Route::post('/uprank/store', [upranksController::class, 'store'])->name('store-uprank');
Route::get('/uprank/render', [upranksController::class, 'render'])->name('render-uprank');
Route::get('/uprank/edit/{id}', [upranksController::class, 'edit'])->name('edit-uprank');
Route::post('/uprank/update', [upranksController::class, 'update'])->name('update-uprank');
Route::post('/uprank/delete/{id}', [upranksController::class, 'destroy'])->name('delete-uprank');


Route::get('/empofur/index', [emp_offeruprankController::class, 'index'])->name('index-empofur');
Route::get('/empofur/getrank/{id}', [emp_offeruprankController::class, 'getrank'])->name('getrank-empofur');
Route::post('/empofur/store', [emp_offeruprankController::class, 'store'])->name('store-empofur');
Route::get('/empofur/render', [emp_offeruprankController::class, 'render'])->name('render-empofur');
Route::get('/empofur/edit/{id}', [emp_offeruprankController::class, 'edit'])->name('edit-empofur');
Route::post('/empofur/update', [emp_offeruprankController::class, 'update'])->name('update-empofur');
Route::post('/empofur/delete/{id}', [emp_offeruprankController::class, 'destroy'])->name('delete-empofur');


Route::get('/empmove/index', [emp_moveController::class, 'index'])->name('index-empmove');
Route::get('/empmove/getdep/{id}', [emp_moveController::class, 'getdep'])->name('getdep-empmove');
Route::post('/empmove/store', [emp_moveController::class, 'store'])->name('store-empmove');
Route::get('/empmove/render', [emp_moveController::class, 'render'])->name('render-empmove');
Route::get('/empmove/edit/{id}', [emp_moveController::class, 'edit'])->name('edit-empmove');
Route::post('/empmove/update', [emp_moveController::class, 'update'])->name('update-empmove');
Route::post('/empmove/delete/{id}', [emp_moveController::class, 'destroy'])->name('delete-empmove');

});
