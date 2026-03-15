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
    <td>ລາຍຊື່ພະນັກງານທີ່ບໍ່ຖືກເລື່ອນຊັ້ນ</td>
</tr>
<table>
    <thead>
        <tr>
          <th>ລ/ດ</th>
          <th>ຊື່-ນາມສະກຸນ</th>
          <th>ຊັ້ນປັດຈຸບັນ</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1; 
        ?>
        @foreach ($offers as $offer)
        {{-- @dd($offer->emp->flname) --}}
<tr>
<td>{{ $i++ }}</td>
<td>ສະຫາຍ  {{ $offer->emp->flname }}</td>
<td>{{ $offer->emp->rank->rank_name }}</td>
</tr>
@endforeach
      </tbody>
</table>