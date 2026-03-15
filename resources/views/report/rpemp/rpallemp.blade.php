@extends('layouts.app')

{{-- ໜ້າຕ່າງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ --}}
@section('content')
{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ</li>
      </ol>
    </nav>
  </div>
  <!-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຕ່າງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ</h6></span>
        <span class="p-2 bd-highlight">
          {{-- ຟອມດຶງຂໍ້ມູນພະນັກງານທັງໝົດມາລາຍງານຕາມວັນທີເດືອນປີ --}}
          <form action="" method="get">
            @csrf
            <div class="col-sm-12">
            <span class="float-start px-2">
                <input type="date" name="monthly" value="{{ Request::get('monthly') }}" class="form-control" style="font-size: 12px;">
            </span>
            <span class="float-end">
                <button class="btn btn-primary btn-sm" style="font-size: 12px;" type="submit">
                  <i class="bi bi-paperclip"></i> <span>ດຶງຂໍ້ມູນ</span>
                </button>
              </span>
            </div>
        </form>
        {{-- ຈົບຟອມດຶງຂໍ້ມູນພະນັກງານທັງໝົດມາລາຍງານຕາມວັນທີເດືອນປີ --}}
        
        </span>
        <span class="p-2 bd-highlight">
          {{-- ຟອມສົ່ງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດຕາມວັນທີເດືອນປີໄປທີ່ໜ້າຕ່າງ PDF --}}
          <form action="{{ route('pdf-all') }}" method="get" target="_blank">
            @csrf
              <input type="hidden" name="monthly" value="{{ Request::get('monthly') }}" class="form-control" style="font-size: 12px;">
            <div class="float-end">
              <button type="submit" class="btn btn-warning btn-sm float-end" style="font-size: 12px;">
                  <i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span>
                </button>
          </div>
          </form>
          {{-- ຈົບຟອມສົ່ງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດຕາມວັນທີເດືອນປີໄປທີ່ໜ້າຕ່າງ PDF --}}
        </span>
        <span class="p-2 bd-highlight">
          {{-- ຟອມສົ່ງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດອອກເປັນ Excel --}}
          <form action="{{ route('export-all') }}" method="post">
            @csrf
              <input type="hidden" name="monthly" value="{{ Request::get('monthly') }}" class="form-control" style="font-size: 12px;">
            <div class="float-end">
            <button type="submit" class="btn btn-success btn-sm" style="font-size: 12px;">
              <i class="bi bi-box-arrow-up"></i> <span>ສົ່ງອອກ Excel</span>
            </button>
          </div>
          </form>
          {{-- ຈົບຟອມສົ່ງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດອອກເປັນ Excel --}}
      
        </span>
    </div>
   
      <div class="card-body">
        <div class="d-flex justify-content-center align-items-center">
          {{-- ສ່ວນຕາຕະລາງສະແດງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ --}}
          <table class="table table-responsive text-center table-bordered border border-dark" style="font-size: 12px;">
            <thead>
              <tr>
                <th>ລ/ດ</th>
                <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
                <th>ພະແນກ</th>
                <th>ຕຳແໜ່ງພັກ</th>
                <th>ຕຳແໜ່ງລັດ</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $i=1; 
              ?>
              @foreach ($emps as $item)         
              <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $item->rank->rank_name }}  {{ $item->flname }}</td>
                <td>{{ $item->dep->dep_name }}</td>
                <td>{{ $item->pop->pop_name }}</td>
                <td>
                  @foreach ($item->pols as $pol)
                      <span class="badge bg-warning text-dark">{{ $pol->pol_name }}</span>
                  @endforeach
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          {{-- ຈົບສ່ວນຕາຕະລາງສະແດງລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ --}}
        </div>
      </div>
    </div>

@endsection