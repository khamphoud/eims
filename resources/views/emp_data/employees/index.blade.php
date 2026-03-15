@extends('layouts.app')

{{-- ໜ້າຕ່າງສະແດງຂໍ້ມູນພະນັກງານ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນພະນັກງານ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພະນັກງານ</li>
        <li class="breadcrumb-item active">ພະນັກງານ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງຂໍ້ມູນພະນັກງານ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7FFFD4">
          <span><h5 class="fw-bold text-dark">ພະນັກງານ</h5></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a href="{{ route('create-emp') }}" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະນັກງານ --}}
        <div class="card-body" id="Show_All_Employee">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" ethnicity="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນພະນັກງານ --}}
      </div>

      
       <!-- ສ່ວນສະແດງລາຍລະອຽດຂໍ້ມູນພະນັກງານ -->
    <div class="modal fade" id="Show_Employee_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-xl">
        <div class="modal-content">
          <div class="modal-header bg-info">
            <h5 class="modal-title fw-bold" id="exampleModalLabel">ສະແດງຂໍ້ມູນພະນັກງານ</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-4">
                <div class="card shadow-lg">
                  <div class="card-body text-center">
                    
                    <img src="" alt="" id="show_image" width="180" height="200" class="rounded img-fluid mb-3">
                    <h6 id="show_FLNAME"></h6>
                    
                  </div>
                </div>
                <div class="card shadow-lg">
                  <div class="card-body text-center">
                    <h6 class="mt-2">ໄຟລ໌ປະຫວັດ</h6>
                    <a href="" target="_blank" id="show_CV" class="btn btn-info btn-sm"><i class="bi bi-eye"></i>  ເບິ່ງ</a> &nbsp &nbsp 
                    ຫຼື
                    &nbsp &nbsp <a href="" id="show_cv" class="btn btn-success btn-sm" download><i class="bi bi-download"></i>  ດາວໂຫຼດ</a>
                  </div>
                </div>
                <div class="card shadow-lg">
                  <div class="card-body text-center">
                    
                    <h6 class="mt-2">ສະຖານະ</h6>
                    <div id="show_status">

                    </div>
                  </div>
                </div>
                <div class="card shadow-lg">
                  <div class="card-body text-center">
                    
                    <h6 class="mt-2">ເພດ</h6>
                    <div id="show_gender">

                    </div>
                  </div>
                </div>
                
                <div class="card shadow-lg">
                  <div class="card-body text-center">
                    
                    <h6 class="mt-2">ສະຖານະພະນັກງານ</h6>
                    <div id="show_empstatus">

                    </div>
                  </div>
                </div>
                
              </div>
              <div class="col-4" style="font-size: 12px;">
                <div class="card shadow-lg">
                  <div class="card-body">
                    <div class="row mt-4">
                      <div class="col-sm-4">
                        ຊື່ ແລະ ນາມສະກຸນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_flname">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເກີດ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_B">
                       
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຊັ້ນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_rank">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຊົນເຜົ່າ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_ethicity">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າການປະຕິວັດ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_R">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າຕຳຫຼວດ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_P">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າທະຫານ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_S">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເລື່ອນຊັ້ນ <span class="float-end">:</span>
                      </div>
                      
                      
                      <div class="col-sm-8" id="show_date_uprank">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ເລກທີເລື່ອນຊັ້ນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_num_uprank">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ສັງກັດພະແນກ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_dep">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ໜ່ວຍງານ <span class="float-end">:</span>
                      </div>
                     
                      <div class="col-sm-8" id="show_unit">
                      
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຕຳແໜ່ງພັກ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_pop">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຕຳແໜ່ງລັດ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_pol">
                        
                      </div>
                    </div>
                  
                    
                    
                  </div>
                </div>
              </div>


              <div class="col-4" style="font-size: 12px;">
                <div class="card shadow-lg">
                  <div class="card-body">
                    <div class="row mt-4">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າຊາວໜຸ່ມ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_Y">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າແມ່ຍິງ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_W">
                       
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າພັກສຳຮອງ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_backup">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວ/ດ/ປ ເຂົ້າພັກສົມບູນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_date_perfect">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ລະດັບວັດທະນະທຳ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_rank_culture">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ລະດັບທິດສະດີ <span class="float-end">:</span>
                      </div>
                     
                      <div class="col-sm-8" id="show_rank_theory">
                      
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ວິຊາສະເພາະ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_subject_name">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ລະດັບວິຊາສະເພາະ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_edu_rank">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຊື່ໂຮງຮຽນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8" id="show_school_name">
                       
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ພາສາຕ່າງປະເທດ <span class="float-end">:</span>
                      </div>
                      
                      <div class="col-sm-8" id="show_foreign_language">
                        
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ຖິ່ນກຳເນີດ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8">
                      <span id="show_B_village"></span>,
                      <span id="show_B_district"></span>,
                      <span id="show_B_province"></span>
                      </div>
                    </div>
                    <hr>
                    <div class="row">
                      <div class="col-sm-4">
                        ທີ່ຢູ່ປັດຈຸບັນ <span class="float-end">:</span>
                      </div>
                      <div class="col-sm-8">
                      <span id="show_C_village"></span>,
                      <span id="show_C_district"></span>,
                      <span id="show_C_province"></span>
                    </div>
                    </div>
                    
                    
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <hr>
              <div class="form-group float-end">
                <button type="button" class="btn btn-warning" data-bs-dismiss="modal">ປິດ</button>
              </div>
          
          </div>
        </div>
        </div>
      </div>
    </div>
      {{-- ຈົບສ່ວນສະແດງລາຍລະອຽດຂໍ້ມູນພະນັກງານ --}}
      

      {{-- ຄຳສັ່ງສະແດງແຈ້ງເຕືອນເມື່ອບັນທຶກຂໍ້ມູນສຳເລັດ --}}
      @if(session('success'))
    <script>
      Swal.fire({
                    text: "{{ session('success') }}",
                    position: 'top-end',
                    icon: "success",
                    showConfirmButton: false,
                    toast:  true,
                    color:  "#65c579",
                    background: '#fff',
                    timerProgressBar: true,
                    timer: 2000
      });
    </script>
      @endif
      {{-- ຈົບຄຳສັ່ງສະແດງແຈ້ງເຕືອນເມື່ອບັນທຶກຂໍ້ມູນສຳເລັດ --}}


      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        renderAllEmployee(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານມາສະແດງ
        function renderAllEmployee(){
          $.ajax({
            url: "{{ route('render-emp') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Employee").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນພະນັກງານມາສະແດງ


       

        // ຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຕາມໄອດີມາສະແດງໃນສ່ວນສະແດງລາຍລະອຽດຂໍ້ມູນພະນັກງານ
        $(document).on('click', '.showing', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('show-emp' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                var data = res.data;
                var pols = res.pols;
                var htmlPol = '';
                $.each(pols, function(key, pol){
                  if (pol.employee_id == data.id) {
                    htmlPol += '<span class="badge rounded-pill bg-warning text-dark">'+pol.pol_name+'</span>  ';
                  }else{
                    // htmlPol += '<span>--</span>  ';
                  }
                });
                $("#show_dep").text(data.dep_name);
                $("#show_unit").text(data.unit_name);
                $("#show_pol").html(htmlPol);
                $("#show_FLNAME").text(data.flname);
                $("#show_flname").text(data.flname);
                $("#show_rank").text(data.rank_name);
                $("#show_ethicity").text(data.ethnicity);
                // Assuming data.date_B contains a string representation of a date

                // Parse the date string into a Date object
                var dateB = new Date(data.date_B);
                var dateR = new Date(data.date_R);
                var dateP = new Date(data.date_P);
                var dateS = new Date(data.date_S);
                var dateuprank = new Date(data.date_up_rank);
                var datebackup = new Date(data.date_backup);
                var dateperfect = new Date(data.date_perfect);
                var dateY = new Date(data.date_Y);
                var dateW = new Date(data.date_W);

                // Custom function to format the date as dd/mm/yyyy
                function formatDate(date) {
                  var day = date.getDate();
                  var month = date.getMonth() + 1; // Months are zero-based
                  var year = date.getFullYear();

                  // Pad day and month with leading zeros if needed
                  if (day < 10) {
                    day = '0' + day;
                  }
                  if (month < 10) {
                    month = '0' + month;
                  }

                  // Return formatted date string
                  return day + '/' + month + '/' + year;
                }

                // Format the date using the custom formatDate() function
                var fordateB = formatDate(dateB);
                var fordateR = formatDate(dateR);
                var fordateP = formatDate(dateP);
                var fordateS = formatDate(dateS);
                var fordateuprank = formatDate(dateuprank);
                var fordatebackup = formatDate(datebackup);
                var fordateperfect = formatDate(dateperfect);
                var fordateY = formatDate(dateY);
                var fordateW = formatDate(dateW);

                // Set the formatted date to the HTML element
                $("#show_date_B").text(fordateB);
                $("#show_date_R").text(fordateR);
                $("#show_date_P").text(fordateP);
                $("#show_date_S").text(fordateS);
                $("#show_date_uprank").text(fordateuprank);
                $("#show_date_backup").text(fordatebackup);
                $("#show_date_perfect").text(fordateperfect);
                $("#show_date_Y").text(fordateY);
                $("#show_date_W").text(fordateW);

                $("#show_num_uprank").text(data.num_up_rank);
                $("#show_pop").text(data.pop_name);
                $("#show_foreign_language").text(data.foreign_language);
                $("#show_rank_theory").text(data.rank_theory);
                $("#show_rank_culture").text(data.rank_culture);
                $("#show_subject_name").text(data.subject_name);
                $("#show_edu_rank").text(data.edu_rank);
                $("#show_school_name").text(data.school_name);
                
                if(data.status == "ໂສດ")
                    {
                      $("#show_status").html("<span class='badge rounded-pill bg-success'>"+data.status+"</span>");
                    }else{
                      $("#show_status").html("<span class='badge rounded-pill bg-danger'>"+data.status+"</span>");
                    }
                if(data.gender == "f")
                    {
                      $("#show_gender").html("<span class='badge rounded-pill bg-danger'>ຍິງ</span>");
                    }else{
                      $("#show_gender").html("<span class='badge rounded-pill bg-primary'>ຊາຍ</span>");
                    }
                $("#show_B_village").text(data.B_village);
                $("#show_B_district").text(data.B_district);
                $("#show_B_province").text(data.B_province);
                $("#show_C_village").text(data.C_village);
                $("#show_C_district").text(data.C_district);
                $("#show_C_province").text(data.C_province);
                $("#show_image").prop("src", "/assets/img"+"/"+data.image);
                $("#show_CV").prop("href","/assets/doc/doc-emp"+"/"+data.CV);
                $("#show_cv").prop("href","/assets/doc/doc-emp"+"/"+data.CV);
                $("#show_empstatus").text(data.emp_status);
              }
            });
          });
          // ຈົບຟັງຊັນດຶງຂໍ້ມູນພະນັກງານຕາມໄອດີມາສະແດງໃນສ່ວນສະແດງລາຍລະອຽດຂໍ້ມູນພະນັກງານ


          //ຟັງຊັນລົບຂໍ້ມູນພະນັກງານ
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
                      url : "{{ route('delete-emp' , '') }}/"+id,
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
                        renderAllEmployee();
                      }
                  });
                }
              });
          });
          // ຈົໍບຟັງຊັນລົບຂໍ້ມູນພະນັກງານ
      </script>
      {{-- ຄຳສັ່ງ JQuery --}}


@endsection