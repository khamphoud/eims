@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ --}}
@section('content')
{{-- ສ່ວນຫົວຂໍ້ໜ້າຕ່າງຜູ້ໃຊ້ງານລະບົບ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພື້ນຖານ</li>
        <li class="breadcrumb-item active">ຜູ້ໃຊ້ງານລະບົບ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນຫົວຂໍ້ໜ້າຕ່າງຜູ້ໃຊ້ງານລະບົບ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #F1B04C">
          <span><h6 class="fw-bold text-dark">ຜູ້ໃຊ້ງານລະບົບ</h6></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_User_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ --}}
        <div class="card-body" id="Show_All_User">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ -->
    <div class="modal fade" id="Add_User_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-md">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_User_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-12 mb-2">
                    <div class="col-12">
                      <div class="form-group callout px-2">

                        <label for="emp_id" class="form-label fw-bold">ເລືອກພະນັກງານ</label>
                    <select class="form-select" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ກົດເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                        @endforeach
                      </select>
                        
                    </div>
                      </div>
                    </div>
                <div class="col-6">
                    <div class="col-12">
                      <div class="form-group callout px-2">
                        <div class="col-12 mb-2 ">
                        <label for="mail" class="form-label fw-bold">ອີເມວຜູ້ໃຊ້</label>
                        <input type="email" class="form-control" name="mail" maxlength="50" placeholder="........." required style="font-size: 12px;">
                         
                      </div>
                      
                      <div class="col-12 mb-2">
                        <label for="password" class="form-label fw-bold">ລະຫັດຜ່ານ</label>
                        <input type="password" class="form-control" name="password" maxlength="64" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                </div>
            
            <div class="col-6">
              <div class="col-12">
                <div class="form-group callout px-2">
                  <div class="col-12 mb-2">
                    <label for="role" class="form-label fw-bold">ເລືອກສິດຜູ້ໃຊ້</label>
                    <select class="form-select" name="role" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ກົດເລືອກສິດຜູ້ໃຊ້</option>
                        <option value="admin">admin</option>
                        <option value="director">director</option>
                        <option value="user">user</option>
                      </select>
                      
                  </div>
                  <div class="col-12 mb-2">
                    <label for="tel" class="form-label fw-bold">ເບີໂທ</label>
                    <input type="tel" class="form-control" name="tel" maxlength="13" placeholder="........." required style="font-size: 12px;">
                    
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_User_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
              </div>
            </div>
          </div>
        </div>
          </form>
        </div>
      </div>
    </div>
      {{-- ຟອມເພີ່ມຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ -->
    <div class="modal fade" id="Edit_User_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-md">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_User_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="user_id" id="user_id">
                  <div class="col-12 mb-2">
                    <div class="col-12">
                      <div class="form-group callout px-2">

                        <label for="emp_id" class="form-label fw-bold">ເລືອກພະນັກງານ</label>
                    <select class="form-select" name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ກົດເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                        @endforeach
                      </select>
                        
                    </div>
                      </div>
                    </div>
                <div class="col-6 ">
                    <div class="col-12">
                      <div class="form-group callout px-2">
                        <div class="col-12 mb-2 ">
                        <label for="mail" class="form-label fw-bold">ອີເມວຜູ້ໃຊ້</label>
                        <input type="email" class="form-control" name="mail" id="mail" maxlength="50" placeholder="........." required style="font-size: 12px;">
                          
                      </div>
                      
                      <div class="col-12 mb-2">
                        <label for="password" class="form-label fw-bold">ລະຫັດຜ່ານ</label>
                        <input type="password" class="form-control" name="password" maxlength="64" placeholder="........." style="font-size: 12px;">
                        <input type="hidden" class="form-control" name="passwordhd" id="password" maxlength="64">
                        
                      </div>
                    </div>
                  </div>
                </div>
            
            <div class="col-6">
              <div class="col-12">
                <div class="form-group callout px-2">
                  <div class="col-12 mb-2">
                    <label for="role" class="form-label fw-bold">ເລືອກສິດຜູ້ໃຊ້</label>
                    <select class="form-select" name="role" id="role" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ກົດເລືອກສິດຜູ້ໃຊ້</option>
                        <option value="admin">admin</option>
                        <option value="director">director</option>
                        <option value="user">user</option>
                      </select>
                      
                  </div>
                  <div class="col-12 mb-2">
                    <label for="tel" class="form-label fw-bold">ເບີໂທ</label>
                    <input type="tel" class="form-control" name="tel" id="tel" maxlength="13" placeholder="........." required style="font-size: 12px;">
                  
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Edit_User_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
              </div>
            </div>
          </div>
        </div>
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        
        renderAllUser(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບມາສະແດງ
        function renderAllUser(){
          $.ajax({
            url: "{{ route('render-user') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_User").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບມາສະແດງ
        


        // ຟັງຊັນຮັບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບຈາກຟອມເພີ່ມ
        $("#Add_User_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_User_btn").prop('disabled', true);
          $("#Add_User_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-user') }}",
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
                  renderAllUser();
                }
                $('#Add_User_Modal').modal("hide");
                $("#Add_User_Form")[0].reset();
                $("#Add_User_btn").prop('disabled', false);
                $("#Add_User_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_User_btn").prop('disabled', false);
              $("#Add_User_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-user' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id").val(res.emp_id);
                $("#mail").val(res.mail);
                $("#password").val(res.password);
                $("#role").val(res.role);
                $("#tel").val(res.tel);
                $("#user_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໄປອັບເດດ
          $("#Edit_User_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_User_btn").prop('disabled', true);
            $("#Edit_User_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-user')}}",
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
                  renderAllUser();
                }
                $('#Edit_User_Modal').modal("hide");
                $("#Edit_User_Form")[0].reset();
                $("#Edit_User_btn").prop('disabled', false);
                $("#Edit_User_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_User_btn").prop('disabled', false);
              $("#Edit_User_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ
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
                      url : "{{ route('delete-user' , '') }}/"+id,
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
                        renderAllUser();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນຜູ້ໃຊ້ງານລະບົບ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection