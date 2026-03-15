@extends('layouts.app')

{{-- ໜ້າຕ່າງຂໍ້ມູນຊັ້ນ --}}
@section('content')
{{-- ສ່ວນຫົວຂໍ້ໜ້າຕ່າງຊັ້ນ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item">ຈັດການຂໍ້ມູນພື້ນຖານ</li>
        <li class="breadcrumb-item active">ຊັ້ນ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນຫົວຂໍ້ໜ້າຕ່າງຊັ້ນ -->
    
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #F1B04C">
          <span><h6 class="fw-bold text-dark">ຊັ້ນ</h6></span>
          @if(auth()->user()->role == 'admin')
          <span>
            <a data-bs-toggle="modal" href="#Add_Rank_Modal" role="button" class="btn btn-primary btn-sm float-end" style="font-size: 12px;">
                <i class="bi bi-plus"></i> <span>ເພີ່ມຂໍ້ມູນ</span>
            </a>
          </span>
          @endif
      </div>
        {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຊັ້ນ --}}
        <div class="card-body" id="Show_All_Rank">
          <div class="d-flex justify-content-center">
            <span class="spinner-border m-5" role="status" aria-hidden="true"></span>
          </div>
        </div>
        {{-- ສ່ວນສະແດງຕາຕະລາງຂໍ້ມູນຊັ້ນ --}}
      </div>



      <!-- ຟອມເພີ່ມຂໍ້ມູນຊັ້ນ -->
    <div class="modal fade" id="Add_Rank_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ເພີ່ມຂໍ້ມູນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" id="Add_Rank_Form" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
              <div class="modal-body">
                <div class="col-12 mb-2">
                  <label for="num_rank" class="form-label fw-bold">ເລກລຳດັບຊັ້ນ</label>
                  <input type="number" class="form-control" name="num_rank" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="2" placeholder="........." required style="font-size: 12px;">
              </div>
                <div class="col-12 mb-2">
                  <label for="level_rank" class="form-label fw-bold">ຂັ້ນ</label>
                  <select name="level_rank" class="form-select" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກຂັ້ນ</option>
                    <option value="ນາຍພົນ">ນາຍພົນ</option>
                    <option value="ນາຍພັນ">ນາຍພັນ</option>
                    <option value="ນາຍຮ້ອຍ">ນາຍຮ້ອຍ</option>
                    <option value="ວາທີນາຍຮ້ອຍ">ວາທີນາຍຮ້ອຍ</option>
                    <option value="ນາຍສິບ">ນາຍສິບ</option>
                    <option value="ນັກຮົບ">ນັກຮົບ</option>
                  </select>
              </div>
                <div class="col-12 mb-2">
                  <label for="rank_name" class="form-label fw-bold">ຊື່ຊັ້ນ</label>
                  <input type="text" class="form-control" name="rank_name" maxlength="12" placeholder="........." required style="font-size: 12px;">
                 
              </div>
                <div class="col-12 mb-2">
                  <label for="short_name" class="form-label fw-bold">ຊື່ຫຍໍ້</label>
                  <input type="text" class="form-control" name="short_name" maxlength="5" placeholder="........." required style="font-size: 12px;">
                 
              </div>
              
              <div class="col-12">
                <hr>
                <div class="form-group float-end">

                  <button type="submit" id="Add_Rank_btn" class="btn btn-primary" style="font-size: 12px;">ບັນທຶກ</button>
                  <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal" style="font-size: 12px;">ຍົກເລີກ</button>
                </div>
              </div>
            </div>
            
          </form>
        </div>
      </div>
    </div>
      {{-- ຈົບຟອມເພີ່ມຂໍ້ມູນຊັ້ນ --}}


      <!-- ຟອມແກ້ໄຂຂໍ້ມູນຊັ້ນ -->
    <div class="modal fade" id="Edit_Rank_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog  modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h6 class="modal-title fw-bold" id="exampleModalLabel">ແກ້ໄຂຂໍ້ມູນຊັ້ນ</h6>
            <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="#" method="POST" id="Edit_Rank_Form" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="rank_id" id="rank_id">
                <div class="col-12 mb-2">
                  <label for="num_rank" class="form-label fw-bold">ເລກລຳດັບຊັ້ນ</label>
                  <input type="number" class="form-control" name="num_rank" id="num_rank" oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" maxlength="2" placeholder="........." required style="font-size: 12px;">
                  
                </div>
                <div class="col-12 mb-2">
                  <label for="level_rank" class="form-label fw-bold">ຂັ້ນ</label>
                  <select name="level_rank" id="level_rank" class="form-select" required style="font-size: 12px;">
                    <option value="" selected disabled>ເລືອກຂັ້ນ</option>
                    <option value="ນາຍພົນ">ນາຍພົນ</option>
                    <option value="ນາຍພັນ">ນາຍພັນ</option>
                    <option value="ນາຍຮ້ອຍ">ນາຍຮ້ອຍ</option>
                    <option value="ວາທີນາຍຮ້ອຍ">ວາທີນາຍຮ້ອຍ</option>
                    <option value="ນາຍສິບ">ນາຍສິບ</option>
                    <option value="ນັກຮົບ">ນັກຮົບ</option>
                  </select>
              </div>
                <div class="col-12 mb-2">
                  <label for="rank_name" class="form-label fw-bold">ຊື່ຊັ້ນ</label>
                  <input type="text" class="form-control" name="rank_name" id="rank_name" maxlength="12" placeholder="........." required style="font-size: 12px;">
                </div>
                <div class="col-12 mb-2">
                  <label for="short_name" class="form-label fw-bold">ຊື່ຫຍໍ້</label>
                  <input type="text" class="form-control" name="short_name" id="short_name" maxlength="5" placeholder="........." required style="font-size: 12px;">
              </div>
                <div class="col-12">
                  <hr>
                  <div class="form-group float-end">
                    <button type="submit" id="Edit_Rank_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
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
        
        renderAllRank(); //ການເອີ້ນໃຊ້ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຊັ້ນອອກມາສະແດງ

        // ຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຊັ້ນອອກມາສະແດງ
        function renderAllRank(){
          $.ajax({
            url: "{{ route('render-rank') }}",
            method: 'get',
            success: function(res){
             $("#Show_All_Rank").html(res);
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
        // ຈົບຟັງຊັນດຶງຕາຕະລາງຂໍ້ມູນຊັ້ນອອກມາສະແດງ


        // ຟັງຊັນຮັບຂໍ້ມູນຊັ່້ນຈາກຟອມເພີ່ມ
        $("#Add_Rank_Form").submit(function (e) {
          e.preventDefault();
          const fd = new FormData(this);
          $("#Add_Rank_btn").prop('disabled', true);
          $("#Add_Rank_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງບັນທຶກ...`);
          $.ajax({
            url: "{{ route('store-rank') }}",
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
                  renderAllRank();
                }
                $('#Add_Rank_Modal').modal("hide");
                $("#Add_Rank_Form")[0].reset();
                $("#Add_Rank_btn").prop('disabled', false);
                $("#Add_Rank_btn").text("ບັນທຶກ");
            },
            error:  function(err){
              $("#Add_Rank_btn").prop('disabled', false);
              $("#Add_Rank_btn").text("ບັນທຶກ");
              console.log(err);
            }
          }); 
        });

        // ຈົບຟັງຊັນຮັບຂໍ້ມູນຊັ່້ນຈາກຟອມເພີ່ມ

        // ຟັງຊັນຮັບຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ
        $(document).on('click', '.edit', function(e){
            e.preventDefault();
            let id = $(this).attr('id');
            $.ajax({
              url: "{{ route('edit-rank' , '') }}/"+id,
              method: 'get',
              data:{
                id : id,
              _token: '{{ csrf_token() }}'
              },
              success: function(res){
                $("#rank_name").val(res.rank_name);
                $("#num_rank").val(res.num_rank);
                $("#level_rank").val(res.level_rank);
                $("#short_name").val(res.short_name);
                $("#rank_id").val(res.id);
              }
            });
          });
          // ຈົບຟັງຊັນຮັບຂໍ້ມູນຊັ້ນມາສະແດງຢູ່ຟອມແກ້ໄຂ

          // ຟັງຊັນສົ່ງຂໍ້ມູນຊັ້ນໄປອັບເດດ
          $("#Edit_Rank_Form").submit(function(e){
            e.preventDefault();
            const fd = new FormData(this);
            $("#Edit_Rank_btn").prop('disabled', true);
            $("#Edit_Rank_btn").html(`<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>ກຳລັງອັບເດດ...`);
            $.ajax({
              url: "{{route('update-rank')}}",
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
                  renderAllRank();
                }
                $('#Edit_Rank_Modal').modal("hide");
                $("#Edit_Rank_Form")[0].reset();
                $("#Edit_Rank_btn").prop('disabled', false);
                $("#Edit_Rank_btn").text("ອັບເດດ");
              },
            error:  function(err){
              $("#Edit_Rank_btn").prop('disabled', false);
              $("#Edit_Rank_btn").text("ອັບເດດ");
              console.log(err);
            }
            });
          });
          // ຈົບຟັງຊັນສົ່ງຂໍ້ມູນຊັ້ນໄປອັບເດດ

          //ຟັງຊັນລົບຂໍ້ມູນຊັ້ນ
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
                      url : "{{ route('delete-rank' , '') }}/"+id,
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
                        renderAllRank();
                      }
                  });
                }
              });
          });
          // ຈົບຟັງຊັນລົບຂໍ້ມູນຊັ້ນ
      </script>
      {{--ຈົບຄຳສັ່ງ JQuery --}}


@endsection