<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດຂອງກົມສື່ສານ</title>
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

          <p style="font-size: 12px;">ກົມສື່ສານ</p>
  </div>
      
      <div class="col-12 text-center">

          <p style="font-size: 16px;">ລາຍຊື່ພະນັກງານທັງໝົດຂອງກົມສື່ສານ</p>
      </div>
  <table class="table table-bordered text-center border border-dark" style="font-size: 12px;">
    <thead>
        <tr>
          <td>ລ/ດ</td>
          <td>ຊັ້ນ, ຊື່-ນາມສະກຸນ</td>
          <td>ພະແນກ</td>
          <td>ຕຳແໜ່ງພັກ</td>
          <td>ຕຳແໜ່ງລັດ</td>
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
                <span class="text-dark">{{ $pol->pol_name }}</span>
            @endforeach
          </td>
        </tr>
        @endforeach
      </tbody>
      
    </table>

</body>
</html>