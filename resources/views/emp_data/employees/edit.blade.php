@extends('layouts.app')

{{-- ໜ້າຕ່າງຟອມແກ້ໄຂ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຟອມແກ້ໄຂຂໍ້ມູນ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item"><a href="{{ route('index-emp') }}">ພະນັກງານ</a></li>
        <li class="breadcrumb-item active">ແກ້ໄຂຂໍ້ມູນພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຟອມແກ້ໄຂຂໍ້ມູນ -->

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center bg-warning">
        <span><h6 class="fw-bold text-dark">ແກ້ໄຂຂໍ້ມູນພະນັກງານ</h6></span>
        <span>
          <a href="{{ route('index-emp') }}" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
              <i class="bi bi-arrow"></i> <span>ກັບຄືນ</span>
          </a>
        </span>
    </div>
    <div class="card-body mt-4">
        <div class="d-flex justify-content-center">
          {{-- ຟອມແກ້ໄຂ --}}
            <form action="{{ route('update-emp', $emp->id) }}" method="POST" id="Edit_Employee_Form" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                  <div class="row">
                    <div class="col-2" align="center">
                      <div class="form-group callout px-2">
                      <div class="col-12">
                        <div class="form-group">
                        <img src="{{ url('/assets/img', $emp->image) }}" alt="" id="ShowImage2" width="120" height="140" class="img-fluid">
                        <label for="image2" class="form-label btn btn-info btn-sm mt-2" style="font-size: 12px;"><i class="bi bi-plus"></i> ເລືອກຮູບ</label>
                        <input type="file" name="image" id="image2" class="form-control d-none" accept=".png, .jpg, .jpeg" onchange="loadFile2(event)">
                        <input type="hidden" name="image_hidden" value="{{ $emp->image }}" id="image_hidden" class="form-control d-none" accept=".png, .jpg, .jpeg">
                      </div>
                    </div>
                    
                    
                    
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ໄຟລ໌ປະຫວັດ</label>
                      <div class="input-group custom-file-button">
                      <label for="CV2" class="input-group-text form" role="button" style="font-size: 12px;">ເລືອກໄຟລ໌</label>
                      <label for="CV2" class="form-control rounded-end form text-nowrap" id="CV-label2" role="button" style="font-size: 12px;">ຍັງບໍ່ມີໄຟລ໌</label>
                      <input type="file" class="form-control d-none" name="CV" id="CV2">
                      <input type="hidden" class="form-control d-none" name="CV_hidden" value="{{ $emp->CV }}" id="CV_hidden">
                    </div>
                  </div>
                  <div class="col-12 mb-2">
                    <label for="date_backup" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າພັກສຳຮອງ</label>
                    <input type="date" class="form-control form" name="date_backup" value="{{$emp->date_backup}}" style="font-size: 12px;">
                    
                  </div>
                  <div class="col-12 mb-2">
                    <label for="date_perfect" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າພັກສົມບູນ</label>
                    <input type="date" class="form-control form" name="date_perfect" value="{{$emp->date_perfect}}" style="font-size: 12px;">
                    
                  </div>
                  </div>
                </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                    <div class="col-12 mb-2">
                      <label for="flname" class="form-label label" style="font-size: 12px;">ຊື່-ນາມສະກຸນ</label>
                      <input type="text" class="form-control form" name="flname" value="{{$emp->flname}}" maxlength="50" placeholder="........." required style="font-size: 12px;">
                    </div>
                    <div class="col-12 mb-2">
                      <label for="rank_id" class="form-label label" style="font-size: 12px;">ຊັ້ນ</label>
                      <select class="form-select form" name="rank_id" id="rank_id" required style="font-size: 12px;">
                      <option value="" selected disabled>ເລືອກຊັ້ນ</option>
                      @foreach ($ranks as $rank)
                      <option value="{{ $rank->id }}" @if($rank->id == $emp->rank_id) selected @endif>{{ $rank->rank_name }}</option>
                      @endforeach
                      </select>
                      
                    </div>
                    <div class="col-12 mb-2">
                      <label for="ethnicity" class="form-label label" style="font-size: 12px;">ຊົນເຜົ່າ</label>
                      <input type="text" class="form-control form" value="{{$emp->ethnicity}}" name="ethnicity" maxlength="10" placeholder="........." required style="font-size: 12px;">
                       
                    </div>
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ສະຖານະ</label><br>
                      <div class="form-check">
                      <input type="radio" id="ໂສດ2" name="status" value="ໂສດ" {{ $emp->status === 'ໂສດ' ? 'checked' : '' }} class="d-none">
                      <label for="ໂສດ2" class="btn btn-outline-success btn-sm radio-label2 form {{ $emp->status === 'ໂສດ' ? 'active' : '' }}" style="font-size: 12px;">ໂສດ</label>
                      <input type="radio" id="ແຕ່ງງານ2" name="status" value="ແຕ່ງງານ" {{ $emp->status === 'ແຕ່ງງານ' ? 'checked' : '' }} class="d-none">
                      <label for="ແຕ່ງງານ2" class="btn btn-outline-danger btn-sm radio-label2 form {{ $emp->status === 'ແຕ່ງງານ' ? 'active' : '' }}" style="font-size: 12px;">ແຕ່ງງານ</label>
                      </div>
                    </div>
                    <div class="col-12 mb-2">
                      <label class="form-label label" style="font-size: 12px;">ເພດ</label><br>
                      <div class="form-check">
                      <input type="radio" name="gender" value="f" {{ $emp->gender === 'f' ? 'checked' : '' }} class="d-none">
                      <label for="f" class="btn btn-outline-danger btn-sm form fm {{ $emp->gender === 'f' ? 'active' : '' }}"  style="font-size: 12px;">ຍິງ</label>
                      <input type="radio" name="gender" value="m" {{ $emp->gender === 'm' ? 'checked' : '' }} class="d-none">
                      <label for="m" class="btn btn-outline-primary btn-sm form fm {{ $emp->gender === 'm' ? 'active' : '' }}"  style="font-size: 12px;">ຊາຍ</label>
                    </div>
                    </div>
                    <div class="col-12 mb-2">
                      <label for="date_Y" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າຊາວໜຸ່ມ</label>
                      <input type="date" class="form-control form" name="date_Y" value="{{$emp->date_Y}}" required style="font-size: 12px;">
                      
                    </div>
                    <div class="col-12 mb-2">
                      <label for="date_W" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າແມ່ຍິງ</label>
                      <input type="date" class="form-control form" name="date_W" value="{{$emp->date_W}}" style="font-size: 12px;">
                      
                    </div>
                  </div>
                </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="date_B" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເກີດ</label>
                        <input type="date" class="form-control form" name="date_B" value="{{$emp->date_B}}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_R" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າການປະຕິວັດ</label>
                        <input type="date" class="form-control form" name="date_R" value="{{$emp->date_R}}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_P" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າຕຳຫຼວດ</label>
                        <input type="date" class="form-control form" name="date_P" value="{{$emp->date_P}}" required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_S" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເຂົ້າທະຫານ</label>
                        <input type="date" class="form-control form" name="date_S" value="{{$emp->date_S}}" style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="date_up_rank" class="form-label label" style="font-size: 12px;">ວ/ດ/ປເລື່ອນຊັ້ນ</label>
                        <input type="date" class="form-control form" name="date_up_rank" value="{{$emp->date_up_rank}}" required style="font-size: 12px;">
                       
                      </div>
                      <div class="col-12 mb-2">
                        <label for="num_up_rank" class="form-label label" style="font-size: 12px;">ເລກທີເລື່ອນຊັ້ນ</label>
                        <input type="text" class="form-control form" name="num_up_rank" value="{{$emp->num_up_rank}}" maxlength="15" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="dep_id2" class="form-label label" style="font-size: 12px;">ພະແນກ</label>
                        <select class="form-select form" name="dep_id" id="dep_id2" required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກພະແນກ</option>
                        @foreach ($deps as $dep)
                        <option value="{{ $dep->id }}" {{ $dep->id == $emp->dep_id ? 'selected':'' }}>{{ $dep->dep_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="unit_id2" class="form-label label" style="font-size: 12px;">ໜ່ວຍງານ</label>
                        <select class="form-select form" name="unit_id" id="unit_id2" required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກໜ່ວຍງານ</option>
                        @foreach($units as $unit)
                          <option value="{{ $unit->id }}" {{ $unit->id == $emp->unit_id ? 'selected':'' }}>{{ $unit->unit_name }}</option>
                          @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="pop_id" class="form-label label" style="font-size: 12px;">ຕຳແໜ່ງພັກ</label>
                        <select class="form-select form" name="pop_id" id="pop_id" required style="font-size: 12px;">
                        <option value="" selected>ເລືອກຕຳແໜ່ງ</option>
                        @foreach ($pops as $pop)
                        <option value="{{ $pop->id }}" {{ $pop->id == $emp->pop_id ? 'selected':'' }}>{{ $pop->pop_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="pol_id2" class="form-label label" style="font-size: 12px;">ຕຳແໜ່ງລັດ</label>
                        <select class="form-select form" name="pol_id[]" id="pol_id2" multiple required style="font-size: 12px;">
                        <option value="" selected disabled>ເລືອກຕຳແໜ່ງ</option>
                        @foreach ($pols as $pol)
                        <option value="{{ $pol->id }}" @if(in_array($pol->id, $emp->pols->pluck('id')->toArray())) selected @endif>{{ $pol->pol_name }}</option>
                        @endforeach
                        </select>
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="emp_status" class="form-label label" style="font-size: 12px;">ສະຖານະພະນັກງານ</label>
                        <select class="form-select form" id="emp_status" name="emp_status" aria-label="Default select example" required style="font-size: 12px;">
                            <option selected disabled value="">ເລືອກສະຖານະ</option>
                            <option value="ເຂົ້າໃໝ່" {{ $emp->emp_status === 'ເຂົ້າໃໝ່' ? 'selected':'' }}>ເຂົ້າໃໝ່</option>
                            <option value="ປະຈໍາການ" {{ $emp->emp_status === 'ປະຈໍາການ' ? 'selected':'' }}>ປະຈໍາການ</option>
                            <option value="ໄປຮຽນ" {{ $emp->emp_status === 'ໄປຮຽນ' ? 'selected':'' }}>ໄປຮຽນ</option>
                            <option value="ໂຈະຊັ້ນ" {{ $emp->emp_status === 'ໂຈະຊັ້ນ' ? 'selected':'' }}>ໂຈະຊັ້ນ</option>
                            <option value="ປົດປະຈຳການ" {{ $emp->emp_status === 'ປົດປະຈຳການ' ? 'selected':'' }}>ປົດປະຈຳການ</option>
                          </select>
                        </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="rank_theory" class="form-label label" style="font-size: 12px;">ລະດັບທິດສະດີ</label>
                        <input type="text" class="form-control form" name="rank_theory" value="{{$emp->rank_theory}}" maxlength="12" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="rank_culture" class="form-label label" style="font-size: 12px;">ລະດັບວັດທະນະທຳ</label>
                        <input type="text" class="form-control form" name="rank_culture" value="{{$emp->rank_culture}}" maxlength="3" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="foreign_language" class="form-label label" style="font-size: 12px;">ພາສາຕ່າງປະເທດ</label>
                        <input type="text" class="form-control form" name="foreign_language" value="{{$emp->foreign_language}}" maxlength="50" placeholder="........." style="font-size: 12px;">
                      </div>
                      <div class="col-12 mb-2">
                        <label for="subject_name" class="form-label label" style="font-size: 12px;">ວິຊາສະເພາະ</label>
                        <input type="text" class="form-control form" name="subject_name" value="{{$emp->subject_name}}" maxlength="100" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="edu_rank" class="form-label label" style="font-size: 12px;">ລະດັບວິຊາສະເພາະ</label>
                        <input type="text" class="form-control form" name="edu_rank" value="{{$emp->edu_rank}}" maxlength="12" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="school_name" class="form-label label" style="font-size: 12px;">ຊື່ໂຮງຮຽນ</label>
                        <input type="text" class="form-control form" name="school_name" value="{{$emp->school_name}}" maxlength="100" placeholder="........." style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                  <div class="col-2">
                    <div class="form-group callout px-2">
                      <div class="col-12 mb-2">
                        <label for="B_village" class="form-label label" style="font-size: 12px;">ບ້ານເກີດ</label>
                        <input type="text" class="form-control form" name="B_village" value="{{$emp->B_village}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="B_district" class="form-label label" style="font-size: 12px;">ເມືອງເກີດ</label>
                        <input type="text" class="form-control form" name="B_district" value="{{$emp->B_district}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="B_province" class="form-label label" style="font-size: 12px;">ແຂວງເກີດ</label>
                        <input type="text" class="form-control form" name="B_province" value="{{$emp->B_province}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_village" class="form-label label" style="font-size: 12px;">ບ້ານຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_village" value="{{$emp->C_village}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_district" class="form-label label" style="font-size: 12px;">ເມືອງຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_district" value="{{$emp->C_district}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                      <div class="col-12 mb-2">
                        <label for="C_province" class="form-label label" style="font-size: 12px;">ແຂວງຢູ່ປັດຈຸບັນ</label>
                        <input type="text" class="form-control form" name="C_province" value="{{$emp->C_province}}" maxlength="20" placeholder="........." required style="font-size: 12px;">
                        
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <hr>
                  <div class="form-group float-end">
                    <button type="submit" id="Edit_Employee_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                  </div>
              
              </div>
            
              </form>
              {{-- ຈົບຟອມແກ້ໄຂ --}}
        </div>
    </div>
  </div>
      
    


     {{-- ຄຳສັ່ງ JQuery --}}
     <script>
        
        // ຟັງຊັນເອົາຮູບມາສະແດງເລືອກຮູບ
        var loadFile2 = function(event) {
          var ShowImage2 = document.getElementById('ShowImage2');
          ShowImage2.src = URL.createObjectURL(event.target.files[0]);
        } 
        // ຈົບຟັງຊັນເອົາຮູບມາສະແດງເລືອກຮູບ

        // ຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະຂຶ້ນ Active ເມື່ອກົດເລືອກ
        $(document).ready(function() {
         
          $('.radio-label2').click(function() {
              // Remove 'active' class from all labels
              $('.radio-label2').removeClass('active');
              // Add 'active' class to the clicked label
              $(this).addClass('active');  
          });
          // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະຂຶ້ນ Active ເມື່ອກົດເລືອກ
          

          // ຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະບໍ່ຂື້ນ Active ເມື່ອກົດຍົກເລີກ
          $('#Edit_Employee_Form').on('reset', function() {
            // Remove 'active' class from all labels when the form is reset
            $('.radio-label2').removeClass('active');
            });
      });
      // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມສະຖານະບໍ່ຂື້ນ Active ເມື່ອກົດຍົກເລີກ
      

      // ຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດຂື້ນ Active ເມື່ອກົດເລືອກ
        $(document).ready(function() {
         
          $('.fm').click(function() {
              // Remove 'active' class from all labels
              $('.fm').removeClass('active');
              // Add 'active' class to the clicked label
              $(this).addClass('active');  
          });
          // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດຂື້ນ Active ເມື່ອກົດເລືອກ


          // ຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດບໍ່ຂື້ນ Active ເມື່ອກົດຍົກເລີກ
          $('#Edit_Employee_Form').on('reset', function() {
            // Remove 'active' class from all labels when the form is reset
            $('.fm').removeClass('active');
            });
      });
      // ຈົບຟັງຊັນເຮັດໃຫ້ປຸ່ມເພດບໍ່ຂື້ນ Active ເມື່ອກົດຍົກເລີກ
                            
      
        //ຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ປະຫວັດ
      $('#CV2').change(function(e) {
      let fileName = (e.target.files.length > 0) ? e.target.files[0].name : 'ຍັງບໍ່ມີໄຟລ໌';
      $('#CV-label2').text(fileName);
      });
      // ຈົບຟັງຊັນເອົາຊື່ໄຟລ໌ໄປສະແດງຢູ່ input ໄຟລ໌ປະຫວັດ
      
      //ຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
      $('#Edit_Employee_Form').on('reset', function() {
      $('#CV-label2').text('ຍັງບໍ່ມີໄຟລ໌');
      });
      // ຈົບຟັງຊັນເຮັດໃຫ້ input ໄຟລ໌ຄືນຄ່າເດີມ ເມື່ອກົດຍົກເລີກ
            
      


      // ຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານມາຕາມໄອດີພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ
      $(document).ready(function(){
          // $("#unit_id2").attr("disabled", true);
          $("#dep_id2").on('change', function(){
          var dep_id = $(this).val();
          $.ajax({
              url:"{{ route('getunit-emp','') }}/"+dep_id,
              method:"GET",
            success:function(data){
                var html = "<option value='' selected disabled>ເລືອກໜ່ວຍງານ</option>";
                if($('#dep_id2') != null)
                {
                  // $("#unit_id2").attr("disabled", false);
                  $.each(data, function(key, value){
                            html += '<option value="'+ value.id +'">'+ value.unit_name +'</option>';
                        });
                }
                $("#unit_id2").html(html);
            }
        });

        });
    });
    // ຈົບຟັງຊັນດຶງຂໍ້ມູນໜ່ວຍງານມາຕາມໄອດີພະແນກມາສະແດງຢູ່ຟອມແກ້ໄຂ
        

         //ຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປອັບເດດ
         $("#Edit_Employee_Form").submit(function(e){
            $("#Edit_Employee_btn").prop('disabled', true);
            $("#Edit_Employee_btn").html(`<span class="spinner-border spinner-border-sm" ethnicity="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...............`);
           
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນພະນັກງານໄປອັບເດດ

</script>
{{-- ຈົບຄຳສັ່ງ JQuery --}}
@endsection