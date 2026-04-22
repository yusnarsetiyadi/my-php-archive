<!DOCTYPE html>
<html lang="en">

<head>
    <title>
        <?= $title; ?>
    </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <style>
      table {
        border-collapse: collapse;
      }
    </style>
</head>

<body>
    <div>
        <table border="1" cellpadding="2" width="100%">
          <thead>
            <tr>
              <th>No.</th>
              <th>Tanggal Meninggal</th>
              <th>No. RM</th>
              <th>Nama Pasien</th>
              <th>Klasifikasi Pasien</th>
              <th>Umur Pasien</th>
              <th>Jenis Kelamin</th>
              <th>Meninggal dalam 48 Jam</th>
              <th>Unit</th>
              <th>Diagnosis</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($data as $k0 => $v0) : ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $v0->meninggal_tanggal ?></td>
                <td><?= $v0->no_rm ?></td>
                <td><?= $v0->pasien_nama ?></td>
                <td><?= $v0->pasien_klasifikasi ?></td>
                <td><?= $v0->pasien_umur ?></td>
                <td><?= $v0->pasien_gender ?></td>
                <td><?= $v0->meninggal_48jam ?></td>
                <td><?= $v0->unit ?></td>
                <td><?= $v0->diagnosa ?></td>
              <tr>
            <?php endforeach; ?>
          </tbody>
        </table>
    </div>
</body>

</html>