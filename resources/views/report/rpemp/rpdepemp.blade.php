@extends('layouts.app')

@section('content')
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານຂໍ້ມູນພະນັກງານແຍກຕາມພະແນກ</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານຂໍ້ມູນພະນັກງານແຍກຕາມພະແນກ</h6></span>
        <span class="p-2 bd-highlight">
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
        </span>
        
        <span class="p-2 bd-highlight">
          <form action="{{ route('pdf-dep') }}" method="get" target="_blank">
            @csrf
                <input type="hidden" name="monthly" value="{{ Request::get('monthly') }}" class="form-control" style="font-size: 12px;">
            <span class="float-end">
                <button class="btn btn-warning btn-sm" style="font-size: 12px;" type="submit">
                    <i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span>
                </button>
              </span>
        </form>
        </span>

        <span class="p-2 bd-highlight">
          <form action="{{ route('export-dep') }}" method="post">
            @csrf
              <input type="hidden" name="monthly" value="{{ Request::get('monthly') }}" class="form-control" style="font-size: 12px;">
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
                <th>ພະແນກ</th>
                {{-- <th>ໜ່ວຍງານ</th> --}}
                <th>ລ/ດ</th>
                <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $i=1; 
              ?>
              @foreach ($deps as $dep)
              <tr>
                <td class="align-middle fw-bold" rowspan="{{ count($dep->employees)+1 }}">{{ $dep->dep_name }}</td>
              </tr>
              @foreach ($dep->employees->sortBy('rank.num_rank') as $emp)
                <tr>
                  {{-- <td>{{ $emp->unit->unit_name }}</td> --}}
                  <td>{{ $i++ }}</td>
                  <td>{{ $emp->rank->rank_name }} {{ $emp->flname}}</td>
                </tr>
                @endforeach
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

@endsection