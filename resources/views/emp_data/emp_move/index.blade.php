@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ການຍົກຍ້າຍພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ການຍົກຍ້າຍພະນັກງານ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Empmove_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ --}}
        <div class="card-body" id="Show_All_Empmove">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_Empmove_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel" >ເພີ່ມຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Empmove_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id" class="form-label">ຍົກຍ້າຍພະນັກງານ</label>
                    <select class="form-select" name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                       @foreach ($emps as $emp)
                           <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                       @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" name="rank_id" id="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                        {{-- @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                        @endforeach --}}
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="from_dep" class="form-label">ຈາກພະແນກ</label>
                    <select class="form-select" name="from_dep" id="from_dep" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກພະແນກ</option>
                    {{-- @foreach ($deps as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->dep_name }}</option>
                    @endforeach --}}
                    </select>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="to_dep" class="form-label">ໄປພະແນກ</label>
                    <select class="form-select" name="to_dep" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກພະແນກ</option>
                    @foreach ($deps as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->dep_name }}</option>
                    @endforeach
                    </select>
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງຍົກຍ້າຍ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_move" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_move" class="form-control rounded-end" id="doc_move-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_move" id="doc_move" required>
                    
                    </div>
                  </div>
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_Empmove_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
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
    <div class="modal fade" id="Edit_Empmove_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-lg">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນການຍົກຍ້າຍພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Empmove_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="empmove_id" id="empmove_id">
                  <div class="col-6 fw-bold mb-2">
                    <label for="emp_id2" class="form-label">ຍົກຍ້າຍພະນັກງານ</label>
                    <select class="form-select" id="emp_id2" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກພະນັກງານ</option>
                       @foreach ($emps as $emp)
                           <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                       @endforeach
                      </select>
                      
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="rank_id2" class="form-label">ຊັ້ນ</label>
                    <select class="form-select" id="rank_id2" name="rank_id" aria-label="Default select example" required style="font-size: 12px;">
                        <option selected disabled value="">ເລືອກຊັ້ນ</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                        @endforeach
                      </select>
                     
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="from_dep2" class="form-label">ຈາກພະແນກ</label>
                    <select class="form-select" name="from_dep" id="from_dep2" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກພະແນກ</option>
                    @foreach ($deps as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->dep_name }}</option>
                    @endforeach
                    </select>
                    
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label for="to_dep" class="form-label">ໄປພະແນກ</label>
                    <select class="form-select" name="to_dep" id="to_dep" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກພະແນກ</option>
                    @foreach ($deps as $dep)
                    <option value="{{ $dep->id }}">{{ $dep->dep_name }}</option>
                    @endforeach
                    </select>
                  </div>
                  <div class="col-6 fw-bold mb-2">
                    <label class="form-label">ໄຟລ໌ຂໍ້ຕົກລົງຍົກຍ້າຍ</label>
                    <div class="input-group custom-file-button">
                    <label for="doc_move2" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                    <label for="doc_move2" class="form-control rounded-end" id="doc_move-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                    <input type="file" class="form-control d-none" name="doc_move" id="doc_move2">
                    <input type="hidden" class="form-control d-none" name="doc_move_hidden" id="doc_move_hidden">
                    
                    </div>
                  </div>
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_Empmove_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                      <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                    </div>
                    </div>
                  </div>
          </form>
        </div>
      </div>
    </div>
      {{-- ຟອມແກ້ໄຂຂໍ້ມູນ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃນຟອມເພີ່ມ
        $('#doc_move').change(function(e) {
        let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_move-label').text(fileName);
        });
        //ຟັງຊັນເມື່ອລີເຊັດຟອມເພີ່ມໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Add_Empmove_Form').on('reset', function() {
          $("#rank_id").attr("disabled", true);
          $("#from_dep").attr("disabled", true);
        $('#doc_move-label').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃນຟອມແກ້ໄຂ
        $('#doc_move2').change(function(e) {
        let fileName2 = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_move-label2').text(fileName2);
        });
        //ຟັງຊັນເມື່ອລີເຊັດຟອມແກ້ໄຂໃຫ້ input ໄຟລ໌ ຄືນຄ່າເດີມ
        $('#Edit_Empmove_Form').on('reset', function() {
        $('#doc_move-label2').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 

        
        renderAllEmpmove(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານມາສະແດງ


        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານມາສະແດງ
        function renderAllEmpmove(){
          $.ajax({
            url: "{{ route('render-empmove') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Empmove").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານມາສະແດງ
        


          // ຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມເພີ່ມ

          $(document).ready(function(){
          $("#rank_id").attr("disabled", true);
          $("#from_dep").attr("disabled", true);
          $("#emp_id").on('change', function(){
          var id = $(this).val();
          $.ajax({
              url:"{{ route('getdep-empmove','') }}/"+id,
              method:"GET",
            success:function(data){
                var rank = "<option value='' selected disabled>ເລືອກຊັ້ນ</option>";
                var dep = "<option value='' selected disabled>ເລືອກພະແນກ</option>";
                if($('#emp_id') != null)
                {
                  $("#rank_id").attr("disabled", false);
                  $("#from_dep").attr("disabled", false);
                  
                  rank += '<option value="'+ data.rank_id +'"selected>'+ data.rank_name +'</option>';
                  dep += '<option value="'+ data.dep_id +'"selected>'+ data.dep_name +'</option>';
                }
                $("#rank_id").html(rank);
                $("#from_dep").html(dep);
                
            }
            
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມເພີ່ມ


          // ຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ

          $(document).ready(function(){
          // $("#rank_id").attr("disabled", true);
          // $("#from_dep").attr("disabled", true);
          $("#emp_id2").on('change', function(){
          var id = $(this).val();
          $.ajax({
              url:"{{ route('getdep-empmove','') }}/"+id,
              method:"GET",
            success:function(data){
                var rank = "<option value='' selected disabled>ເລືອກຊັ້ນ</option>";
                var dep = "<option value='' selected disabled>ເລືອກພະແນກ</option>";
                if($('#emp_id2') != null)
                {
                  // $("#rank_id").attr("disabled", false);
                  // $("#from_dep").attr("disabled", false);
                  
                  rank += '<option value="'+ data.rank_id +'"selected>'+ data.rank_name +'</option>';
                  dep += '<option value="'+ data.dep_id +'"selected>'+ data.dep_name +'</option>';
                }
                $("#rank_id2").html(rank);
                $("#from_dep2").html(dep);
                
            }
            
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ

        

        // ຟັງຊັນຮັບຂໍ້ມູນການຍົກຍ້າຍພະນັກງານຈາກຟອມເພີ່ມ
        $("#Add_Empmove_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Empmove_btn").prop('disabled', true);
          $("#Add_Empmove_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-empmove') }}",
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
                  renderAllEmpmove();
                }
                $('#Add_Empmove_Modal').modal("hide");
                $("#Add_Empmove_Form")[0].reset();
                $("#Add_Empmove_btn").prop('disabled', false);
                $("#Add_Empmove_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Empmove_btn").prop('disabled', false);
              $("#Add_Empmove_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນການຍົກຍ້າຍພະນັກງານຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-empmove' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id2").val(res.emp_id);
                $("#rank_id2").val(res.rank_id);
                $("#from_dep2").val(res.from_dep);
                $("#to_dep").val(res.to_dep);
                $("#doc_move_hidden").val(res.doc_move);
                $("#empmove_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນມາສະແດງຢູ່ຟອມແກ້ໄຂ


          // ຟັງຊັນສົ່ງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໄປອັບເດດ
          $("#Edit_Empmove_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Empmove_btn").prop('disabled', true);
            $("#Edit_Empmove_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-empmove')}}",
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
                  renderAllEmpmove();
                }
                $('#Edit_Empmove_Modal').modal("hide");
                $("#Edit_Empmove_Form")[0].reset();
                $("#Edit_Empmove_btn").prop('disabled', false);
                $("#Edit_Empmove_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Empmove_btn").prop('disabled', false);
              $("#Edit_Empmove_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນການຍົກຍ້າຍພະນັກງານໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນການຍົກຍ້າຍ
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
                      url : "{{ route('delete-empmove' , '') }}/"+id,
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
                        renderAllEmpmove();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນການຍົກຍ້າຍ
      </script>
      {{--ຈົບຄຳສັ່ງ JQuery --}}


@endsection