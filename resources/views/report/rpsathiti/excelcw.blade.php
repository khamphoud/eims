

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
        
        <td>ຈຳນວນພົນ(ລູກ-ເມຍ)ຂອງກົມສື່ສານ ປະຈຳເດືອນ  {{ Carbon\Carbon::now()->format('m/Y')}}</td>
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
          <?php
          $cSum += $collect[$d_name]['ctotal'];
          $hwSum += $collect[$d_name]['hwtotal'];
          ?>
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
    <table>
      <tr>
        <td><?php 
          $decw = $dec + $dehw;  
          $incw = $inc + $inhw;  
          ?>
          ປະຈຳເດືອນ {{ Carbon\Carbon::now()->format('m')}} : ຫຼຸດ 
            {{ $decw }} ເພີ່ມ  
            {{ $incw }}  ຄົນ.
            </td>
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
    