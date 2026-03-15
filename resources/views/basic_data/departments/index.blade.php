@extends('layouts.app') 

{{-- ໜ້າຕ່າງຂໍ້ມູນພະແນກ --}}
@section('content')
{{-- ສ່ວນຫົວຂໍ້ໜ້າຕ່າງພະແນກ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພື້ນຖານ</li>
        <li class="breadcrumb-item active">ພະແນກ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນຫົວຂໍ້ໜ້າຕ່າງພະແນກ -->
    
  
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #F1B04C">
          <span><h6 class="fw-bold text-dark">ພະແນກ</h6></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Department_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະແນກ --}}
        <div class="card-body" id="Show_All_Department">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະແນກ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນພະແນກ -->
    <div class="modal fade" id="Add_Department_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນພະແນກ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Department_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="col-12 mb-2">
                  <label for="dep_name" class="form-label fw-bold">ຊື່ພະແນກ</label>
                  <input type="text" class="form-control" name="dep_name" maxlength="50" placeholder="........." required style="font-size: 12px;">
                  
              </div>
              <div class="col-12 mb-2">
                  <label for="tel_dep" class="form-label fw-bold">ເບີໂທພະແນກ</label>
                  <input type="tel" class="form-control" name="tel_dep" maxlength="13" placeholder="........." required style="font-size: 12px;">
                  
              </div>
              <div class="col-12">
                <hr>
                <div class="form-group float-end">
                  <button type="submit" id="Add_Department_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                </div>
              </div>
            </div>
      
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນພະແນກ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນພະແນກ -->
    <div class="modal fade" id="Edit_Department_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນພະແນກ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Department_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="dep_id" id="dep_id">
                <div class="col-12 mb-2">
                  <label for="dep_name" class="form-label fw-bold">ຊື່ພະແນກ</label>
                  <input type="text" class="form-control" name="dep_name" id="dep_name" maxlength="50" placeholder="........." required style="font-size: 12px;">
                  
                </div>
                <div class="col-12 mb-2">
                  <label for="tel_dep" class="form-label fw-bold">ເບີໂທພະແນກ</label>
                  <input type="tel" class="form-control" name="tel_dep" id="tel_dep" maxlength="13" placeholder="........." required style="font-size: 12px;">
                  
                </div>
                <div class="col-12">
                  <hr>
                  <div class="form-group float-end">
                    <button type="submit" id="Edit_Department_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                  </div>
                </div>
              </div>
             
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂຂໍ້ມູນພະແນກ --}}
      
     

      {{-- ຄຳສັ່ງ jQuery --}}
      <script>
        
        
        renderAllDepartment(); //ການເອີ້ນໃຊ້ຟັງຊັ່ນດຶງຕາຕະລາງຂໍ້ມູນພະແນກມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະແນກມາສະແດງ
        function renderAllDepartment(){
          $.ajax({
            url: "{{ route('render-dep') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Department").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະແນກມາສະແດງ
        


        // ຟັງຊັນຮັບຂໍ້ມູນພະແນກຈາກຟອມເພີ່ມ
        $("#Add_Department_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Department_btn").prop('disabled', true);
          $("#Add_Department_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-dep') }}",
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
                  renderAllDepartment();
                }
                $('#Add_Department_Modal').modal("hide");
                $("#Add_Department_Form")[0].reset();
                $("#Add_Department_btn").prop('disabled', false);
                $("#Add_Department_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Department_btn").prop('disabled', false);
              $("#Add_Department_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
      // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະແນກຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-dep' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#dep_name").val(res.dep_name);
                $("#tel_dep").val(res.tel_dep);
                $("#dep_id").val(res.id);
              }
            });
          });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ


          // ຟັງຊັນສົ່ງຂໍ້ມູນພະແນກໄປອັບເດດ
          $("#Edit_Department_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Department_btn").prop('disabled', true);
            $("#Edit_Department_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-dep')}}",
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
                  renderAllDepartment();
                }
                $('#Edit_Department_Modal').modal("hide");
                $("#Edit_Department_Form")[0].reset();
                $("#Edit_Department_btn").prop('disabled', false);
                $("#Edit_Department_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Department_btn").prop('disabled', false);
              $("#Edit_Department_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນອັບເດດຂໍ້ມູນພະແນກ

          //ຟັງຊັນລົບຂໍ້ມູນພະແນກ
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
                      url : "{{ route('delete-dep' , '') }}/"+id,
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
                        renderAllDepartment();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນພະແນກ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection
{{-- ຈົບໜ້າຕ່າງຂໍ້ມູນພະແນກ --}}