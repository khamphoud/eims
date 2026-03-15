@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງສະເໜີເລື່ອນຊັ້ນ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງສະເໜີເລື່ອນຊັ້ນ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Empofur_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ --}}
        <div class="card-body" id="Show_All_Empofur">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_Empofur_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Empofur_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</label>
                    <select class="form-select" name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}"> {{ $emp->flname }} </option>
                        @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" name="rank_id" id="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                        {{-- @foreach ($ranks as $rank)
                          <option value="{{ $rank->id }}"> {{ $rank->rank_name }} </option>
                        @endforeach --}}
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_up_rank" class="form-label">ວັນເດືອນປີເລື່ອນຊັ້ນລ່າສຸດ</label>
                    <input type="date" class="form-control" name="date_up_rank" id="date_up_rank" required style="font-size: 12px;">
                   
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_offeruprank" class="form-label">ວັນເດືອນປີສະເໜີເລື່ອນຊັ້ນ</label>
                    <input type="date" class="form-control" name="date_offeruprank" id="date_offeruprank" required style="font-size: 12px;">
                   
                  </div>
                  
                  <div class="col-6 fw-bold mb-2">
                    <label for="performance" class="form-label">ຜົນງານທີ່ຜ່ານມາ</label>
                    <textarea class="form-control" name="performance" maxlength="255" placeholder="........." required style="font-size: 12px;"></textarea>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ໃບສະເໜີເລື່ອນຊັ້ນ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_offeruprank" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_offeruprank" class="form-control rounded-end" id="doc_offeruprank-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_offeruprank" id="doc_offeruprank" required>
                    
                    </div>
                  </div>
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_Empofur_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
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
    <div class="modal fade" id="Edit_Empofur_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນພະນັກງານສະເໜີເລື່ອນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Empofur_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="empofur_id" id="empofur_id">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id2" class="form-label">ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</label>
                    <select class="form-select" id="emp_id2" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                        @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}"> {{ $emp->flname }} </option>
                        @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id2" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" id="rank_id2" name="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                      @foreach ($ranks as $rank)
                          <option value="{{ $rank->id }}"> {{ $rank->rank_name }} </option>
                      @endforeach
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_up_rank2" class="form-label">ວັນເດືອນປີເລື່ອນຊັ້ນລ່າສຸດ</label>
                    <input type="date" class="form-control" name="date_up_rank" id="date_up_rank2" required style="font-size: 12px;">
                   
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="date_offeruprank2" class="form-label">ວັນເດືອນປີສະເໜີເລື່ອນຊັ້ນ</label>
                    <input type="date" class="form-control" name="date_offeruprank" id="date_offeruprank2" required style="font-size: 12px;">
                   
                  </div>
                  
                  <div class="col-6 fw-bold mb-2">
                    <label for="performance" class="form-label">ຜົນງານທີ່ຜ່ານມາ</label>
                    <textarea class="form-control" name="performance" id="performance" maxlength="255" placeholder="........." required style="font-size: 12px;"></textarea>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ໃບສະເໜີເລື່ອນຊັ້ນ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_offeruprank2" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_offeruprank2" class="form-control rounded-end" id="doc_offeruprank-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_offeruprank" id="doc_offeruprank2">
                    <input type="hidden" class="form-control d-none" name="doc_offeruprank_hidden" id="doc_offeruprank_hidden">
                    
                    </div>
                  </div>
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_Empofur_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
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
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຢູ່ຟອມເພີ່ມ
        $('#doc_offeruprank').change(function(e) {
        let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_offeruprank-label').text(fileName);
        });
        //ເມື່ອລີເຊັດຟອມເພີ່ມໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Add_Empofur_Form').on('reset', function() {
          $("#rank_id").attr("disabled", true);
          $("#date_up_rank").attr("disabled", true);
        $('#doc_offeruprank-label').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        //ເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ຢູ່ຟອມແກ້ໄຂ
        $('#doc_offeruprank2').change(function(e) {
        let fileName2 = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_offeruprank-label2').text(fileName2);
        });
        //ເມື່ອລີເຊັດຟອມແກ້ໄຂໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Edit_Empofur_Form').on('reset', function() {
        $('#doc_offeruprank-label2').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 

        
        renderAllEmpofur(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນມາສະແດງ
        function renderAllEmpofur(){
          $.ajax({
            url: "{{ route('render-empofur') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Empofur").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນມາສະແດງ


        
        // ຟັງຊັນດຶງຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມເພີ່ມ

        $(document).ready(function(){
          $("#rank_id").attr("disabled", true);
          $("#date_up_rank").attr("disabled", true);
          $("#emp_id").on('change', function(){
          var id = $(this).val();
          $.ajax({
              url:"{{ route('getrank-empofur','') }}/"+id,
              method:"GET",
            success:function(data){
                var html = "<option value='' selected disabled>ເລືອກຊັ້ນ</option>";
                if($('#emp_id') != null)
                {
                  $("#rank_id").attr("disabled", false);
                  $("#date_up_rank").attr("disabled", false);
                  $("#date_up_rank").val(data.date_up_rank);
                  // $("#rank_id").val(data.rank_id);
                  
                  html += '<option value="'+ data.rank_id +'"selected>'+ data.rank_name +'</option>';
                }
                $("#rank_id").html(html);
                
            }
            
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມເພີ່ມ

        
    
        // ຟັງຊັນດຶງຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ

        $(document).ready(function(){
          $("#emp_id2").on('change', function(){
          var id = $(this).val();
          $.ajax({
              url:"{{ route('getrank-empofur','') }}/"+id,
              method:"GET",
            success:function(data){
                var html = "<option value='' selected disabled>ເລືອກຊັ້ນ</option>";
                if($('#emp_id2') != null)
                {
                            html += '<option value="'+ data.rank_id +'" selected>'+ data.rank_name +'</option>';
                }
                $("#rank_id2").html(html);
            }
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        


        // ຟັງຊັນຮັບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນຈາກຟອມເພີ່ມ
        $("#Add_Empofur_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Empofur_btn").prop('disabled', true);
          $("#Add_Empofur_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-empofur') }}",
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
                  renderAllEmpofur();
                }
                $('#Add_Empofur_Modal').modal("hide");
                $("#Add_Empofur_Form")[0].reset();
                $("#Add_Empofur_btn").prop('disabled', false);
                $("#Add_Empofur_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Empofur_btn").prop('disabled', false);
              $("#Add_Empofur_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-empofur' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id2").val(res.emp_id);
                $("#date_up_rank2").val(res.date_up_rank);
                $("#date_offeruprank2").val(res.date_offeruprank);
                $("#performance").val(res.performance);
                $("#doc_offeruprank_hidden").val(res.doc_offeruprank);
                $("#rank_id2").val(res.rank_id);
                $("#empofur_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໄປອັບເດດ
          $("#Edit_Empofur_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Empofur_btn").prop('disabled', true);
            $("#Edit_Empofur_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-empofur')}}",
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
                  renderAllEmpofur();
                }
                $('#Edit_Empofur_Modal').modal("hide");
                $("#Edit_Empofur_Form")[0].reset();
                $("#Edit_Empofur_btn").prop('disabled', false);
                $("#Edit_Empofur_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Empofur_btn").prop('disabled', false);
              $("#Edit_Empofur_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ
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
                      url : "{{ route('delete-empofur' , '') }}/"+id,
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
                        renderAllEmpofur();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນສະເໜີເລື່ອນຊັ້ນ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection