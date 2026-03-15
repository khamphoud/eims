@extends('layouts.app')


@section('content')
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານສະຖິຕິ(ລູກ-ເມຍ)ຂອງພະນັກງານປະຈໍາເດືອນ</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານສະຖິຕິ(ລູກ-ເມຍ)ຂອງພະນັກງານປະຈໍາເດືອນ</h6></span>
        <span class="p-2 bd-highlight">
          <form action="" method="get">
            @csrf
            <div class="col-sm-12">
            <span class="float-start px-2">
                <input type="date" name="empmonthly" value="{{ Request::get('empmonthly') }}" class="form-control" style="font-size: 12px;">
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
          <form action="{{ route('pdf-cw') }}" method="get"  target="_blank">
            @csrf
              <input type="hidden" name="empmonthly" value="{{ Request::get('empmonthly') }}" class="form-control" style="font-size: 12px;">
            <div class="float-end">
            <button type="submit" class="btn btn-warning btn-sm float-end" style="font-size: 12px;">
              <i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span>
            </button>
          </div>
          </form>
        </span>
        <span class="p-2 bd-highlight">
          <form action="{{ route('export-cw') }}" method="post">
            @csrf
              <input type="hidden" name="empmonthly" value="{{ Request::get('empmonthly') }}" class="form-control" style="font-size: 12px;">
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
                <th rowspan="2" class="align-middle">ລ/ດ</th>
                <th rowspan="2" class="align-middle">ກົມສື່ສານ</th>
                <th colspan="2">ຈຳນວນພົນ</th>
                @foreach ($rankcounts as $rankcount)
                <th colspan="2">{{ $rankcount }}</th>
                @endforeach
                <th colspan="2">ອຸດໜຸນຄອບຄົວ</th>
              </tr>
              <tr>
                <th>ລວມ</th>
                <th>ຍິງ</th>
                @foreach ($rankcounts as $rankcount)
                <th>ລວມ</th>
                <th>ຍິງ</th>
                @endforeach
                <th>ລູກ</th>
                <th>ເມຍ</th>
              </tr>
              
            </thead>
            <tbody>
              <?php 
              $i=1; 
              $AllSum = 0;
              $AllFSum = 0;
             
              
              ?>
              <?php 
              $cSum = 0;
              $hwSum = 0;
              $cAll = 0;
              $hwAll = 0;
              ?>
              @foreach ($report as $d_name => $value)
              <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $d_name }}</td>
                <?php 
                $DSum = 0;
                $DFSum = 0;
                ?>
                @foreach ($rankcounts as $rankcount)
                @if(isset($report[$d_name][$rankcount]))
                <?php 
                  $DSum += $report[$d_name][$rankcount]['rtotal']; 
                  $DFSum += $report[$d_name][$rankcount]['rfemale']; 
                 ?>
                 @endif
                @endforeach
                <?php 
                  $AllSum += $DSum;
                  $AllFSum += $DFSum;
                ?>
                <td>{{ $DSum }}</td>
                <td>{{ $DFSum }}</td>
                @foreach ($rankcounts as $rankcount)
                <td>{{ $report[$d_name][$rankcount]['rtotal'] ?? '' }}</td>
                <td>{{ $report[$d_name][$rankcount]['rfemale'] ?? '' }}</td>
                @endforeach
                {{-- @foreach ($cwcount as $cwc) --}}
                
                <td>{{ $collect[$d_name]['ctotal'] ?? '' }}</td>
                <td>{{ $collect[$d_name]['hwtotal'] ?? '' }}</td>
               
                {{-- @endforeach --}}
                
                {{-- @foreach ($cwcount as $cwc) --}}
                @if(isset($collect[$d_name]))
                <?php
                $cSum += $collect[$d_name]['ctotal'];
                $hwSum += $collect[$d_name]['hwtotal'];
                ?>
                 @endif
                {{-- @endforeach --}}
                
              </tr>
              @endforeach
             
            </tbody>
            <tfoot>
              <?php 
                $cAll += $cSum;
                $hwAll += $hwSum;
              ?>
              <tr>
                <td></td>
                <th>ລວມ</th>
                <td>{{ $AllSum }}</td>
                <td>{{ $AllFSum }}</td>
                @foreach ($totalrank as $item)
                <td>{{ $sumrank[$item]['ttrank'] }}</td>
                <td>{{ $sumrank[$item]['ttfemale'] }}</td>
                @endforeach
                <td>{{$cAll}}</td>
                <td>{{$hwAll}}</td>
              </tr>
            </tfoot>
          </table>
        </div>
        <div class="col-12 d-flex justify-content-start">
          <?php 
          $decw = $dec + $dehw;  
          $incw = $inc + $inhw;  
          ?>
          <p style="font-size: 12px;">ປະຈຳເດືອນ {{ Carbon\Carbon::now()->format('m')}} : ຫຼຸດ 
            {{ $decw }} ເພີ່ມ  
            {{ $incw }}  ຄົນ.
            </p>
          
      </div>
        <div class="col-12 d-flex justify-content-start">
          {{-- <p style="font-size: 12px;">ໝາຍເຫດ: </p> --}}
        </div>
      </div>
    </div>

@endsection