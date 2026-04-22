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
        .center {
            display: block;
            margin: 0 auto;
        }
        .border {
            border: 1px solid #000;
        }
        .grey {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
  <?php 
    if (!empty($notes)) {
      $notes = $notes[0];
      $notes_444 = $notes['json_data']['notes'];
    }
  ?>
    <div>
        
        <table border="0" cellpadding="2" width="100%">
            <thead>
                <tr>
                    <td colspan="2" rowspan="3">
                        <?php if($clinic['logo1']) { ?>
                            <img width="50px" src="<?= $clinic['logo1'] ?>" alt="">
                        <?php } ?>
                    </td>
                    <td align="left" colspan="2">
                        <h3><?= $clinic['clinic_name'] ?></h3>   
                    </td>
                    <td colspan="2" rowspan="2" align="right">
                        <h1 class="border">
                            &nbsp;&nbsp;<?= $form['id'] ?>&nbsp;&nbsp;
                        </h1>
                    </td>
                </tr>
                <tr>
                    <td align="left" colspan="4">
                        <?= $clinic['address'] ?>, <?= $clinic['zip_code'] ?>
                    </td>
                </tr>
                <tr>
                    <td align="left" colspan="4">
                        <?= $clinic['phone'] ?> | <?= $clinic['email'] ?> | <?= $clinic['website'] ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        &nbsp;
                    </td>
                </tr>
            </thead>
        </table>
        
        <table border="0" cellpadding="2" width="80%" class="center">
            <thead>
                <tr>
                    <td colspan="6" align="center">
                        <h2><?= $form['kode_form'] ?> - <?= $form['nama_form'] ?></h2>
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        &nbsp;
                    </td>
                </tr>
            </thead>
        </table>
        
        <table border="0" cellpadding="2" width="80%" class="table center">
            <thead>
                <tr class="grey">
                    <td align="left" width="90px">
                        No Registrasi
                    </td>
                    <td width="10px" align="center">:</td>
                    <td align="left">
                        <?= $reg['no_reg'] ? $reg['no_reg'] : '-' ?>
                    </td>
                    <td align="left" width="90px">
                        No BPJS
                    </td>
                    <td width="10px">:</td>
                    <td align="left">
                        <?= $reg['no_bpjs'] ? $reg['no_bpjs'] : '-' ?>
                    </td>
                </tr>
                <tr>
                    <td align="left">
                        Nama
                    </td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['honorifics'] . ' ' . $reg['nama_pasien'] ?>
                    </td>
                    <td align="left">
                        No KTP
                    </td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['no_ktp'] ? $reg['no_ktp'] : '-' ?>
                    </td>
                </tr>
                <tr class="grey">
                    <td align="left">No RM:</td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['no_rm'] ? $reg['no_rm'] : '-' ?>
                    </td>
                    <td align="left">
                        Data Lahir
                    </td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['tanggal_lahir'] ? $reg['tempat_lahir'] . ', ' . date('d F Y', strtotime($reg['tanggal_lahir'])) : '-' ?>
                    </td>
                </tr>
                <tr>
                    <td align="left">
                        Jenis Kelamin
                    </td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['kelamin']; ?>
                    </td>
                    <td align="left">
                        Golongan Darah
                    </td>
                    <td align="center">:</td>
                    <td align="left">
                        <?= $reg['blood_type'] ? $reg['blood_type'] : '-' ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        <hr>
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php $i = $no = $count = 0; 
                    $resume_columns = ['diagnosa_awal' => 'Diagnosa Awal', 'diagnosa_akhir' => 'Diagnosa Akhir', 'diagnosa_banding' => 'Diagnosa Banding', 'terapi_obat' => 'Terapi Obat'];
                    foreach($resume as $key => $value) {
                        if(!in_array($key, array_keys($resume_columns)) || empty($value)) continue;
                        $count++;
                        if($no == 0) { $no = 1; ?>
                            <tr <?= ($i % 3 == 0) ? 'class="grey"' : '' ?>>
                                <td>
                                    <?= $resume_columns[$key] ?>
                                </td>
                                <td align="center">:</td>
                                <td>
                                    <?= nl2br($value) ?>
                                </td>
                        <?php } else if($no == 1) { $no = 0; ?>
                                    <td>
                                        <?= $resume_columns[$key] ?>
                                </td>
                                <td align="center">:</td>
                                <td>
                                    <?= nl2br($value) ?>
                                </td>
                            </tr>
                        <?php }
                        $i++;
                    }
                    if($no == 1) { ?>
                        </tr>
                    <?php } 
                    if($count) { ?>
                    <tr>
                        <td colspan="6">
                            <hr>
                        </td>
                    </tr>
                <?php } ?>
                <tr>
                    <td colspan="6">Saya yang bertanda tangan dibawah ini:</td>
                </tr>
                <tr class="grey">
                    <td>Nama</td>
                    <td width="30px" align="center">:</td>
                    <td colspan="4"><?= isset($notes_444['nama_pemberi_pernyataan']) ? nl2br($notes_444['nama_pemberi_pernyataan']) : ''; ?></td>
                </tr>
                <tr>
                    <td>Umur/Tgl Lahir</td>
                    <td align="center">:</td>
                    <td colspan="4"><?= isset($notes_444['umur_pemberi_pernyataan']) ? nl2br($notes_444['umur_pemberi_pernyataan']) : ''; ?></td>
                </tr>
                <tr class="grey">
                    <td>Alamat</td>
                    <td align="center">:</td>
                    <td colspan="4"><?= isset($notes_444['alamat_pemberi_pernyataan']) ? nl2br($notes_444['alamat_pemberi_pernyataan']) : ''; ?></td>
                </tr>
                <tr>
                    <td>Telp</td>
                    <td align="center">:</td>
                    <td colspan="4"><?= isset($notes_444['telpon_pemberi_pernyataan']) ? nl2br($notes_444['telpon_pemberi_pernyataan']) : ''; ?></td>
                </tr>
                <tr>
                    <td colspan="6">&nbsp;</td>  
                </tr>
                <tr>
                    <td colspan="6">Menyatakan dengan sesungguhnya bahwa Saya <b><?= isset($notes_444['telpon_pemberi_pernyataan']) ? ($notes_444['status_pemberi_pernyataan']=="Pasien"? " Sendiri</b>": $notes_444['status_pemberi_pernyataan'] . "</b> dari") : ''; ?> :</td>
                </tr>
                <tr class="grey">
                    <td>Nama</td>
                    <td align="center">:</td>
                    <td colspan="4"><?= nl2br($reg['nama_pasien']) ?></td>
                </tr>
                <tr>
                    <td>Umur/Tgl Lahir</td>
                    <td align="center">:</td>
                    <td colspan="4"><?= nl2br($reg['umur']) ?></td>
                </tr>
                <tr>
                    <td colspan="6">&nbsp;</td>  
                </tr>
                <tr>
                    <td colspan="6">Dengan ini menyatakan <b>MENOLAK</b> untuk dilakukan Tindakan Medis berupa <b>RESUSITASI</b>.</td>
                </tr>
                <tr>
                    <td colspan="6">Dari penjelasan yang diberikan, telah saya mengerti segala hal yang berhubungan dengan penyakit tersebut, serta tindakan medis yang akan dilakukan dan kemungkinan pasca tindakan yang dapat terjadi sesuai penjelasan yang diberikan.</td>
                </tr>
                <tr>
                    <td colspan="3">&nbsp;</td>
                    <td colspan="3" align="center"><?= $clinic['area'] ?>, <?= date('d-m-Y', strtotime($notes['created_date'])) ?></td>
                </tr>
                <tr>
                    <td colspan="3" align="center">DPJP</td>
                    <td colspan="3" align="center">Yang membuat pernyataan</td>
                </tr>
                <tr>
                    <td colspan="3" align="center">
                        <img src="<?= $hrd['ttd']; ?>" width="100px">
                    </td>
                    <td colspan="3" align="center">
                        <img src="<?= isset($notes_444['ttd_pasien']) ? str_replace('[removed]', 'data:image/png;base64,', $notes_444['ttd_pasien']) : ''; ?>" width="100px">                    
                    </td>
                </tr>
                <tr>
                    <td colspan="3" align="center">
                        <span>(<?= $hrd['nama'] ?>)</span>
                    </td>
                    <td colspan="3" align="center">
                        <span>(<?= isset($notes_444['nama_pemberi_pernyataan']) ? nl2br($notes_444['nama_pemberi_pernyataan']) : ''; ?>)</span>
                    </td>
                </tr>
                <tr>
                    <td align="right" colspan="6">
                        &nbsp;
                    </td>
                </tr>
                <tr>
                    <td colspan="6">
                        <small style="font-size: 7px;">
                            <i>
                                <?php if($cetakan) { ?>
                                    Cetakan Ke: <?= $cetakan['no_cetak'] ?> // Tanggal Cetak :  <span><?= $cetakan['created_date'] ?></span> // Created Date : <span><?= $notes['created_date'] ?></span> //  Created By : <span><?= $cetakan['created_by'] ?></span>
                                <?php } else { ?>
                                    Tanggal Cetak :  <span><?= date('d-m-Y H:i:s') ?></span> // Created Date : <span><?= $notes['created_date'] ?></span> //  Created By : <span><?= $notes['created_by'] ?></span>
                                <?php } ?>
                            </i>
                        </small>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>

