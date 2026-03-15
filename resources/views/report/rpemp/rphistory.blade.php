@extends('layouts.app')

@section('content')
<div class="pagetitle">
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index')}}">ໜ້າຫຼັກ</a></li>
        <li class="breadcrumb-item active">ລາຍງານປະຫວັດພະນັກງານ</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <div class="card">
    <div class="card-header d-flex bd-highlight" style="background-color: #82EEFD">
        <span class="me-auto p-2 bd-highlight"><h6 class="fw-bold text-dark">ລາຍງານປະຫວັດພະນັກງານ</h6></span>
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
            <form id="searchForm">
                <input type="text" id="searchInput" class="form-control" style="font-size: 12px;" placeholder="ຄົ້ນຫາ...">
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
                <th>ໄຟລ໌ປະຫວັດ</th>
              </tr>
            </thead>
            <tbody id="searchResults">
              <?php 
              $i=1; 
              ?>
              @foreach ($emps as $emp)
                <tr>
                  <td>{{ $i++ }}</td>
                  <td>{{ $emp->rank->rank_name }} {{ $emp->flname}}</td>
                  <td><a href="{{ url('assets/doc/doc-emp/',$emp->CV) }}" target="_blank" class="btn btn-sm btn-warning" rel="noopener noreferrer" style="font-size: 12px;"><i class="bi bi-printer"></i> <span>ພິມລາຍງານ</span></a></td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <script>
        $('#searchInput').on('keyup', function () {
            var query = $(this).val();
    
            $.ajax({
                url: '{{ route("search-history") }}',
                type: 'GET',
                data: {query: query},
                success: function (response) {
                    var results = '';
                    let i = 1;
                    $.each(response, function (key, value) {
                        results += '<tr><td>' + i++ + '</td>'; // Adjust based on your model fields
                        results += '<td><span>'+value.rank_name+'</span>   <span>' + value.flname + '</span></td>'; // Adjust based on your model fields
                        results += "<td><a href='/assets/doc/doc-emp/"+value.CV+"' target='_blank' class='btn btn-sm btn-warning' rel='noopener noreferrer' style='font-size: 12px;'><i class='bi bi-printer'></i> <span>ພິມລາຍງານ</span></a></td></tr>"; // Adjust based on your model fields
                    });
                    $('#searchResults').html(results);
                }
            });
        });
    </script>
    
@endsection