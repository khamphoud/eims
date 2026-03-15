@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນຕຳແໜ່ງລັດ --}}
@section('content')
{{-- ສ່ວນຫົວຂໍ້ໜ້າຕ່າງຕຳແໜ່ງລັດ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພື້ນຖານ</li>
        <li class="breadcrumb-item active">ຕຳແໜ່ງລັດ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນຫົວຂໍ້ໜ້າຕ່າງຕຳແໜ່ງລັດ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #F1B04C">
          <span><h6 class="fw-bold text-dark">ຕຳແໜ່ງລັດ</h6></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Position_Lat_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
      {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຕຳແໜ່ງລັດ --}}
        <div class="card-body" id="Show_All_Position_Lat">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ຈົບສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຕຳແໜ່ງລັດ --}}
      </div>




      <!-- ຟອມເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດ -->
    <div class="modal fade" id="Add_Position_Lat_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Position_Lat_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="col-12 mb-2">
                  <label for="pol_name" class="form-label fw-bold">ຊື່ຕຳແໜ່ງລັດ</label>
                  <input type="text" class="form-control" name="pol_name" maxlength="20" placeholder="........." required style="font-size: 12px;">
                  
              </div>
              <div class="col-12 mb-2">
                  <label for="num_pol" class="form-label fw-bold">ເລກລຳດັບຕຳແໜ່ງລັດ</label>
                  <input type="number" class="form-control" name="num_pol" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="2" placeholder="........." required style="font-size: 12px;">
                  
              </div>
              <div class="col-12">
                <hr>
                <div class="form-group float-end">
                  <button type="submit" id="Add_Position_Lat_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                </div>
              </div>
            </div>
            
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນຕຳແໜ່ງລັດ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນຕຳແໜ່ງລັດ -->
    <div class="modal fade" id="Edit_Position_Lat_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນຕຳແໜ່ງລັດ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Position_Lat_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="pol_id" id="pol_id">
                <div class="col-12 mb-2">
                  <label for="pol_name" class="form-label fw-bold">ຊື່ຕຳແໜ່ງລັດ</label>
                  <input type="text" class="form-control" name="pol_name" id="pol_name" maxlength="20" placeholder="........." required style="font-size: 12px;">
                  
                </div>
                <div class="col-12 mb-2">
                  <label for="num_pol" class="form-label fw-bold">ເລກລຳດັບຕຳແໜ່ງລັດ</label>
                  <input type="number" class="form-control" name="num_pol" id="num_pol" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="2" placeholder="........." required style="font-size: 12px;">
                 
                </div>
                <div class="col-12">
                  <hr>
                  <div class="form-group float-end">
                    <button type="submit" id="Edit_Position_Lat_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                  </div>
                </div>
              </div>
            
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມແກ້ໄຂຂໍ້ມູນຕຳແໜ່ງລັດ --}}
      
     

      {{-- ຄຳສັ່ງ JQuery --}}
      <script>
        // 
        renderAllPositionLat(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງ
        function renderAllPositionLat(){
          $.ajax({
            url: "{{ route('render-pol') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Position_Lat").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງ


        // ຟັງຊັນຮັບຂໍ້ມູນຕຳແໜ່ງລັດຈາກຟອມເພີ່ມ
        $("#Add_Position_Lat_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Position_Lat_btn").prop('disabled', true);
          $("#Add_Position_Lat_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-pol') }}",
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
                  renderAllPositionLat();
                }
                $('#Add_Position_Lat_Modal').modal("hide");
                $("#Add_Position_Lat_Form")[0].reset();
                $("#Add_Position_Lat_btn").prop('disabled', false);
                $("#Add_Position_Lat_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Position_Lat_btn").prop('disabled', false);
              $("#Add_Position_Lat_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });
        // ຈົບຟັງຊັນຮັບຂໍ້ມູນຕຳແໜ່ງລັດຈາກຟອມເພີ່ມ


        // ຟັງຊັນຮັບຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງຢູ່ຟອມແກ້ໄຂຂໍ້ມູນ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-pol' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#pol_name").val(res.pol_name);
                $("#num_pol").val(res.num_pol);
                $("#pol_id").val(res.id);
              }
            });
          });

          // ຈົບຟັງຊັນຮັບຂໍ້ມູນຕຳແໜ່ງລັດມາສະແດງຢູ່ຟອມແກ້ໄຂຂໍ້ມູນ


          // ຟັງຊັນສົ່ງຂໍ້ມູນຕຳແໜ່ງລັດໄປອັບເດດ
          $("#Edit_Position_Lat_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Position_Lat_btn").prop('disabled', true);
            $("#Edit_Position_Lat_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-pol')}}",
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
                  renderAllPositionLat();
                }
                $('#Edit_Position_Lat_Modal').modal("hide");
                $("#Edit_Position_Lat_Form")[0].reset();
                $("#Edit_Position_Lat_btn").prop('disabled', false);
                $("#Edit_Position_Lat_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Position_Lat_btn").prop('disabled', false);
              $("#Edit_Position_Lat_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນຕຳແໜ່ງລັດໄປອັບເດດ

          //ຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງລັດ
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
                      url : "{{ route('delete-pol' , '') }}/"+id,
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
                        renderAllPositionLat();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນຕຳແໜ່ງລັດ
      </script>
      {{-- ຈົບຄຳສັ່ງ JQuery --}}


@endsection