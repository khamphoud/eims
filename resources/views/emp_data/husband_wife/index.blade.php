@extends('layouts.app')

{{-- ໜ້າຕ່າງສະແດງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ຜົວ-ເມຍຂອງພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ຜົວ-ເມຍຂອງພະນັກງານ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Husband_Wife_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ --}}
        <div class="card-body" id="Show_All_Husband_Wife">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນ -->
    <div class="modal fade" id="Add_Husband_Wife_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-xl">
        <div class="modal-content">
          <div class="modal-header bg-primary">
            <h6 class="modal-title fw-bold text-white" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Husband_Wife_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="row">
                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="hwname" class="form-label">ຊື່-ນາມສະກຸນຜົວ/ເມຍ</label>
                        <input type="text" name="hwname" class="form-control" maxlength="30" placeholder="........." required style="font-size: 12px;">
                         
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_b" class="form-label">ວັນເດືອນປີເກີດ</label>
                        <input type="date" class="form-control" name="date_b" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="ethicity" class="form-label">ຊົນເຜົ່າ</label>
                        <input type="text" class="form-control" name="ethicity" maxlength="10" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="career" class="form-label">ອາຊີບ</label>
                        <input type="text" class="form-control" name="career" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="workplace" class="form-label">ບ່ອນປະຈໍາການ</label>
                        <input type="text" class="form-control" name="workplace" maxlength="50" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="address" class="form-label">ທີ່ຢູ່ປັດຈຸບັນ</label>
                        <textarea class="form-control" name="address" maxlength="255" placeholder="........." required style="font-size: 12px;"></textarea>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="num_marriage" class="form-label">ເລກທີອະນຸຍາດສ້າງຄອບຄົວ</label>
                        <input type="text" class="form-control" name="num_marriage" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="hw_status" class="form-label">ສະຖານະ</label>
                        <select name="hw_status" class="form-select" required style="font-size: 12px;">
                          <option value="" disabled selected>ເລືອກສະຖານະ</option>
                          <option value="ເຂົ້າໃໝ່">ເຂົ້າໃໝ່</option>
                          <option value="ກິນເງິນ">ກິນເງິນ</option>
                          <option value="ປິດ">ປິດ</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_m" class="form-label">ວັນເດືອນປີສ້າງຄອບຄົວ</label>
                        <input type="date" class="form-control" name="date_marriage" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="emp_id" class="form-label">ເປັນຜົວ-ເມຍຂອງພະນັກງານ</label>
                        <select class="form-select" name="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກພະນັກງານ</option>
                            @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                            @endforeach
                          </select>
                          
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label class="form-label">ໄຟລ໌ໃບອະນຸຍາດສ້າງຄອບຄົວ</label>
                        <div class="input-group custom-file-button">
                        <label for="doc_marriage" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                        <label for="doc_marriage" class="form-control rounded-end" id="doc_marriage-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                        <input type="file" class="form-control d-none" name="doc_marriage" id="doc_marriage" required>
                        
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  
              </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="submit" id="Add_Husband_Wife_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
              </div>
            </div>
          </div>
              </form>
            </div>
          </div>
        </div>
     
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນ --}}


      <!--ຟອມແກ້ໄຂຂໍ້ມູນ -->
    <div class="modal fade" id="Edit_Husband_Wife_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-xl">
        <div class="modal-content">
          <div class="modal-header  bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Husband_Wife_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <div class="row">
                  <input type="hidden" name="huswi_id" id="huswi_id">

                  <div class="col-4">
                    <div class="form-group callout px-2">

                      <div class="col-12 fw-bold mb-2">
                        <label for="hwname" class="form-label">ຊື່-ນາມສະກຸນຜົວ/ເມຍ</label>
                        <input type="text" name="hwname" id="hwname" class="form-control" maxlength="30" placeholder="........." required style="font-size: 12px;">
                         
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_b" class="form-label">ວັນເດືອນປີເກີດ</label>
                        <input type="date" class="form-control" name="date_b" id="date_b" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="ethicity" class="form-label">ຊົນເຜົ່າ</label>
                        <input type="text" class="form-control" name="ethicity" id="ethicity" maxlength="10" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="career" class="form-label">ອາຊີບ</label>
                        <input type="text" class="form-control" name="career" id="career" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="workplace" class="form-label">ບ່ອນປະຈໍາການ</label>
                        <input type="text" class="form-control" name="workplace" id="workplace" maxlength="50" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="address" class="form-label">ທີ່ຢູ່ປັດຈຸບັນ</label>
                        <textarea class="form-control" name="address" id="address" maxlength="255" placeholder="........." required style="font-size: 12px;"></textarea>
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="num_marriage" class="form-label">ເລກທີອະນຸຍາດສ້າງຄອບຄົວ</label>
                        <input type="text" class="form-control" name="num_marriage" id="num_marriage" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="hw_status" class="form-label">ສະຖານະ</label>
                        <select name="hw_status" id="hw_status" class="form-select" required style="font-size: 12px;">
                          <option value="" disabled selected>ເລືອກສະຖານະ</option>
                          <option value="ເຂົ້າໃໝ່">ເຂົ້າໃໝ່</option>
                          <option value="ກິນເງິນ">ກິນເງິນ</option>
                          <option value="ປິດ">ປິດ</option>
                        </select>
                      </div>
                    </div>
                  </div>
                 
                  <div class="col-4">
                    <div class="form-group callout px-2">
                      <div class="col-12 fw-bold mb-2">
                        <label for="date_m" class="form-label">ວັນເດືອນປີສ້າງຄອບຄົວ</label>
                        <input type="date" class="form-control" name="date_marriage" id="date_marriage" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label for="emp_id" class="form-label">ເປັນຜົວ-ເມຍຂອງພະນັກງານ</label>
                        <select class="form-select" name="emp_id" id="emp_id" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກພະນັກງານ</option>
                            @foreach ($emps as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->flname }}</option>
                            @endforeach
                          </select>
                          
                      </div>
                      <div class="col-12 fw-bold mb-2">
                        <label class="form-label">ໄຟລ໌ໃບອະນຸຍາດສ້າງຄອບຄົວ</label>
                        <div class="input-group custom-file-button">
                        <label for="doc_marriage" class="input-group-text" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                        <label for="doc_marriage" class="form-control rounded-end" id="doc_marriage-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                        <input type="file" class="form-control d-none" name="doc_marriage" id="doc_marriage2">
                        <input type="hidden" class="form-control d-none" name="doc_marriage_hidden" id="doc_marriage_hidden" required>
                        
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  
                    </div>
                  <div class="col-12">
                    <hr>
                    <div class="form-group float-end">
                      <button type="submit" id="Edit_Husband_Wife_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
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
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃບອະນຸຍາດສ້າງຄອບຄົວໃນຟອມເພີ່ມ
        $('#doc_marriage').change(function(e) {
        let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_marriage-label').text(fileName);
        });
        // ຈົບຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃບອະນຸຍາດສ້າງຄອບຄົວຟອມເພີ່ມ


        //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ໃບອະນຸຍາດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກໃນຟອມເພີ່ມ
        $('#Add_Husband_Wife_Form').on('reset', function() {
        $('#doc_marriage-label').text('ຍັງບໍ່ມີໄຟລ໌');
        }); 
        // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ໃບອະນຸຍາດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກຟອມເພີ່ມ


        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃບອະນຸຍາດໃນຟອມແກ້ໄຂ
        $('#doc_marriage2').change(function(e) {
        let fileName2 = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
        $('#doc_marriage-label2').text(fileName2);
        });
        // ຈົບຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ໃບອະນຸຍາດໃນຟອມແກ້ໄຂ


        //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ໃບອະນຸຍາດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກໃນຟອມແກ້ໄຂ
        $('#Edit_Husband_Wife_Form').on('reset', function() {
        $('#doc_marriage-label2').text('ຍັງບໍ່ມີໄຟລ໌');
        });
        // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ໃບອະນຸຍາດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກໃນຟອມແກ້ໄຂ


        renderAllHusban_Wife(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ


        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານມາສະແດງ
        function renderAllHusban_Wife(){
          $.ajax({
            url: "{{ route('render-huswi') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Husband_Wife").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານມາສະແດງ
        


        // ຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມບຂອງພະນັກງານຈາກຟອມເພີ່ມ
        $("#Add_Husband_Wife_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Husband_Wife_btn").prop('disabled', true);
          $("#Add_Husband_Wife_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-huswi') }}",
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
                  renderAllHusban_Wife();
                }
                $('#Add_Husband_Wife_Modal').modal("hide");
                $("#Add_Husband_Wife_Form")[0].reset();
                $("#Add_Husband_Wife_btn").prop('disabled', false);
                $("#Add_Husband_Wife_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Husband_Wife_btn").prop('disabled', false);
              $("#Add_Husband_Wife_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມບຂອງພະນັກງານຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-huswi' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#emp_id").val(res.emp_id);
                $("#hw_status").val(res.hw_status);
                $("#hwname").val(res.hwname);
                $("#date_b").val(res.date_b);
                $("#ethicity").val(res.ethicity);
                $("#num_marriage").val(res.num_marriage);
                $("#doc_marriage_hidden").val(res.doc_marriage);
                $("#date_marriage").val(res.date_marriage);
                $("#career").val(res.career);
                $("#workplace").val(res.workplace);
                $("#address").val(res.address);
                $("#huswi_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານໄປອັບເດດ
          $("#Edit_Husband_Wife_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Husband_Wife_btn").prop('disabled', true);
            $("#Edit_Husband_Wife_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-huswi')}}",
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
                  renderAllHusban_Wife();
                }
                $('#Edit_Husband_Wife_Modal').modal("hide");
                $("#Edit_Husband_Wife_Form")[0].reset();
                $("#Edit_Husband_Wife_btn").prop('disabled', false);
                $("#Edit_Husband_Wife_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Husband_Wife_btn").prop('disabled', false);
              $("#Edit_Husband_Wife_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານໄປອັບເດດ


          //ຟັງຊັນລົບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ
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
                      url : "{{ route('delete-huswi' , '') }}/"+id,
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
                        renderAllHusban_Wife();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນຜົວ-ເມຍຂອງພະນັກງານ
      </script>
      {{-- ຄຳສັ່ງ JQuery --}}


@endsection