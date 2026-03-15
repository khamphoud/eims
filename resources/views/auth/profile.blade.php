@extends('layouts.app')


{{-- ໜ້າຕ່າງໂປຣໄຟລ໌ --}}
@section('content')
<div class="card">
  <div class="card-header mb-4"><h4 class="fw-bold text-black">ໂປຣໄຟລ໌</h4></div>
  
      
{{-- ຟອມແກ້ໄຂເມວ ແລະ ລະຫັດຜ່ານ --}}
<form action="{{ route('update-profile', $user->id) }}" method="POST" class="row g-3" enctype="multipart/form-data" style="font-size: 12px;">
  @csrf
  @method('PUT')
  <div class="card-body">
        <div class="row">
          <div class="col-4">
            <div class="col-12">
              <div class="form-group callout px-2">
                <div class="row d-flex justify-content-center align-items-center">
                  <div class="col-6 mb-2">
                    <img src="{{ asset('assets/img/'.$user->emp->image) }}" alt="" width="100px" height="120px">
                  </div>
                  <div class="col-6 mb-2">
                    <h5>{{$user->emp->flname}}</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <div class="col-4">
            <div class="col-12">
              <div class="form-group callout px-2">
                <div class="col-12 mb-2 ">
                <label for="mail" class="form-label fw-bold">ອີເມວຜູ້ໃຊ້</label>
                <input type="email" class="form-control" name="mail" id="mail" value="{{ $user->mail }}" maxlength="50" placeholder="........." required style="font-size: 12px;">
                  
              </div>
              
              <div class="col-12 mb-2">
                <label for="password" class="form-label fw-bold">ລະຫັດຜ່ານ</label>
                <input type="password" class="form-control" name="password" maxlength="255" placeholder="........." style="font-size: 12px;">
                <input type="hidden" class="form-control" name="passwordhd" value="{{ $user->tel }}" maxlength="64">
                
              </div>
            </div>
          </div>
        </div>
    
    <div class="col-4">
      <div class="col-12">
        <div class="form-group callout px-2">
          <div class="col-12 mb-2">
            <label for="role" class="form-label fw-bold">ສິດຜູ້ໃຊ້</label>
            <select class="form-select" name="role" id="role" aria-label="Default select example" disabled style="font-size: 12px;">
                <option selected disabled value="">ກົດເລືອກສິດຜູ້ໃຊ້</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected':'' }}>admin</option>
                <option value="director" {{ $user->role === 'director' ? 'selected':'' }}>director</option>
                <option value="user" {{ $user->role === 'user' ? 'selected':'' }}>user</option>
              </select>
              
          </div>
          <div class="col-12 mb-2">
            <label for="tel" class="form-label fw-bold">ເບີໂທ</label>
            <input type="tel" class="form-control" name="tel" id="tel" value="{{ $user->tel }}" maxlength="13" placeholder="........." required style="font-size: 12px;">
          
          </div>
        </div>
      </div>
    </div>
    <div class="col-12">
      <hr>
      <div class="form-group float-end">
        <button type="submit" id="Edit_User_btn" class="btn btn-primary" style="font-size: 12px;">ອັບເດດ</button>
        <a href="{{ route('index') }}" class="btn btn-secondary" style="font-size: 12px;">ກັບຄືນ</a>
      </div>
      {{-- ຈົບຟອມແກ້ໄຂເມວ ແລະ ລະຫັດຜ່ານ --}}
    </div>
  </div>
</div>
</form>
</div>

{{-- ຄຳສັ່ງແຈ້ງເຕືອນເມື່ອແກ້ໄຂຂໍ້ມູນສຳເລັດ --}}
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
    {{-- ຈົບຄຳສັ່ງແຈ້ງເຕືອນເມື່ອແກ້ໄຂຂໍ້ມູນສຳເລັດ --}}
@endsection