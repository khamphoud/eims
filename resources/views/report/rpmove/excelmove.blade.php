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
    <td>ລາຍຊື່ພະນັກງານຖືກຍົກຍ້າຍ</td>
</tr>
<table>
    <thead>
        <tr>
          <th>ລ/ດ</th>
          <th>ຊື່-ນາມສະກຸນ</th>
          <th>ຈາກພະແນກເກົ່າ</th>
          <th>ໄປຢູ່ພະແນກໃໝ່</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1; 
        ?>
        @foreach ($moves as $move)
        <tr>
        <td>{{ $i++ }}</td>
        <td>ສະຫາຍ  {{ $move->emp->flname }}</td>
        <td>{{ $move->olddep->dep_name }}</td>
        <td>{{ $move->newdep->dep_name }}</td>
      </tr>
      @endforeach
      </tbody>
</table>