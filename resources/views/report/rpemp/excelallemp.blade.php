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
    <td>ລາຍຊື່ພະນັກງານແຍກຕາມພະແນກ</td>
</tr>
<tr></tr>
<table class="table table-responsive text-center table-bordered border border-dark" style="font-size: 12px;">
    <thead>
      <tr>
        <th>ລ/ດ</th>
        <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
        <th>ພະແນກ</th>
        <th>ຕຳແໜ່ງພັກ</th>
        <th>ຕຳແໜ່ງລັດ</th>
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
              <span class="badge bg-warning text-dark">{{ $pol->pol_name }}</span>
          @endforeach
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
 