@extends('layouts.app')

@section('content')
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານການເລື່ອນຊັ້ນ</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານການເລື່ອນຊັ້ນ</h6></span>
        <span class="p-2 bd-highlight">
          <form action="" method="get">
            @csrf
            <div class="col-sm-12">
            <span class="float-start px-2">
                <input type="text" name="month" value="{{ Request::get('month') }}" class="form-control" placeholder="ເດືອນເລື່ອນ" style="font-size: 12px;">
                <input type="text" name="year" value="{{ Request::get('year') }}" class="form-control" placeholder="ປີເລື່ອນ" style="font-size: 12px;">
            </span>
            <span class="float-end">
                <button class="btn btn-primary btn-sm" style="font-size: 12px;" type="submit">
                  <i class="bi bi-paperclip"></i> <span>ດຶງຂໍ້ມູນ</span>
                </button>
              </span>
            </div>
        </form>
        </span>
        
        <span class="p-2 bd-highlight">
          <form action="{{ route('pdf-uprank') }}" method="get" target="_blank">
            @csrf
                <input type="hidden" name="month" value="{{ Request::get('month') }}" class="form-control" style="font-size: 12px;">
                <input type="hidden" name="year" value="{{ Request::get('year') }}" class="form-control" style="font-size: 12px;">
            <span class="float-end">
                <button class="btn btn-warning btn-sm" style="font-size: 12px;" type="submit">
                    <i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span>
                </button>
              </span>
        </form>
        </span>

        <span class="p-2 bd-highlight">
          <form action="{{ route('export-uprank') }}" method="post">
            @csrf
              <input type="hidden" name="month" value="{{ Request::get('month') }}" class="form-control" style="font-size: 12px;">
              <input type="hidden" name="year" value="{{ Request::get('year') }}" class="form-control" style="font-size: 12px;">
            <div class="float-end">
            <button type="submit" class="btn btn-success btn-sm" style="font-size: 12px;">
              <i class="bi bi-box-arrow-up"></i> <span>ສົ່ງອອກ Excel</span>
            </button>
          </div>
          </form>
      
        </span>
    </div>
   
      <div class="card-body">
        <div class="d-flex justify-content-center align-items-center">
          <table class="table table-responsive text-center table-bordered border border-dark" style="font-size: 12px;">
            <thead>
              <tr>
                <th>ລ/ດ</th>
                <th>ຊື່-ນາມສະກຸນ</th>
                <th>ເລື່ອນຊັ້ນ</th>
                <th>ວັນທີ/ເດືອນ/ປີ ເລື່ອນຊັ້ນ</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $i=1; 
              ?>
              @foreach ($upranks as $uprank)
              <tr>
              <td>{{ $i++ }}</td>
              <td>ສະຫາຍ  {{ $uprank->emp->flname }}</td>
              <td>{{ $uprank->rank->rank_name }}</td>
              <td>{{ date('d-m-Y', strtotime($uprank->date_uprank)) }}</td>
            </tr>
            @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

@endsection