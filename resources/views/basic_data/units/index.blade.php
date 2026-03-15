@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນໜ່ວຍງານ --}}
@section('content')
{{-- ສ່ວນຫົວຂໍ້ໜ້າຕ່າງໜ່ວຍງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພື້ນຖານ</li>
        <li class="breadcrumb-item active">ໜ່ວຍງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນຫົວຂໍ້ໜ້າຕ່າງໜ່ວຍງານ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #F1B04C">
          <span><h6 class="fw-bold text-dark">ໜ່ວຍງານ</h6></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Unit_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນໜ່ວຍງານ --}}
        <div class="card-body" id="Show_All_Unit">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນໜ່ວຍງານ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນໜ່ວຍງານ -->
    <div class="modal fade" id="Add_Unit_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນໜ່ວຍງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Unit_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="col-12 mb-2">
                  <label for="unit_name" class="form-label fw-bold">ຊື່ໜ່ວຍງານ</label>
                  <input type="text" class="form-control" name="unit_name" maxlength="90" placeholder="........." required style="font-size: 12px;">
                 
              </div>
              <div class="col-12 mb-2">
                  <label for="dep_id" class="form-label fw-bold">ເລືອກພະແນກ</label>
                  <select class="form-select" name="dep_id" aria-label="Default select example" required style="font-size: 12px;">
                    <option value="" disabled selected>ກົດເລືອກພະແນກ</option>
                    @foreach ($deps as $dep)
                    <option value="{{$dep->id}}">{{$dep->dep_name}}</option>
                    @endforeach
                  </select>
                 
              </div>
              <div class="col-12">
                <hr>
                <div class="form-group float-end">
                  <button type="submit" id="Add_Unit_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
              <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                </div>
              </div>
            </div>
            
          </form>
        </div>
      </div>
    </div>
      {{-- ຟອມເພີ່ມຂໍ້ມູນໜ່ວຍງານ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນຊັ້ນ -->
    <div class="modal fade" id="Edit_Unit_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນໜ່ວຍງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Unit_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="unit_id" id="unit_id">
                <div class="col-12 mb-2">
                  <label for="unit_name" class="form-label fw-bold">ຊື່ໜ່ວຍງານ</label>
                  <input type="text" class="form-control" name="unit_name" id="unit_name" maxlength="90" placeholder="........." required style="font-size: 12px;">
                  
                </div>
                <div class="col-12 mb-2">
                  <label for="dep_id" class="form-label fw-bold">ເລືອກພະແນກ</label>
                  <select class="form-select" id="dep_id" name="dep_id" aria-label="Default select example" required style="font-size: 12px;">
                    <option selected disabled value="">ກົດເລືອກພະແນກ</option>
                    @foreach ($deps as $dep)
                    <option value="{{$dep->id}}">{{$dep->dep_name}}</option>
                    @endforeach
                  </select>
                  
                </div>
                <div class="col-12">
                  <hr>
                  <div class="form-group float-end">
                    <button type="submit" id="Edit_Unit_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                  </div>
                </div>
              </div>

          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂຂໍ້ມູນຊັ້ນ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        
        renderAllUnit(); //ການເອີ້ນໃຊ້ຟັງຊັ້ນດຶງຕາຕະລາງຂໍ້ມູນໜ່ວຍງານອອກມາສະແດງ

        //ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນໜ່ວຍງານອອກມາສະແດງ
        function renderAllUnit(){
          $.ajax({
            url: "{{ route('render-unit') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Unit").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນໜ່ວຍງານອອກມາສະແດງ
        
      

        // ຟັງຊັນຮັບຂໍ້ມູນໜ່ວຍງານຈາກຟອມເພີ່ມ
        $("#Add_Unit_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Unit_btn").prop('disabled', true);
          $("#Add_Unit_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-unit') }}",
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
                  renderAllUnit();
                }
                $('#Add_Unit_Modal').modal("hide");
                $("#Add_Unit_Form")[0].reset();
                $("#Add_Unit_btn").prop('disabled', false);
                $("#Add_Unit_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Unit_btn").prop('disabled', false);
              $("#Add_Unit_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນໜ່ວຍງານຈາກຟອມເພີ່ມ

        // ຟັງຊັນຮັບຂໍ້ມູນໜ່ວຍງານມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-unit' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#unit_name").val(res.unit_name);
                $("#dep_id").val(res.dep_id);
                $("#unit_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນໜ່ວຍງານມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນໜ່ວຍງານໄປອັບເດດ
          $("#Edit_Unit_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Unit_btn").prop('disabled', true);
            $("#Edit_Unit_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-unit')}}",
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
                  renderAllUnit();
                }
                $('#Edit_Unit_Modal').modal("hide");
                $("#Edit_Unit_Form")[0].reset();
                $("#Edit_Unit_btn").prop('disabled', false);
                $("#Edit_Unit_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Unit_btn").prop('disabled', false);
              $("#Edit_Unit_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນໜ່ວຍງານໄປອັບເດດ

          //ຟັງຊັນລົບຂໍ້ມູນໜ່ວຍງານ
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
                      url : "{{ route('delete-unit' , '') }}/"+id,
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
                        renderAllUnit();
                      }
                  });
                }
              });
          });
          // ຈົຍຟັງຊັນລົບຂໍ້ມູນໜ່ວຍງານ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection