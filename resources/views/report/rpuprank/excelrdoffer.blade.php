<tr>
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
    <td>ລາຍຊື່ພະນັກງານຮອດກຳນົດຂໍເລື່ອນຊັ້ນ</td>
</tr>
<table>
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