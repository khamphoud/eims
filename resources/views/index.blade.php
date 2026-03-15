@extends('layouts.app')

{{-- ໜ້າຕ່າງໜ້າຫຼັກ --}}
@section('content')

{{-- ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຫຼັກ --}}
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item set-text"></li>
      </ol>
    </nav>
  </div>
  {{-- ຈົບສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຫຼັກ --}}

  <section class="section dashboard">
    <div class="col-xl-12">
      <div class="row">
        <div class="col-xl-8">

    <div class="card">
      <div class="card-body">
        <!-- ສ່ວນປຸ່ມໂຄງຮ່າງການຈັດຕັ້ງພະແນກ -->
        <center>
        <ul class="nav nav-pills mb-2 mt-3" role="tablist" style="font-size: 12px;">
          <li class="nav-item" role="presentation">
            <a class="nav-link active" data-bs-toggle="pill" href="#home" type="button" role="tab" aria-selected="true">ໂຄງຮ່າງການຈັດຕັ້ງກົມ</a>
          </li>
          @foreach($deps as $tab)
          <li class="nav-item" role="presentation">
            <a class="nav-link" data-bs-toggle="pill" href="#{{ $tab->id }}" type="button" role="tab" aria-selected="false">{{ $tab->dep_name }}</a>
          </li>
          @endforeach
        </ul>
      </center>
        <!-- ຈົບສ່ວນປຸ່ມໂຄງຮ່າງການຈັດຕັ້ງພະແນກ -->

        <div class="tab-content pt-2" id="myTabContent">
          {{-- ສ່ວນສະແດງໂຄງຮ່າງການຈັດຕັ້ງກົມສື່ສານ --}}
          <div class="tab-pane fade show active" id="home" role="tabpanel">
            <div class="card-body" style="background-color: #fff">
              <center><h6 class="text-dark fw-bold mb-2">ໂຄງຮ່າງການຈັດຕັ້ງກົມສື່ສານ</h6></center>
              <hr>
              <div class="row justify-content-center">
                @foreach($emps as $emp)
                @foreach($emp->pols as $pol)
                @if($emp->emp_status != 'ປົດປະຈຳການ')
                @if($pol->pol_name == "ຫົວໜ້າກົມສື່ສານ")
                <div class="col-sm-6 col-md-4 col-lg-3">
                  <div class="card bg-success">
                    <div class="card-body p-2 text-center">
                      <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                        <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                      <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                    </div>
                  </div>
                </div>
                  @endif
                  @endif
                  @endforeach
                 @endforeach
                </div>
              <hr class="mt-0">
              <div class="row justify-content-center">
                @foreach($emps as $emp)
                @foreach($emp->pols as $pol)
                @if($emp->emp_status != 'ປົດປະຈຳການ')
                @if($pol->pol_name == "ຮອງຫົວໜ້າກົມສື່ສານ")
                  <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-danger">
                      <div class="card-body p-2 text-center">
                        <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                          <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                        <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                            </div>
                          </div>
                        </div>
                      @endif
                      @endif
                      @endforeach
                    @endforeach
                    </div>
                <hr class="mt-0">
                <div class="row justify-content-center">
                  @foreach($emps as $emp)
                  @foreach($emp->pols as $pol)
                  @if($emp->emp_status != 'ປົດປະຈຳການ')
                @if($pol->pol_name == "ຫົວໜ້າພະແນກ")
                  <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-primary">
                      <div class="card-body p-2 text-center"> 
                        <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                          <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                          <p class=" mb-2 text-white bg-warning" style="font-size: 12px;">{{ $emp->dep->dep_name }}</p>
                          <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                          </div>
                        </div>
                      </div>
                      @endif
                      @endif
                    @endforeach
                    @endforeach
                  </div>
                </div>
          </div>
          {{-- ຈົບສ່ວນສະແດງໂຄງຮ່າງການຈັດຕັ້ງກົມສື່ສານ --}}

  {{-- ສ່ວນສະແດງໂຄງຮ່າງການຈັດຕັ້ງພະແນກ --}}
  @foreach($deps as $tab)
  <div class="tab-pane fade" id="{{ $tab->id }}" role="tabpanel">
    <div class="card-body" style="background-color: #fff">
      <center><h6 class="text-dark fw-bold mb-2">ໂຄງຮ່າງການຈັດຕັ້ງ{{$tab->dep_name}}</h6></center>
      <hr>
      <div class="row justify-content-center">
        @foreach($emps as $emp)
        @foreach($emp->pols as $pol)
        @if($emp->emp_status != 'ປົດປະຈຳການ')
        @if($pol->pol_name == "ຫົວໜ້າພະແນກ" && $emp->dep_id == $tab->id)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card bg-success">
            <div class="card-body p-2 text-center">
              <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
              <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
            </div>
          </div>
        </div>
        @endif
        @endif
       @endforeach
       @endforeach
        </div>
      <hr class="mt-0">
      <div class="row justify-content-center">
        @foreach($emps as $emp)
              @foreach($emp->pols as $pol)
              @if($emp->emp_status != 'ປົດປະຈຳການ')
              @if($pol->pol_name == "ຮອງຫົວໜ້າພະແນກ" && $emp->dep_id == $tab->id)
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card bg-danger">
              <div class="card-body p-2 text-center">
                <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                  <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                    </div>
                  </div>
                </div>
              @endif
              @endif
            @endforeach
            @endforeach
            </div>
        <hr class="mt-0">
        <div class="row justify-content-center">
          @foreach($emps as $emp)
          @foreach($emp->pols as $pol)
          @if($emp->emp_status != 'ປົດປະຈຳການ')
          @if($pol->pol_name == "ຫົວໜ້າໜ່ວຍງານ" && $emp->dep_id == $tab->id && $emp->unit_id == $emp->unit->id)
          <div class="col-sm-6 col-md-4 col-lg-3">

            <div class="card bg-primary">
              <div class="card-body p-2 text-center"> 
                <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                  <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                  <span class="bg-warning text-dark" style="font-size: 12px;">
                    {{ $emp->unit->unit_name }}
                  </span>
                  <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                  </div>
                </div>
              </div>
              @endif
              @endif
            @endforeach
            @endforeach
          </div>
          <hr class="mt-0">
        <div class="row justify-content-center">
          @foreach($emps as $emp)
          @foreach($emp->pols as $pol)
          @if($emp->emp_status != 'ປົດປະຈຳການ')
          @if($pol->pol_name == "ຮອງຫົວໜ້າໜ່ວຍງານ" && $emp->dep_id == $tab->id && $emp->unit_id == $emp->unit->id)
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card bg-primary">
              <div class="card-body p-2 text-center"> 
                <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                  <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                  <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                  </div>
                </div>
              </div>
              @endif
              @endif
            @endforeach
            @endforeach
          </div>
          <hr class="mt-0">
        <div class="row justify-content-center">
          @foreach($emps as $emp)
          @foreach($emp->pols as $pol)
          @if($emp->emp_status != 'ປົດປະຈຳການ')
          @if($pol->pol_name == "ວິຊາການ" && $emp->dep_id == $tab->id && $emp->unit_id == $emp->unit->id)
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card bg-primary">
              <div class="card-body p-2 text-center"> 
                <img src="{{url('assets/img/'.$emp->image)}}" class="mb-2 w-100" width="70" height="110" alt="">
                  <p class=" mb-2 text-white" style="font-size: 12px;">{{ $pol->pol_name }}</p>
                  <p class="mb-0 text-white" style="font-size: 12px;">{{ $emp->rank->rank_name }}   {{ $emp->flname }}</p>
                  </div>
                </div>
              </div>
              @endif
              @endif
            @endforeach
            @endforeach
          </div>
        </div>
      </div>
      @endforeach
      {{-- ຈົບສ່ວນສະແດງໂຄງຮ່າງການຈັດຕັ້ງພະແນກ --}}
          </div>
        </div>
      </div>
      </div>
    
      {{-- ສ່ວນສະແດງຈຳນວນພະນັກງານ --}}
    <div class="col-xl-4">
        <div class="card info-card customers-card">
          <div class="card-body">
            <div class="card-title">
              <span class="fw-semibold text-dark">ຈຳນວນພະນັກງານ</span><span> | ປະຈຳເດືອນ {{ Carbon\Carbon::now()->format('m') }}</span>
            </div>
            <div class="d-flex align-items-center">

              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                <i class="bi bi-people"></i>
              </div>
              <div class="ps-3">
                <h6 class="fw-semibold">ລວມ {{ $totalemp }} ຄົນ | ຍິງ {{ $femaleemp }} ຄົນ</h6>
                <span class="small pt-2 ps-1 text-success">ເພີ່ມຂຶ້ນ {{ $deemp ?? '0'}} ຄົນ</span>
                <span class="small pt-2 ps-1 text-danger"> | ຫຼຸດລົງ {{ $inemp ?? '0'}} ຄົນ</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    {{-- ຈົບສ່ວນສະແດງຈຳນວນພະນັກງານ --}}

  </section>


  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <script>
    // ຟັງຊັນກຳນົດໃຫ້ຊື່ປຸ່ມໂຄງຮ່າງການຈັດຕັ້ງພະແນກໄປສະແດງຢູ່ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຫຼັກ
       $(document).ready(function() {

        var setText = $('.breadcrumb .set-text');
        
        // Initialize .breadcrumb for the existing '.nav-tabs .active'.
        setText.addClass('active');
        var initText = $('.nav-pills .active').text();
        setText.text(initText);
        
        $('.nav-pills li a').on('click', function () {
          setText.text($(this).text());
        });
         
    });
    // ຈົບຟັງຊັນກຳນົດໃຫ້ຊື່ປຸ່ມໂຄງຮ່າງການຈັດຕັ້ງພະແນກໄປສະແດງຢູ່ສ່ວນເມນູຫົວຂໍ້ຂອງໜ້າຫຼັກ
  </script>


@endsection
