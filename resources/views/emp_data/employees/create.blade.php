@extends('layouts.app')

{{-- ໜ້າຕ່າງຟອມເພີ່ມຂໍ້ມູນພະນັກງານ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງເພີ່ມຂໍ້ມູນພະນັກງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item"><a href="{{ route('index-emp') }}">ພະນັກງານ</a></li>
        <li class="breadcrumb-item active">ເພີ່ມຂໍ້ມູນພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງເພີ່ມຂໍ້ມູນພະນັກງານ -->


  

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-info">
            <span><h6 class="fw-bold text-dark">ເພີ່ມຂໍ້ມູນພະນັກງານ</h6></span>
            <span>
              <a href="{{ route('index-emp') }}" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                  <i class="bi bi-arrow"></i> <span>ກັບຄືນ</span>
              </a>
            </span>
        </div>
        <div class="card-body mt-4">
            <div class="d-flex justify-content-center">
              {{-- ຟອມເພີ່ມຂໍ້ມູນ --}}
            <form action="{{ route('store-emp') }}" method="POST" id="Add_Employee_Form" class="row g-3" enctype='multipart/form-data'>
              @csrf
                  <div class="row">
                    <div class="col-2" align="center">
                      <div class="form-group callout px-2">
                      <div class="col-12">
                        <img src="{{ asset('assets/img/messages-3.jpg') }}" alt="" id="ShowImage" width="120" height="140" class="img-fluid">
                        <label for="image" class="form-label btn btn-info btn-sm mt-2" role="button" style="font-size: 12px;"><i class="bi bi-plus"></i> ເລືອກຮູບ</label>
                          <input type="file" class="form-control d-none" name="image" value="{{ old('image') }}" id="image" accept=".png, .jpg, .jpeg" onchange="loadFile(event)">
                    </div>
                    
                    
                    
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ໄຟລ໌ປະຫວັດ</label>
                      <div class="input-group custom-file-button">
                      <label for="CV" class="input-group-text form CV" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                      <label for="CV" class="form-control rounded-end form text-nowrap" id="CV-label" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                      <input type="file" class="form-control d-none" name="CV" value="{{ old('CV') }}" id="CV">
                    </div>
                  </div>
                  <div class="col-12 mb-2">
                    <label for="date_backup" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າພັກສຳຮອງ</label>
                    <input type="date" class="form-control form" name="date_backup" value="{{ old('date_backup') }}" style="font-size: 12px;">
                    
                  </div>
                  <div class="col-12 mb-2">
                    <label for="date_perfect" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າພັກສົມບູນ</label>
                    <input type="date" class="form-control form" name="date_perfect" value="{{ old('date_perfect') }}" style="font-size: 12px;">
                    
                  </div>
                  </div>
                </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                    <div class="col-12 mb-2">
                      <label for="flname" class="form-label label" style="font-size: 12px;">ຊື່-ນາມສະກຸນ</label>
                      <input type="text" class="form-control form" name="flname" value="{{ old('flname') }}" maxlength="50" placeholder="........." required style="font-size: 12px;">
                    </div>
                    <div class="col-12 mb-2">
                      <label for="rank_id" class="form-label label" style="font-size: 12px;">ຊັ້ນ</label>
                      <select class="form-select form" name="rank_id" required style="font-size: 12px;">
                      <option value="" selected disabled>ເລືອກຊັ້ນ</option>
                      @foreach ($ranks as $rank)
                      <option value="{{ $rank->id }}">{{ $rank->rank_name }}</option>
                      @endforeach
                      </select>
                      
                    </div>
                    <div class="col-12 mb-2">
                      <label for="ethnicity" class="form-label label" style="font-size: 12px;">ຊົນເຜົ່າ</label>
                      <input type="text" class="form-control form" name="ethnicity" value="{{ old('ethnicity') }}" maxlength="10" placeholder="........." required style="font-size: 12px;">
                       
                    </div>
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ສະຖານະ</label><br>
                      <div class="form-check">
                      <input type="radio" name="status" value="ໂສດ" id="ໂສດ" class="d-none">
                      <label for="ໂສດ" class="btn btn-outline-success btn-sm radio-label form" style="font-size: 12px;">ໂສດ</label>
                      <input type="radio" name="status" value="ແຕ່ງງານ" id="ແຕ່ງງານ" class="d-none">
                      <label for="ແຕ່ງງານ" class="btn btn-outline-danger btn-sm radio-label form" style="font-size: 12px;">ແຕ່ງງານ</label>
                    </div>
                    </div>
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ເພດ</label><br>
                      <div class="form-check">
                      <input type="radio" name="gender" value="f" id="f" class="d-none">
                      <label for="f" class="btn btn-outline-danger btn-sm form fm" style="font-size: 12px;">ຍິງ</label>
                      <input type="radio" name="gender" value="m" id="m" class="d-none">
                      <label for="m" class="btn btn-outline-primary btn-sm form fm" style="font-size: 12px;">ຊາຍ</label>
                    </div>
                    </div>
                    <div class="col-12 mb-2">
                      <label for="date_Y" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າຊາວໜຸ່ມ</label>
                      <input type="date" class="form-control form" name="date_Y" value="{{ old('date_Y') }}" required style="font-size: 12px;">
                      
                    </div>
                    <div class="col-12 mb-2">
                      <label for="date_W" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າແມ່ຍິງ</label>
                      <input type="date" class="form-control form" name="date_W" value="{{ old('date_W') }}" style="font-size: 12px;">
                      
                    </div>
                  </div>
                </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="date_B" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເກີດ</label>
                        <input type="date" class="form-control form" name="date_B" value="{{ old('date_B') }}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_R" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າການປະຕິວັດ</label>
                        <input type="date" class="form-control form" name="date_R" value="{{ old('date_R') }}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_P" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າຕຳຫຼວດ</label>
                        <input type="date" class="form-control form" name="date_P" value="{{ old('date_P') }}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_S" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າທະຫານ</label>
                        <input type="date" class="form-control form" name="date_S" value="{{ old('date_S') }}" style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_up_rank" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເລື່ອນຊັ້ນ</label>
                        <input type="date" class="form-control form" name="date_up_rank" value="{{ old('date_up_rank') }}" required style="font-size: 12px;">
                       
                      </div>
                      <div class="col-12 mb-2">
                        <label for="num_up_rank" class="form-label label" style="font-size: 12px;">ເລກທີເລື່ອນຊັ້ນ</label>
                        <input type="text" class="form-control form" name="num_up_rank" value="{{ old('num_up_rank') }}" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="dep_id" class="form-label label" style="font-size: 12px;">ພະແນກ</label>
                        <select class="form-select form" name="dep_id" id="dep_id" required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກພະແນກ</option>
                        @foreach ($deps as $dep)
                        <option value="{{ $dep->id }}">{{ $dep->dep_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="unit_id" class="form-label label" style="font-size: 12px;">ໜ່ວຍງານ</label>
                        <select class="form-select form" name="unit_id" id="unit_id" required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກໜ່ວຍງານ</option>
                        
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="pop_id" class="form-label label" style="font-size: 12px;">ຕຳແໜ່ງພັກ</label>
                        <select class="form-select form" name="pop_id" required style="font-size: 12px;">
                        <option value="" selected>ເລືອກຕຳແໜ່ງ</option>
                        @foreach ($pops as $pop)
                        <option value="{{ $pop->id }}">{{ $pop->pop_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="pol_id" class="form-label label" style="font-size: 12px;">ຕຳແໜ່ງລັດ</label>
                        <select class="form-select form" name="pol_id[]" multiple required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກຕຳແໜ່ງ</option>
                        @foreach ($pols as $pol)
                        <option value="{{ $pol->id }}">{{ $pol->pol_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="emp_status" class="form-label label" style="font-size: 12px;">ສະຖານະພະນັກງານ</label>
                        <select class="form-select form" name="emp_status" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກສະຖານະ</option>
                            <option value="ເຂົ້າໃໝ່">ເຂົ້າໃໝ່</option>
                            <option value="ປະຈໍາການ">ປະຈໍາການ</option>
                            <option value="ໄປຮຽນ">ໄປຮຽນ</option>
                            <option value="ໂຈະຊັ້ນ">ໂຈະຊັ້ນ</option>
                            <option value="ປົດປະຈຳການ">ປົດປະຈຳການ</option>
                          </select>
                        </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="rank_theory" class="form-label label" style="font-size: 12px;">ລະດັບທິດສະດີ</label>
                        <input type="text" class="form-control form" name="rank_theory" value="{{ old('rank_theory') }}" maxlength="12" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="rank_culture" class="form-label label" style="font-size: 12px;">ລະດັບວັດທະນະທຳ</label>
                        <input type="text" class="form-control form" name="rank_culture" value="{{ old('rank_culture') }}" maxlength="3" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="foreign_language" class="form-label label" style="font-size: 12px;">ພາສາຕ່າງປະເທດ</label>
                        <input type="text" class="form-control form" name="foreign_language" value="{{ old('foreign_language') }}" maxlength="50" placeholder="........." style="font-size: 12px;">
                      </div>
                      <div class="col-12 mb-2">
                        <label for="subject_name" class="form-label label" style="font-size: 12px;">ວິຊາສະເພາະ</label>
                        <input type="text" class="form-control form" name="subject_name" value="{{ old('subject_name') }}" maxlength="100" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="edu_rank" class="form-label label" style="font-size: 12px;">ລະດັບວິຊາສະເພາະ</label>
                        <input type="text" class="form-control form" name="edu_rank" value="{{ old('edu_rank') }}" maxlength="12" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="school_name" class="form-label label" style="font-size: 12px;">ຊື່ໂຮງຮຽນ</label>
                        <input type="text" class="form-control form" name="school_name" value="{{ old('school_name') }}" maxlength="100" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="B_village" class="form-label label" style="font-size: 12px;">ບ້ານເກີດ</label>
                        <input type="text" class="form-control form" name="B_village" value="{{ old('B_village') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="B_district" class="form-label label" style="font-size: 12px;">ເມືອງເກີດ</label>
                        <input type="text" class="form-control form" name="B_district" value="{{ old('B_district') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="B_province" class="form-label label" style="font-size: 12px;">ແຂວງເກີດ</label>
                        <input type="text" class="form-control form" name="B_province" value="{{ old('B_province') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_village" class="form-label label" style="font-size: 12px;">ບ້ານຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_village" value="{{ old('C_village') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_district" class="form-label label" style="font-size: 12px;">ເມືອງຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_district" value="{{ old('C_district') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_province" class="form-label label" style="font-size: 12px;">ແຂວງຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_province" value="{{ old('C_province') }}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                </div>
              <div class="col-12">
                <hr>
                <div class="form-group float-end">
                  <button type="submit" id="Add_Employee_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                </div>
              </div>
            </form>
            {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນ --}}
            </div>
        </div>
      </div>
          
        
  


         {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        // ຟັງຊັນສະແດງຮູບໃນຟອມເພີ່ມ
        var loadFile = function(event) {
          var ShowImage = document.getElementById('ShowImage');
          ShowImage.src = URL.createObjectURL(event.target.files[0]);
        } 
        // ຈົບຟັງຊັນສະແດງຮູບໃນຟອມເພີ່ມ
       

        // ຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະຂື້ນ Active ເມື່ອກົດເລືອກ
        $(document).ready(function() {
          $('.radio-label').click(function() {
              // Remove 'active' class from all labels
              $('.radio-label').removeClass('active');
              // Add 'active' class to the clicked label
              $(this).addClass('active');  
          });
          // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະຂື້ນ Active ເມື່ອກົດເລືອກ
          
          // ຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະບໍ່ຂຶ້ນ Active ເມື່ອກົດຍົກເລີກ
          $('#Add_Employee_Form').on('reset', function() {
            // Remove 'active' class from all labels when the form is reset
            $('.radio-label').removeClass('active');
            });
          });
          // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະບໍ່ຂຶ້ນ Active ເມື່ອກົດຍົກເລີກ

          // ຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດຂື້ນ Active ເມື່ອກົດເລືອກ
        $(document).ready(function() {
          $('.fm').click(function() {
              // Remove 'active' class from all labels
              $('.fm').removeClass('active');
              // Add 'active' class to the clicked label
              $(this).addClass('active');  
          });
          // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດຂື້ນ Active ເມື່ອກົດເລືອກ
          

          // ຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດບໍ່ຂື້ນ Active ເມື່ອກົດປຸ່ມຍົກເລີກ
          $('#Add_Employee_Form').on('reset', function() {
            // Remove 'active' class from all labels when the form is reset
            $('.fm').removeClass('active');
            });
      });
      // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດບໍ່ຂື້ນ Active ເມື່ອກົດປຸ່ມຍົກເລີກ
                            
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ປະຫວັດ
      $('#CV').change(function(e) {
      let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
      $('#CV-label').text(fileName);
      });
      // ຈົບເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ປະຫວັດ
       
      //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ປະຫວັດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
      $('#Add_Employee_Form').on('reset', function() {
        $("#unit_id").attr("disabled", true);
      $('#CV-label').text('ຍັງບໍ່ມີໄຟລ໌');
      });
      // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ປະຫວັດຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
     
      //ຟັງຊັນເມື່ອກົດຍົກເລີກຟອມໃຫ້ຮູບກັບເປັນຮູບເລີ່ມຕົ້ນຂອງຟອມ
      $('#Add_Employee_Form').on('reset', function() {
      $('#ShowImage').prop('src','/assets/img/messages-3.jpg');
      });
      // ຈົບຟັງຊັນເມື່ອກົດຍົກເລີກຟອມໃຫ້ຮູບກັບເປັນຮູບເລີ່ມຕົ້ນຂອງຟອມ 
      
      
      // ຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານມາຕາມໄອດີພະແນກຢູ່ຟອມເພີ່ມ

      $(document).ready(function(){
          $("#unit_id").attr("disabled", true);
          $("#dep_id").on('change', function(){
          var dep_id = $(this).val();
          $.ajax({
              url:"{{ route('getunit-emp','') }}/"+dep_id,
              method:"GET",
            success:function(data){
                var html = "<option value='' selected disabled>ເລືອກໜ່ວຍງານ</option>";
                if($('#dep_id') != null)
                {
                  $("#unit_id").attr("disabled", false);
                  $.each(data, function(key, value){
                            html += '<option value="'+ value.id +'">'+ value.unit_name +'</option>';
                        });
                }
                $("#unit_id").html(html);
            }
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານມາຕາມໄອດີພະແນກຢູ່ຟອມເພີ່ມ

    

        // ຟັງຊັນຮັບຂໍ້ມູນພະນັກງານຈາກຟອມເພີ່ມ
        $("#Add_Employee_Form").submit(function () {
          // e.preventDefault();
          // const fd = new FormData(this);
          $("#Add_Employee_btn").prop('disabled', true);
          $("#Add_Employee_btn").html(`<span class="spinner-border spinner-border-sm" ethnicity="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...............`);
          
          }); 
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະນັກງານຈາກຟອມເພີ່ມ
        


</script>
{{-- ຈົບຄຳສັ່ງ JQuery --}}
  @endsection