@extends('layouts.app')

{{-- ໜ້າຕ່າງສະແດງຂໍ້ມູນການເລື່ອນຊັ້ນ --}}
@section('content')

{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນການເລື່ອນຊັ້ນ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ການເລື່ອນຊັ້ນ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນການເລື່ອນຊັ້ນ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ການເລື່ອນຊັ້ນ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Uprank_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນການເລື່ອນຊັ້ນ --}}
        <div class="card-body" id="Show_All_Uprank">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນການເລື່ອນຊັ້ນ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_Uprank_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນການເລື່ອນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Uprank_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ເປັນການເລື່ອນຊັ້ນ</label>
                    <select class="form-select" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                           <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                       @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="num_uprank" class="form-label">ເລກທີຂໍ້ຕົກລົງເລື່ອນຊັ້ນ</label>
                    <input type="text" name="num_uprank" class="form-control" maxlength="15" placeholder="........." required style="font-size: 12px;">
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_uprank" class="form-label">ວັນເດືອນປີເລື່ອນຊັ້ນ</label>
                    <input type="date" class="form-control" name="date_uprank" required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" name="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                        @foreach ($ranks as $rank)
                        <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                    @endforeach
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="sign_certifier" class="form-label">ຜູ້ເຊັນອະນຸມັດ</label>
                    <input type="text" class="form-control" name="sign_certifier" maxlength="30" placeholder="........." required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_certified" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_certified" class="form-control rounded-end" id="doc_certified-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_certified" id="doc_certified" required>
                    
                    </div>
                  </div>
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_Uprank_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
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
    <div class="modal fade" id="Edit_Uprank_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນການເລື່ອນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Uprank_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="uprank_id" id="uprank_id">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ເລື່ອນຊັ້ນໃຫ້ພະນັກງານ</label>
                    <select class="form-select" id="emp_id" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                       @foreach ($emps as $emp)
                           <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                       @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="num_uprank" class="form-label">ເລກທີຂໍ້ຕົກລົງເລື່ອນຊັ້ນ</label>
                    <input type="text" name="num_uprank" id="num_uprank" maxlength="15" class="form-control" placeholder="........." required style="font-size: 12px;">
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_uprank" class="form-label">ວັນເດືອນປີເລື່ອນຊັ້ນ</label>
                    <input type="date" class="form-control" name="date_uprank" id="date_uprank" required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" id="rank_id" name="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                        @endforeach
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="sign_certifier" class="form-label">ຜູ້ເຊັນອະນຸມັດ</label>
                    <input type="text" class="form-control" name="sign_certifier" id="sign_certifier" maxlength="30" placeholder="........." required style="font-size: 12px;">
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_certified2" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_certified2" class="form-control rounded-end" id="doc_certified-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_certified" id="doc_certified2">
                    <input type="hidden" class="form-control d-none" name="doc_certified_hidden" id="doc_certified_hidden">
                    
                    </div>
                  </div>
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_Uprank_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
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
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມເພີ່ມ
        $('#doc_certified').change(function(e) {
        let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_certified-label').text(fileName);
        });
        // ຈົບຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມເພີ່ມ

        //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມເພີ່ມຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
        $('#Add_Uprank_Form').on('reset', function() {
        $('#doc_certified-label').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມເພີ່ມຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ


        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມແກ້ໄຂ
        $('#doc_certified2').change(function(e) {
        let fileName2 = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_certified-label2').text(fileName2);
        });
        // ຈົບຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມແກ້ໄຂ


        //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມແກ້ໄຂຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
        $('#Edit_Uprank_Form').on('reset', function() {
        $('#doc_certified-label2').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຂໍ້ຕົກລົງເລື່ອນຊັ້ນໃນຟອມແກ້ໄຂຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ


        renderAllUprank(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການເລື່ອນຊັ້ນມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການເລື່ອນຊັ້ນມາສະແດງ
        function renderAllUprank(){
          $.ajax({
            url: "{{ route('render-uprank') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Uprank").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການເລື່ອນຊັ້ນມາສະແດງ
        


        // ຟັງຊັນຮັບຂໍ້ມູນການເລື່ອນຊັ້ນຈາກຟອມເພີ່ມ
        $("#Add_Uprank_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Uprank_btn").prop('disabled', true);
          $("#Add_Uprank_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-uprank') }}",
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
                  renderAllUprank();
                }
                $('#Add_Uprank_Modal').modal("hide");
                $("#Add_Uprank_Form")[0].reset();
                $("#Add_Uprank_btn").prop('disabled', false);
                $("#Add_Uprank_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Uprank_btn").prop('disabled', false);
              $("#Add_Uprank_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນການເລື່ອນຊັ້ນຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນການເລື່ອນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-uprank' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id").val(res.emp_id);
                $("#num_uprank").val(res.num_uprank);
                $("#date_uprank").val(res.date_uprank);
                $("#sign_certifier").val(res.sign_certifier);
                $("#doc_certified_hidden").val(res.doc_certified);
                $("#rank_id").val(res.rank_id);
                $("#uprank_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນການເລື່ອນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນການເລື່ອນຊັ້ນໄປອັບເດດ
          $("#Edit_Uprank_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Uprank_btn").prop('disabled', true);
            $("#Edit_Uprank_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-uprank')}}",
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
                  renderAllUprank();
                }
                $('#Edit_Uprank_Modal').modal("hide");
                $("#Edit_Uprank_Form")[0].reset();
                $("#Edit_Uprank_btn").prop('disabled', false);
                $("#Edit_Uprank_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Uprank_btn").prop('disabled', false);
              $("#Edit_Uprank_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນການເລື່ອນຊັ້ນໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນການເລື່ອນຊັ້ນ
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
                      url : "{{ route('delete-uprank' , '') }}/"+id,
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
                        renderAllUprank();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນການເລື່ອນຊັ້ນ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection