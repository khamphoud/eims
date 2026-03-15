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
    <td>ລາຍຊື່ພະນັກງານສະເໜີເລື່ອນຊັ້ນ</td>
</tr>
<table>
    <thead>
        <tr>
          <th>ລ/ດ</th>
          <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
          <th>ໜ້າທີ່ຮັບຜິດຊອບ</th>
          <th>ພະແນກ</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1; 
        ?>
        @foreach ($offers as $offer)
        <tr>
        <td>{{ $i++ }}</td>
        <td>{{ $offer->emp->rank->rank_name }}  {{ $offer->emp->flname }}</td>
        <td>
          @foreach ($offer->emp->pols as $pol)
        <span class="badge bg-warning text-dark">{{ $pol->pol_name }}</span>
        @endforeach
      </td>
        <td>{{ $offer->emp->dep->dep_name }}</td>
      </tr>
      @endforeach
      </tbody>  
</table>