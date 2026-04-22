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
              <th>Kode Transaksi</th>
              <th>Tanggal</th>
              <th>Jenis Jurnal</th>
              <th>Akun Debit</th>
              <th>Debit</th>
              <th>Akun Kredit</th>
              <th>Kredit</th>
              <th>Keterangan</th>            
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; foreach ($data as $k0 => $v0) : ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $v0['kode_transaksi'] ?></td>
                <td><?= $v0['tanggal_transaksi'] ?></td>
                <td><?= $v0['nama_jenis_jurnal'] ?></td>
                <td><?= $v0['debit_kredit'] == "DEBIT" ? $v0['no_coa'].' - '.$v0['nama_akun_coa'] : '-' ?></td>
                <td><?= $v0['debit_kredit'] == "DEBIT" ? "Rp. ".number_format($v0['jumlah_transaksi'], 2, ",", ".") : "-" ?></td>
                <td><?= $v0['debit_kredit'] == "KREDIT" ? $v0['no_coa'].' - '.$v0['nama_akun_coa'] : '-' ?></td>
                <td><?= $v0['debit_kredit'] == "KREDIT" ? "Rp. ".number_format($v0['jumlah_transaksi'], 2, ",", ".") : "-" ?></td>
                <td><?= $v0['ket'] ?></td>
              <tr>
            <?php endforeach; ?>
          </tbody>
        </table>
    </div>
</body>

</html>