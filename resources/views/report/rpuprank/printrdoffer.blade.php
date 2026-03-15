<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ລາຍງານຂໍ້ມູນພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</title>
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
      .center {
  margin-left: auto;
  margin-right: auto;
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
    
              <p style="font-size: 12px;">ກົມສື່ສານ</p>
      </div>
          
    <div class="col-12 text-center">
        <p style="font-size: 16px;">ລາຍຊື່ພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</p>
    </div>
    <table class="center text-center" style="font-size: 12px;">
      <thead>
        <tr>
          <td>ລ/ດ</td>
          <td>ຊັ້ນ, ຊື່-ນາມສະກຸນ</td>
          <td>ໜ້າທີ່ຮັບຜິດຊອບ</td>
          <td>ພະແນກ</td>
          <td>ວ/ດ/ປເລື່ອນຊັ້ນລ່າສຸດ</td>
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
          <span class="text-dark">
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

</body>
</html>