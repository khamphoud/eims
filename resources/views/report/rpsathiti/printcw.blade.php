<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ລາຍງານສະຖິຕິລູກ-ເມຍຂອງກົມສື່ສານປະຈຳເດືອນ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <style>
   @font-face {
            font-family: 'Phetsarath OT';
            font-weight: normal;
            font-style: normal;
            font-variant: normal;
            src: url("fonts/PhetsarathOT.ttf") format('truetype');
      }
      * {
        font-family: 'Phetsarath OT';
        
      }
      table, th, td {
      border: 1px solid black;
      border-collapse: collapse;
      }
      
     
    </style>
</head>
<body>
<center>
  <div class="col-12 d-flex justify-content-center">
    <img src="{{ public_path('assets/img/logo/Emblem_Laos.png') }}" alt="logo" width="55px" height="50px">
  </div>

<div class="col-12 d-flex justify-content-center">
<span style="font-family:'Phetsarath OT';font-size: 12px;">ສາທາລະນະລັດ ປະຊາທິປະໄຕ ປະຊາຊົນລາວ</span>
</div>
<div class="col-12 d-flex justify-content-center">
  <p style="font-size: 12px;">ສັນຕິພາບ ເອກະລາດ ປະຊາທິປະໄຕ ເອກະພາບ ວັດທະນະຖາວອນ</p>
</center>
</div>
<div class="col-12 d-flex justity-content-start">
  <p style="font-size: 12px;">ກະຊວງປ້ອງກັນຄວາມສະຫງົບ</p>
</div>
<div class="col-12 d-flex justify-content-between">

          <span style="font-size: 12px;">ກົມສື່ສານ</span>
        </div>
        <div class="col-12 text-end" style="text-align: right;">

          <span style="font-size: 12px;">ເລກທີ............./ສສ</span>
        </div>
      <div class="col-12 d-flex text-end" style="text-align: right;">

          <p style="font-size: 12px;">ນະຄອນຫຼວງວຽງຈັນ, ວັນທີ.......................</p>
      </div>
      <div class="col-12 d-flex justify-content-center text-center" style="text-align: center;">

          <p style="font-size: 16px;">ຈຳນວນພົນ(ລູກ-ເມຍ)ຂອງກົມສື່ສານ ປະຈຳເດືອນ  {{ Carbon\Carbon::now()->format('m/Y')}}</p>
      </div>
  <table class="table table-bordered text-center border border-dark" style="font-size: 12px; align-items: center;">
    <thead>
      <tr>
        <td rowspan="2" class="align-middle">ລ/ດ</td>
        <td rowspan="2" class="align-middle">ກົມສື່ສານ</td>
        <td colspan="2">ຈຳນວນພົນ</td>
        @foreach ($rankcounts as $rankcount)
        <td colspan="2">{{ $rankcount }}</td>
        @endforeach
        <td colspan="2">ອຸດໜຸນຄອບຄົວ</td>
      </tr>
      <tr>
        <td>ລວມ</td>
        <td>ຍິງ</td>
        @foreach ($rankcounts as $rankcount)
        <td>ລວມ</td>
        <td>ຍິງ</td>
        @endforeach
        <td>ລູກ</td>
        <td>ເມຍ</td>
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
       
        
        <td>{{ $collect[$d_name]['ctotal'] ?? '' }}</td>
        <td>{{ $collect[$d_name]['hwtotal'] ?? '' }}</td>
       
        @if(isset($collect[$d_name]))
        <?php
        $cSum += $collect[$d_name]['ctotal'];
        $hwSum += $collect[$d_name]['hwtotal'];
        ?>
        @endif
      
        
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
        <td>ລວມ</td>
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
    <div class="col-12 text-center">

      <span style="font-size: 12px;">ຫົວໜ້າກົມ</span>
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <span style="font-size: 12px;">ຫົວໜ້າພະແນກການເມືອງ</span>
  </div>
      
</body>
</html>