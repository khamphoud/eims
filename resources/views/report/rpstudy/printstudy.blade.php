<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ລາຍງານຂໍ້ມູນພະນັກງານໄປຮຽນ</title>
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
        <p style="font-size: 16px;">ລາຍຊື່ພະນັກງານໄປຮຽນປະຈຳປີ {{ Carbon\Carbon::now()->format('Y')}}</p>
    </div>
    <center>
    <table class="center text-center" style="font-size: 12px;">
        <thead>
            <tr>
              <td>ລ/ດ</td>
              <td>ຊັ້ນ, ຊື່-ນາມສະກຸນ</td>
              <td>ໜ້າທີ່ຮັບຜິດຊອບ</td>
              <td>ພະແນກ</td>
              <td>ສາຂາວິຊາຮຽນ</td>
              <td>ຊື່ໂຮງຮຽນ</td>
              <td>ປະເທດ</td>
            </tr>
          </thead>
          <tbody>
            <?php 
            $i=1; 
            ?>
            @foreach ($students as $std)
            <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $std->emp->rank->rank_name }}  {{ $std->emp->flname }}</td>
            <td>
              @foreach ($std->emp->pols as $pol)
            <span class="text-dark">{{ $pol->pol_name }}</span>
            @endforeach
          </td>
            <td>{{ $std->emp->dep->dep_name }}</td>
            <td>{{ $std->major }}</td>
            <td>{{ $std->place_study }}</td>
            <td>{{ $std->country }}</td>
          </tr>
          @endforeach
          </tbody>   
    </table>
  </center>
</body>
</html>