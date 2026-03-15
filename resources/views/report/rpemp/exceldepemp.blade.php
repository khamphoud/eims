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
    <td>ລາຍງານຂໍ້ມູນພະນັກງານທັງໝົດ</td>
</tr>
<tr></tr>
<table class="table table-responsive text-center table-bordered border border-dark" style="font-size: 12px;">
    <thead>
        <tr>
          <th>ພະແນກ</th>
          {{-- <th>ໜ່ວຍງານ</th> --}}
          <th>ລ/ດ</th>
          <th>ຊັ້ນ, ຊື່-ນາມສະກຸນ</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $i=1; 
        ?>
        @foreach ($deps as $dep)
        <tr>
          <td class="align-middle fw-bold" rowspan="{{ count($dep->employees)+1 }}">{{ $dep->dep_name }}</td>
        </tr>
        @foreach ($dep->employees->sortBy('rank.num_rank') as $emp)
          <tr>
            {{-- <td>{{ $emp->unit->unit_name }}</td> --}}
            <td>{{ $i++ }}</td>
            <td>{{ $emp->rank->rank_name }} {{ $emp->flname}}</td>
          </tr>
          @endforeach
        @endforeach
      </tbody>
  </table>
  
