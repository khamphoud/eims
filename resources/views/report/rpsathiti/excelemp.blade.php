


<table>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    
</tr>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
   
    <td>ສາທາລະນະລັດ ປະຊາທິປະໄຕ ປະຊາຊົນລາວ</td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    
    <td>ສັນຕິພາບ ເອກະລາດ ປະຊາທິປະໄຕ ເອກະພາບ ວັດທະນະຖາວອນ</td>
</tr>
<tr>
    <td>ກະຊວງປ້ອງກັນຄວາມສະຫງົບ</td>
</tr>
<tr>
    <td>ກົມສື່ສານ</td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td>ເລກທີ............./ສສ</td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td>ນະຄອນຫຼວງວຽງຈັນ, ວັນທີ.......................</td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    
    <td>ຈຳນວນພົນຂອງກົມສື່ສານ ປະຈຳເດືອນ  {{ Carbon\Carbon::now()->format('m/Y')}}</td>
</tr>
</table>
<table style="font-size: 12px; font-family:'Phetsarath OT'; vertical-align: center;" align="center">
  <thead>
    <tr>
      <th rowspan="2" class="align-middle">ລ/ດ</th>
      <th rowspan="2" class="align-middle">ກົມສື່ສານ</th>
      <th colspan="2">ຈຳນວນພົນ</th>
      @foreach ($rankcounts as $rankcount)
      <th colspan="2">{{ $rankcount }}</th>
      @endforeach
    </tr>
    <tr>
      <th>ລວມ</th>
      <th>ຍິງ</th>
      @foreach ($rankcounts as $rankcount)
      <th>ລວມ</th>
      <th>ຍິງ</th>
      @endforeach
    </tr>
    
  </thead>
  <tbody>
    <?php 
    $i=1; 
    $AllSum = 0;
    $AllFSum = 0;
    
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
      
    </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
      <td></td>
      <th>ລວມ</th>
      <td>{{ $AllSum }}</td>
      <td>{{ $AllFSum }}</td>
      @foreach ($totalrank as $item)
      <td>{{ $sumrank[$item]['ttrank'] }}</td>
      <td>{{ $sumrank[$item]['ttfemale'] }}</td>
      @endforeach

    </tr>
  </tfoot>
  </table>
<table>
  <tr>
    <td>ປະຈຳເດືອນ {{ Carbon\Carbon::now()->format('m')}} : ຫຼຸດ 
      {{ $deemp }}
     ເພີ່ມ
     {{ $inemp }}
    ຄົນ.</td>
  </tr>
  <tr>
    {{-- <td>ໝາຍເຫດ: </td> --}}
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td><b>ຫົວໜ້າກົມ</b></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
    <td><b>ຫົວໜ້າພະແນກການເມືອງ</b></td>
  </tr>
</table>
