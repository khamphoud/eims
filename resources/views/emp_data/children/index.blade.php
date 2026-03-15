@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນລູກພະນັກງານ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນລູກພະນັກງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ລູກຂອງພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນລູກພະນັກງານ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ລູກຂອງພະນັກງານ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Child_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນລູກພະນັກງານ --}}
        <div class="card-body" id="Show_All_Child">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນລູກພະນັກງານ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_Child_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນລູກຂອງພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Child_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-6 fw-bold mb-2">
                    <label for="cname" class="form-label">ຊື່-ນາມສະກຸນລູກ</label>
                    <input type="text" name="cname"  class="form-control" placeholder="........." required style="font-size: 12px;">
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_b" class="form-label">ວັນເດືອນປີເກີດ</label>
                    <input type="date" class="form-control" name="date_b"  required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="career" class="form-label">ອາຊີບ</label>
                    <input type="text" class="form-control" name="career"  placeholder="........." required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="workplace" class="form-label">ບ່ອນປະຈໍາການ</label>
                    <input type="text" class="form-control" name="workplace"  placeholder="........." style="font-size: 12px;">
                   
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="address" class="form-label">ທີ່ຢູ່ປັດຈຸບັນ</label>
                    <textarea class="form-control" name="address"  placeholder="........." required style="font-size: 12px;"></textarea>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ເປັນລູກຂອງພະນັກງານ</label>
                    <select class="form-select"  name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                        @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="c_status" class="form-label">ສະຖານະ</label>
                    <select class="form-select"  name="c_status" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກສະຖານະ</option>
                        <option value="ເຂົ້າໃໝ່">ເຂົ້າໃໝ່</option>
                        <option value="ກິນເງິນ">ກິນເງິນ</option>
                        <option value="ປິດ">ປິດ</option>
                      </select>
                  </div>
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_Child_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
              </div>
            </div>
          </div>
              </form>
            </div>
          </div>
        </div>
     
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນ --}}


      <!-- ຟອມແກ້ໄຂ -->
    <div class="modal fade" id="Edit_Child_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນລູກຂອງພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Child_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="child_id" id="child_id">
                  <div class="col-6 fw-bold mb-2">
                    <label for="cname" class="form-label">ຊື່-ນາມສະກຸນລູກ</label>
                    <input type="text" name="cname" id="cname"  class="form-control" placeholder="........." required style="font-size: 12px;">
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_b" class="form-label">ວັນເດືອນປີເກີດ</label>
                    <input type="date" class="form-control" name="date_b" id="date_b"  required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="career" class="form-label">ອາຊີບ</label>
                    <input type="text" class="form-control" name="career" id="career"  placeholder="........." required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="workplace" class="form-label">ບ່ອນປະຈໍາການ</label>
                    <input type="text" class="form-control" name="workplace" id="workplace"  placeholder="........." style="font-size: 12px;">
                   
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="address" class="form-label">ທີ່ຢູ່ປັດຈຸບັນ</label>
                    <textarea class="form-control" name="address" id="address"  placeholder="........." required style="font-size: 12px;"></textarea>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ເປັນລູກຂອງພະນັກງານ</label>
                    <select class="form-select"  name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                        @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="c_status" class="form-label">ສະຖານະ</label>
                    <select class="form-select"  name="c_status" id="c_status" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກສະຖານະ</option>
                        <option value="ເຂົ້າໃໝ່">ເຂົ້າໃໝ່</option>
                        <option value="ກິນເງິນ">ກິນເງິນ</option>
                        <option value="ປິດ">ປິດ</option>
                      </select>
                  </div>
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_Child_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                      <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                    </div>
                    </div>
                  </div>
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        
        renderAllChild(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນມາສະແດງ


        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນລູກພະນັກງານມາສະແດງ
        function renderAllChild(){
          $.ajax({
            url: "{{ route('render-child') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Child").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນລູກພະນັກງານມາສະແດງ
        


        // ຟັງຊັນຮັບຂໍ້ມູນລູກພະນັກງານຈາກຟອມເພີ່ມ
        $("#Add_Child_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Child_btn").prop('disabled', true);
          $("#Add_Child_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-child') }}",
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
                  renderAllChild();
                }
                $('#Add_Child_Modal').modal("hide");
                $("#Add_Child_Form")[0].reset();
                $("#Add_Child_btn").prop('disabled', false);
                $("#Add_Child_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Child_btn").prop('disabled', false);
              $("#Add_Child_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນລູກພະນັກງານຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນລູກພະນັກງານມາສະແດງໃນຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-child' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id").val(res.emp_id);
                $("#c_status").val(res.c_status);
                $("#cname").val(res.cname);
                $("#date_b").val(res.date_b);
                $("#career").val(res.career);
                $("#workplace").val(res.workplace);
                $("#address").val(res.address);
                $("#child_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນລູກພະນັກງານມາສະແດງໃນຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນລູກພະນັກງານໄປອັບເດດ
          $("#Edit_Child_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Child_btn").prop('disabled', true);
            $("#Edit_Child_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-child')}}",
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
                  renderAllChild();
                }
                $('#Edit_Child_Modal').modal("hide");
                $("#Edit_Child_Form")[0].reset();
                $("#Edit_Child_btn").prop('disabled', false);
                $("#Edit_Child_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Child_btn").prop('disabled', false);
              $("#Edit_Child_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນລູກພະນັກງານໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນລູກພະນັກງານ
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
                      url : "{{ route('delete-child' , '') }}/"+id,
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
                        renderAllChild();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນລູກພະນັກງານ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection