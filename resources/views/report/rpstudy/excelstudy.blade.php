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
    <td>ລາຍຊື່ພະນັກງານໄປຮຽນປະຈຳປີ  {{ Carbon\Carbon::now()->format('Y')}}</td>
</tr>
<table>
    <thead>
        <tr>
          <th>ລ/ດ</th>
          <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
          <th>ໜ້າທີ່ຮັບຜິດຊອບ</th>
          <th>ພະແນກ</th>
          <th>ສາຂາວິຊາຮຽນ</th>
          <th>ຊື່ໂຮງຮຽນ</th>
          <th>ປະເທດ</th>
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
        <span class="badge bg-warning text-dark">{{ $pol->pol_name }}</span>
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