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
    <td>ລາຍຊື່ພະນັກງານທີ່ໄດ້ຮັບການເລື່ອນຊັ້ນ</td>
</tr>
<table>
    <thead>
        <tr>
          <th>ລ/ດ</th>
          <th>ຊື່-ນາມສະກຸນ</th>
          <th>ເລື່ອນຊັ້ນ</th>
          <th>ວັນທີ/ເດືອນ/ປີ ເລື່ອນຊັ້ນ</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1; 
        ?>
        @foreach ($upranks as $uprank)
        <tr>
        <td>{{ $i++ }}</td>
        <td>ສະຫາຍ  {{ $uprank->emp->flname }}</td>
        <td>{{ $uprank->rank->rank_name }}</td>
        <td>{{ date('d-m-Y', strtotime($uprank->date_uprank)) }}</td>
      </tr>
      @endforeach
      </tbody> 
</table>