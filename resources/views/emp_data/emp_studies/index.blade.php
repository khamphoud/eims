@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນພະນັກງານໄປຮຽນ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນພະນັກງານໄປຮຽນ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ພະນັກງານໄປຮຽນ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນພະນັກງານໄປຮຽນ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ພະນັກງານໄປຮຽນ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_EmpStudy_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະນັກງານໄປຮຽນ --}}
        <div class="card-body" id="Show_All_EmpStudy">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະນັກງານໄປຮຽນ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_EmpStudy_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-xl">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນພະນັກງານໄປຮຽນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_EmpStudy_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="emp_id" class="form-label">ພະນັກງານໄປຮຽນ</label>
                        <select class="form-select" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກພະນັກງານ</option>
                            @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                            @endforeach
                          </select>
                          
                      </div>
               
                      <div class="col-12 fw-bold mb-2">
                        <label for="num_send" class="form-label">ເລກທີຂໍ້ຕົກລົງສົ່ງໄປຮຽນ</label>
                        <input type="text" class="form-control" name="num_send" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_send" class="form-label">ວັນເດືອນປີສົ່ງໄປຮຽນ</label>
                        <input type="date" class="form-control" name="date_send"  required style="font-size: 12px;">
                        
                      </div>
                      
                      <div class="col-12 fw-bold mb-2">
                        <label for="major" class="form-label">ສາຂາວິຊາຮຽນ</label>
                        <input type="text" class="form-control" name="major" maxlength="100" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      
                      
                      
                      
                      
                    </div>
                  </div>

                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="level_edu" class="form-label">ລະດັບການສຶກສາ</label>
                        <select class="form-select" name="level_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກລະດັບ</option>
                          <option value="ຊັ້ນຕົ້ນ">ຊັ້ນຕົ້ນ</option>
                          <option value="ຊັ້ນກາງ">ຊັ້ນກາງ</option>
                          <option value="ຊັ້ນສູງ">ຊັ້ນສູງ</option>
                          <option value="ອະນຸປະລິນຍາ">ອະນຸປະລິນຍາ</option>
                          <option value="ປະລິນຍາຕີ">ປະລິນຍາຕີ</option>
                          <option value="ປະລິນຍາໂທ">ປະລິນຍາໂທ</option>
                          <option value="ປະລິນຍາເອກ">ປະລິນຍາເອກ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="school_year" class="form-label">ໄລຍະເວລາຮຽນ</label>
                        <input type="text" class="form-control" name="school_year" maxlength="10" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="system_edu" class="form-label">ລະບົບ</label>
                        <select class="form-select" name="system_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກລະບົບ</option>
                          <option value="ກໍ່ສ້າງ">ກໍ່ສ້າງ</option>
                          <option value="ບໍາລຸງ">ບໍາລຸງ</option>
                          <option value="ປົກກະຕິ">ປົກກະຕິ</option>
                          <option value="ຕໍ່ເນື່ອງ">ຕໍ່ເນື່ອງ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="scholarship" class="form-label">ທຶນການສຶກສາ</label>
                        <select class="form-select" name="scholarship" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກທຶນ</option>
                          <option value="ທຶນນະໂຍບາຍ 100%">ທຶນນະໂຍບາຍ 100%</option>
                          <option value="ທຶນນະໂຍບາຍ 50%">ທຶນນະໂຍບາຍ 50%</option>
                          <option value="ທຶນຕົນເອງ">ທຶນຕົນເອງ</option>
                        </select>
                        
                      </div>
                     
                    </div>
                  </div>

                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="status_edu" class="form-label">ສະຖານະການສຶກສາ</label>
                        <select class="form-select" name="status_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກສະຖານະ</option>
                          <option value="ກຳລັງສຶກສາ">ກຳລັງສຶກສາ</option>
                          <option value="ສຳເລັດການສຶກສາ">ສຳເລັດການສຶກສາ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="place_study" class="form-label">ຊື່ໂຮງຮຽນ</label>
                        <input type="text" class="form-control" name="place_study" maxlength="100" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      
                      <div class="col-12 fw-bold mb-2">
                        <label for="country" class="form-label">ປະເທດ</label>
                        <input type="text" class="form-control" name="country" maxlength="20" placeholder="........." required style="font-size: 12px;">
                          
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງສົ່ງໄປຮຽນ</label>
                        <div class="input-group custom-file-button">
                        <label for="doc_send" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                        <label for="doc_send" class="form-control rounded-end" id="doc_send-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                        <input type="file" class="form-control d-none" name="doc_send" id="doc_send" required>
                        
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_EmpStudy_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
              </div>
            </div>
          </div>
              </form>
            </div>
          </div>
        </div>
     
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນ -->
    <div class="modal fade" id="Edit_EmpStudy_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-xl">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນພະນັກງານໄປຮຽນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_EmpStudy_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="empstud_id" id="empstud_id">
                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="emp_id" class="form-label">ພະນັກງານໄປຮຽນ</label>
                        <select class="form-select" name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກພະນັກງານ</option>
                            @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                            @endforeach
                          </select>
                          
                      </div>
               
                      <div class="col-12 fw-bold mb-2">
                        <label for="num_send" class="form-label">ເລກທີຂໍ້ຕົກລົງສົ່ງໄປຮຽນ</label>
                        <input type="text" class="form-control" name="num_send" maxlength="15" placeholder="........." id="num_send" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_send" class="form-label">ວັນເດືອນປີສົ່ງໄປຮຽນ</label>
                        <input type="date" class="form-control" name="date_send" id="date_send"  required style="font-size: 12px;">
                        
                      </div>
                      
                      <div class="col-12 fw-bold mb-2">
                        <label for="major" class="form-label">ສາຂາວິຊາຮຽນ</label>
                        <input type="text" class="form-control" name="major" id="major" maxlength="100" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      
                      
                      
                      
                      
                    </div>
                  </div>

                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="level_edu" class="form-label">ລະດັບການສຶກສາ</label>
                        <select class="form-select" name="level_edu" id="level_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກລະດັບ</option>
                          <option value="ຊັ້ນຕົ້ນ">ຊັ້ນຕົ້ນ</option>
                          <option value="ຊັ້ນກາງ">ຊັ້ນກາງ</option>
                          <option value="ຊັ້ນສູງ">ຊັ້ນສູງ</option>
                          <option value="ອະນຸປະລິນຍາ">ອະນຸປະລິນຍາ</option>
                          <option value="ປະລິນຍາຕີ">ປະລິນຍາຕີ</option>
                          <option value="ປະລິນຍາໂທ">ປະລິນຍາໂທ</option>
                          <option value="ປະລິນຍາເອກ">ປະລິນຍາເອກ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="school_year" class="form-label">ໄລຍະເວລາຮຽນ</label>
                        <input type="text" class="form-control" name="school_year" id="school_year" maxlength="10" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="system_edu" class="form-label">ລະບົບ</label>
                        <select class="form-select" name="system_edu" id="system_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກລະບົບ</option>
                          <option value="ກໍ່ສ້າງ">ກໍ່ສ້າງ</option>
                          <option value="ບໍາລຸງ">ບໍາລຸງ</option>
                          <option value="ປົກກະຕິ">ປົກກະຕິ</option>
                          <option value="ຕໍ່ເນື່ອງ">ຕໍ່ເນື່ອງ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="scholarship" class="form-label">ທຶນການສຶກສາ</label>
                        <select class="form-select" name="scholarship" id="scholarship" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກທຶນ</option>
                          <option value="ທຶນນະໂຍບາຍ 100%">ທຶນນະໂຍບາຍ 100%</option>
                          <option value="ທຶນນະໂຍບາຍ 50%">ທຶນນະໂຍບາຍ 50%</option>
                          <option value="ທຶນຕົນເອງ">ທຶນຕົນເອງ</option>
                        </select>
                        
                      </div>
                     
                    </div>
                  </div>

                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="status_edu" class="form-label">ສະຖານະການສຶກສາ</label>
                        <select class="form-select" name="status_edu" id="status_edu" required style="font-size: 12px;">
                          <option value="" selected disabled>ເລືອກສະຖານະ</option>
                          <option value="ກຳລັງສຶກສາ">ກຳລັງສຶກສາ</option>
                          <option value="ສຳເລັດການສຶກສາ">ສຳເລັດການສຶກສາ</option>
                        </select>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="place_study" class="form-label">ຊື່ໂຮງຮຽນ</label>
                        <input type="text" class="form-control" name="place_study" id="place_study" maxlength="100" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      
                      <div class="col-12 fw-bold mb-2">
                        <label for="country" class="form-label">ປະເທດ</label>
                        <input type="text" class="form-control" name="country" id="country" maxlength="20" placeholder="........." required style="font-size: 12px;">
                          
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງສົ່ງໄປຮຽນ</label>
                        <div class="input-group custom-file-button">
                        <label for="doc_send2" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                        <label for="doc_send2" class="form-control rounded-end" id="doc_send-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                        <input type="file" class="form-control d-none" name="doc_send" id="doc_send2">
                        <input type="hidden" class="form-control d-none" name="doc_send_hidden" id="doc_send_hidden">
                        
                        </div>
                      </div>
                    </div>
                  </div>
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_EmpStudy_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                      <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                    </div>
                    </div>
                  </div>
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂຂໍ້ມູນ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃນຟອມເພີ່ມ
        $('#doc_send').change(function(e) {
        let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_send-label').text(fileName);
        });
        //ເມື່ອລີເຊັດຟອມເພີ່ມໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Add_EmpStudy_Form').on('reset', function() {
        $('#doc_send-label').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        //ເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃນຟອມແກ້ໄຂ
        $('#doc_send2').change(function(e) {
        let fileName2 = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_send-label2').text(fileName2);
        });
        //ເມື່ອລີເຊັດຟອມແກ້ໄຂໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Edit_EmpStudy_Form').on('reset', function() {
        $('#doc_send-label2').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 

       
        renderAllEmpStudy(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານໄປຮຽນມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານໄປຮຽນມາສະແດງ
        function renderAllEmpStudy(){
          $.ajax({
            url: "{{ route('render-empstud') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_EmpStudy").html(res);
             $("table").DataTable({
              responsive: true
             });
            },
            error: function(xhr, status, error) {
                // Handle errors
                console.error(xhr.responseText);
            }
            
          });
        }
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານໄປຮຽນມາສະແດງ
        

       
        // ຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປຮຽນຈາກຟອມເພີ່ມ
        $("#Add_EmpStudy_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_EmpStudy_btn").prop('disabled', true);
          $("#Add_EmpStudy_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-empstud') }}",
            method: 'post',
            data: fd,
            cache: false,
            processData: false,
            contentType: false,
            success: function(res) {
              if(res.status == 200) {
                  Swal.fire({
                    text: res.msg,
                    position: 'top-end',
                    icon: "success",
                    showConfirmButton: false,
                    toast:  true,
                    color:  "#65c579",
                    background: '#fff',
                    timerProgressBar: true,
                    timer: 1500
                  });
                  renderAllEmpStudy();
                }
                $('#Add_EmpStudy_Modal').modal("hide");
                $("#Add_EmpStudy_Form")[0].reset();
                $("#Add_EmpStudy_btn").prop('disabled', false);
                $("#Add_EmpStudy_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_EmpStudy_btn").prop('disabled', false);
              $("#Add_EmpStudy_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປຮຽນຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປຮຽນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-empstud' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id").val(res.emp_id);
                $("#num_send").val(res.num_send);
                $("#date_send").val(res.date_send);
                $("#major").val(res.major);
                $("#school_year").val(res.school_year);
                $("#doc_send_hidden").val(res.doc_send);
                $("#level_edu").val(res.level_edu);
                $("#system_edu").val(res.system_edu);
                $("#status_edu").val(res.status_edu);
                $("#scholarship").val(res.scholarship);
                $("#country").val(res.country);
                $("#place_study").val(res.place_study);
                $("#empstud_id").val(res.id);
                
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປຮຽນມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນພະນັກງານໄປຮຽນໄປອັບເດດ
          $("#Edit_EmpStudy_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_EmpStudy_btn").prop('disabled', true);
            $("#Edit_EmpStudy_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-empstud')}}",
              method:"post",
              data: fd,
              cache: false,
              processData: false,
              contentType: false,
              success: function(res){
                if(res.status == 200){
                  Swal.fire({
                    text: res.msg,
                    position: 'top-end',
                    icon: "success",
                    showConfirmButton: false,
                    toast:  true,
                    color:  "#65c579",
                    background: '#fff',
                    timerProgressBar: true,
                    timer: 1500
                  });
                  renderAllEmpStudy();
                }
                $('#Edit_EmpStudy_Modal').modal("hide");
                $("#Edit_EmpStudy_Form")[0].reset();
                $("#Edit_EmpStudy_btn").prop('disabled', false);
                $("#Edit_EmpStudy_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_EmpStudy_btn").prop('disabled', false);
              $("#Edit_EmpStudy_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນພະນັກງານໄປຮຽນໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນພະນັກງານໄປຮຽນ
          $(document).on('click', '.delete', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
              Swal.fire({
                title: 'ທ່ານແນ່ໃຈບໍ່?',
                text: "ທີ່ຈະລົບຂໍ້ມູນນີ້!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#34c38f',
                cancelButtonColor: '#ff3b60',
                confirmButtonText: 'ຕົກລົງ',
                cancelButtonText: 'ຍົກເລີກ'
              }).then((result) => {
                if (result.isConfirmed) {
                  $.ajax({
                      url : "{{ route('delete-empstud' , '') }}/"+id,
                      method: 'post',
                      data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                      },
                      success: function(res){
                        Swal.fire({
                          title: 'ລົບສຳເລັດ',
                          text: 'ຂໍ້ມູນຖືກລົບສຳເລັດ',
                          icon: 'success',
                          showConfirmButton: false,
                          timer: 1500,
                          timerProgressBar: true
                        });
                        renderAllEmpStudy();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນພະນັກງານໄປຮຽນ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection