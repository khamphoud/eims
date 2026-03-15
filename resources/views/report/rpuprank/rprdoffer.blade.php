@extends('layouts.app')

@section('content')
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</h6></span>
        <span class="p-2 bd-highlight">
          <form action="" method="get">
            @csrf
            <div class="col-sm-12">
            <span class="float-start px-2">
                <input type="date" name="year" value="{{ Request::get('year') }}" class="form-control" placeholder="ປີທີ່ສົ່ງພະນັກງານໄປຮຽນ" style="font-size: 12px;">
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
          <form action="{{ route('pdf-rdoffer') }}" method="get" target="_blank">
            @csrf
                <input type="hidden" name="year" value="{{ Request::get('year') }}" class="form-control" style="font-size: 12px;">
            <span class="float-end">
                <button class="btn btn-warning btn-sm" style="font-size: 12px;" type="submit">
                    <i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span>
                </button>
              </span>
        </form>
        </span>

        <span class="p-2 bd-highlight">
          <form action="{{ route('export-rdoffer') }}" method="post">
            @csrf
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
                <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
                <th>ໜ້າທີ່ຮັບຜິດຊອບ</th>
                <th>ພະແນກ</th>
                <th>ວ/ດ/ປເລື່ອນຊັ້ນລ່າສຸດ</th>
              </tr>
            </thead>
            <tbody>
              <?php 
              $i=1; 
              $yy = 0;
              ?> 
              @foreach ($rdoffers as $rdoffer)
              <?php 
              $cy = Carbon\Carbon::now()->format('Y');
              $ry = date('Y', strtotime($rdoffer->date_up_rank));
              $yy = $cy - $ry;
              ?>
              
              @if($rdoffer->emp_status != 'ໂຈະຊັ້ນ')
              @if(
              $rdoffer->rank->level_rank == 'ນາຍພັນ' ||
              $rdoffer->rank->level_rank == 'ນາຍຮ້ອຍ' ||
              $rdoffer->rank->level_rank == 'ວາທີນາຍຮ້ອຍ' ||
              $rdoffer->rank->level_rank == 'ນາຍສິບ' ||
              $rdoffer->rank->level_rank == 'ນັກຮົບ' 
              )
              @if( 
              $yy == 8 ||
              $yy == 4 ||
              $yy == 6 ||
              $yy == 3 ||
              $yy == 2 ||
              $yy == 1 
              )
              <tr>
              <td>{{ $i++ }}</td>
              <td>{{$rdoffer->rank->rank_name}}  {{ $rdoffer->flname }}</td>
              <td>
                @foreach ($rdoffer->pols as $pol)
                <span class="badge bg-warning text-dark">
                  {{ $pol->pol_name }}
                </span>
                @endforeach
              </td>
              <td>{{ $rdoffer->dep->dep_name }}</td>
              <td>{{ date('d/m/Y', strtotime($rdoffer->date_up_rank)) }}</td>
            </tr>
            @endif
            @endif
            @endif
            @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

@endsection