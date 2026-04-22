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
    
      <div >
          <h3 id="table_order_rad_total_kunj_title">Kunjungan Radiologi Tahun  <?= $start_year; ?> - <?= $end_year; ?></h3></h3>
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead>
                  <tr>
                      <th class="text-center align-middle"></th>
                      <th class="text-center align-middle">JAN</th>
                      <th class="text-center align-middle">FEB</th>
                      <th class="text-center align-middle">MAR</th>
                      <th class="text-center align-middle">APR</th>
                      <th class="text-center align-middle">MAY</th>
                      <th class="text-center align-middle">JUN</th>
                      <th class="text-center align-middle">JUL</th>
                      <th class="text-center align-middle">AGS</th>
                      <th class="text-center align-middle">SEP</th>
                      <th class="text-center align-middle">OCT</th>
                      <th class="text-center align-middle">NOV</th>
                      <th class="text-center align-middle">DEC</th>
                      <th class="text-center align-middle"><b>TOTAL</b></th>
                  </tr>
              </thead>
              <tbody>
                  <?php 
                    $jan = $feb = $mar = $apr = $may = $jun = $jul = $ags = $sep = $oct = $nov = $des = $total =  0;
                    foreach($total_kunjungans as $total_kunjungan) : ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_kunjungan['tahun']?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jan'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['feb'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['mar'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['apr'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['may'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jun'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jul'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['ags'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['sep'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['oct'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['nov'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['des'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['total_month'] ?></td>
                      </tr>
                  <?php $jan += $total_kunjungan['jan']; $feb += $total_kunjungan['feb']; $mar += $total_kunjungan['mar']; $apr += $total_kunjungan['apr']; $may += $total_kunjungan['may']; $jun += $total_kunjungan['jun']; $jul += $total_kunjungan['jul']; $ags += $total_kunjungan['ags']; $sep += $total_kunjungan['sep']; $oct += $total_kunjungan['oct']; $nov += $total_kunjungan['nov']; $des += $total_kunjungan['des']; $total += $total_kunjungan['total_month']; 
                endforeach; ?>
                <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><b>TOTAL</b></td>
                        <td style="text-align: right;"><?= $jan ?></td>
                        <td style="text-align: right;"><?= $feb ?></td>
                        <td style="text-align: right;"><?= $mar ?></td>
                        <td style="text-align: right;"><?= $apr ?></td>
                        <td style="text-align: right;"><?= $may ?></td>
                        <td style="text-align: right;"><?= $jun ?></td>
                        <td style="text-align: right;"><?= $jul ?></td>
                        <td style="text-align: right;"><?= $ags ?></td>
                        <td style="text-align: right;"><?= $sep ?></td>
                        <td style="text-align: right;"><?= $oct ?></td>
                        <td style="text-align: right;"><?= $nov ?></td>
                        <td style="text-align: right;"><?= $des ?></td>
                        <td style="text-align: right;"><?= $total ?></td>
                      </tr>
              </tbody>
              
          </table>
      </div>
      <br>
      <div>

      <?php if (!empty($total_kunjungans)) : ?>
        <?php if ($total_kunjungans[count($total_kunjungans) - 1]['tahun'] == $end_year) : $total_kunjungan = $total_kunjungans[count($total_kunjungans) - 1];?>
        <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead>
                  <tr>
                      <th class="text-center align-middle"></th>
                      <th class="text-center align-middle">JAN</th>
                      <th class="text-center align-middle">FEB</th>
                      <th class="text-center align-middle">MAR</th>
                      <th class="text-center align-middle">APR</th>
                      <th class="text-center align-middle">MAY</th>
                      <th class="text-center align-middle">JUN</th>
                      <th class="text-center align-middle">JUL</th>
                      <th class="text-center align-middle">AGS</th>
                      <th class="text-center align-middle">SEP</th>
                      <th class="text-center align-middle">OCT</th>
                      <th class="text-center align-middle">NOV</th>
                      <th class="text-center align-middle">DEC</th>
                      <th class="text-center align-middle"><b>TOTAL</b></th>
                  </tr>
              </thead>
              <tbody>
                  <?php ?>
                   
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_kunjungan['tahun']?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jan'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['feb'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['mar'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['apr'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['may'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jun'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['jul'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['ags'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['sep'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['oct'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['nov'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['des'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan['total_month'] ?></td>
                      </tr>
                
               
              </tbody>
              
          </table>
          <?php endif; ?>
      <?php endif ;?>
      </div>
  
      <div >
      <h3 id="table_order_rad_total_kunj_title">Kunjungan Radiologi Baru & Lama Tahun  <?= $start_year; ?> - <?= $end_year; ?></h3></h3>
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead >
                  <tr>
                      <th rowspan="2" class="text-center align-middle"></th>
                      <th colspan="3" class="text-center align-middle">JAN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">FEB-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">MAR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">APR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">MAY-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">JUN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">JUL-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">AUG-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">SEP-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">OCT-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">NOV-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">DEC-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th rowspan="2" class="text-center align-middle">TOTAL</th>
                  </tr>
                  <tr>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody>
              <?php 
                    $jan_lama = $feb_lama = $mar_lama = $apr_lama = $may_lama = $jun_lama = $jul_lama = $ags_lama = $sep_lama = $oct_lama = $nov_lama = $des_lama = $total_lama =  0;
                    $jan_baru = $feb_baru = $mar_baru = $apr_baru = $may_baru = $jun_baru = $jul_baru = $ags_baru = $sep_baru = $oct_baru = $nov_baru = $des_baru = $total_baru =  0;
                    $jan_total = $feb_total = $mar_total = $apr_total = $may_total = $jun_total = $jul_total = $ags_total = $sep_total = $oct_total = $nov_total = $des_total = $total =  0;
                    foreach($total_kunjungan_lama_barus as $total_kunjungan_lama_baru) : ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_kunjungan_lama_baru['tahun']?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_total'] ?></td>
                        <td style="text-align: right;"><?= 
                        ($total_kunjungan_lama_baru['jan_total'] + $total_kunjungan_lama_baru['feb_total'] + $total_kunjungan_lama_baru['mar_total'] + $total_kunjungan_lama_baru['apr_total'] + $total_kunjungan_lama_baru['may_total']
                        + $total_kunjungan_lama_baru['jun_total'] + $total_kunjungan_lama_baru['jul_total'] + $total_kunjungan_lama_baru['ags_total'] + $total_kunjungan_lama_baru['sep_total'] + $total_kunjungan_lama_baru['oct_total']
                        + $total_kunjungan_lama_baru['nov_total'] + $total_kunjungan_lama_baru['des_total'])
                        ?></td>
                      </tr>
                  <?php 
                  $jan_lama += $total_kunjungan_lama_baru['jan_lama']; $feb_lama += $total_kunjungan_lama_baru['feb_lama']; $mar_lama += $total_kunjungan_lama_baru['mar_lama']; $apr_lama += $total_kunjungan_lama_baru['apr_lama']; $may_lama += $total_kunjungan_lama_baru['may_lama']; $jun_lama += $total_kunjungan_lama_baru['jun_lama']; $jul_lama += $total_kunjungan_lama_baru['jul_lama']; $ags_lama += $total_kunjungan_lama_baru['ags_lama']; $sep_lama += $total_kunjungan_lama_baru['sep_lama']; $oct_lama += $total_kunjungan_lama_baru['oct_lama']; $nov_lama += $total_kunjungan_lama_baru['nov_lama']; $des_lama += $total_kunjungan_lama_baru['des_lama']; ; 
                  $jan_baru += $total_kunjungan_lama_baru['jan_baru']; $feb_baru += $total_kunjungan_lama_baru['feb_baru']; $mar_baru += $total_kunjungan_lama_baru['mar_baru']; $apr_baru += $total_kunjungan_lama_baru['apr_baru']; $may_baru += $total_kunjungan_lama_baru['may_baru']; $jun_baru += $total_kunjungan_lama_baru['jun_baru']; $jul_baru += $total_kunjungan_lama_baru['jul_baru']; $ags_baru += $total_kunjungan_lama_baru['ags_baru']; $sep_baru += $total_kunjungan_lama_baru['sep_baru']; $oct_baru += $total_kunjungan_lama_baru['oct_baru']; $nov_baru += $total_kunjungan_lama_baru['nov_baru']; $des_baru += $total_kunjungan_lama_baru['des_baru']; ; 
                  $jan_total += $total_kunjungan_lama_baru['jan_total']; $feb_total += $total_kunjungan_lama_baru['feb_total']; $mar_total += $total_kunjungan_lama_baru['mar_total']; $apr_total += $total_kunjungan_lama_baru['apr_total']; $may_total += $total_kunjungan_lama_baru['may_total']; $jun_total += $total_kunjungan_lama_baru['jun_total']; $jul_total += $total_kunjungan_lama_baru['jul_total']; $ags_total += $total_kunjungan_lama_baru['ags_total']; $sep_total += $total_kunjungan_lama_baru['sep_total']; $oct_total += $total_kunjungan_lama_baru['oct_total']; $nov_total += $total_kunjungan_lama_baru['nov_total']; $des_total += $total_kunjungan_lama_baru['des_total']; ; 
                  endforeach; ?>
                <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><b>TOTAL</b></td>
                      <td style="text-align: right;"><?= $jan_baru?></td>
                        <td style="text-align: right;"><?= $jan_lama?></td>
                        <td style="text-align: right;"><?= $jan_total ?></td>
                        <td style="text-align: right;"><?= $feb_baru?></td>
                        <td style="text-align: right;"><?= $feb_lama?></td>
                        <td style="text-align: right;"><?= $feb_total ?></td>
                        <td style="text-align: right;"><?= $mar_baru?></td>
                        <td style="text-align: right;"><?= $mar_lama?></td>
                        <td style="text-align: right;"><?= $mar_total ?></td>
                        <td style="text-align: right;"><?= $apr_baru?></td>
                        <td style="text-align: right;"><?= $apr_lama?></td>
                        <td style="text-align: right;"><?= $apr_total ?></td>
                        <td style="text-align: right;"><?= $may_baru?></td>
                        <td style="text-align: right;"><?= $may_lama?></td>
                        <td style="text-align: right;"><?= $may_total ?></td>
                        <td style="text-align: right;"><?= $jun_baru?></td>
                        <td style="text-align: right;"><?= $jun_lama?></td>
                        <td style="text-align: right;"><?= $jun_total ?></td>
                        <td style="text-align: right;"><?= $jul_baru?></td>
                        <td style="text-align: right;"><?= $jul_lama?></td>
                        <td style="text-align: right;"><?= $jul_total ?></td>
                        <td style="text-align: right;"><?= $ags_baru?></td>
                        <td style="text-align: right;"><?= $ags_lama?></td>
                        <td style="text-align: right;"><?= $ags_total ?></td>
                        <td style="text-align: right;"><?= $sep_baru?></td>
                        <td style="text-align: right;"><?= $sep_lama?></td>
                        <td style="text-align: right;"><?= $sep_total ?></td>
                        <td style="text-align: right;"><?= $oct_baru?></td>
                        <td style="text-align: right;"><?= $oct_lama?></td>
                        <td style="text-align: right;"><?= $oct_total ?></td>
                        <td style="text-align: right;"><?= $nov_baru?></td>
                        <td style="text-align: right;"><?= $nov_lama?></td>
                        <td style="text-align: right;"><?= $nov_total ?></td>
                        <td style="text-align: right;"><?= $des_baru?></td>
                        <td style="text-align: right;"><?= $des_lama?></td>
                        <td style="text-align: right;"><?= $des_total ?></td>
                        <td style="text-align: right;"><?= 
                        ($jan_total + $feb_total + $mar_total + $apr_total + $may_total
                        + $jun_total + $jul_total + $ags_total + $sep_total + $oct_total
                        + $nov_total + $des_total)
                        ?></td>
                      </tr>
              </tbody>
              
          </table>
      </div>

      <br>

      <?php if (!empty($total_kunjungan_lama_barus)) : ?>
        <?php if ($total_kunjungan_lama_barus[count($total_kunjungan_lama_barus) - 1]['tahun'] == $end_year) : $total_kunjungan_lama_baru = $total_kunjungan_lama_barus[count($total_kunjungan_lama_barus) - 1];?>
        <div >
      
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead >
                  <tr>
                      <th rowspan="2" class="text-center align-middle"></th>
                      <th colspan="3" class="text-center align-middle">JAN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">FEB-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">MAR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">APR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">MAY-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">JUN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">JUL-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">AUG-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">SEP-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">OCT-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">NOV-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="3" class="text-center align-middle">DEC-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th rowspan="2" class="text-center align-middle">TOTAL</th>
                  </tr>
                  <tr>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                      <th>Baru</th>
                      <th>Lama</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody>
              <?php 
                  ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_kunjungan_lama_baru['tahun']?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jan_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['feb_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['mar_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['apr_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['may_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jun_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['jul_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['ags_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['sep_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['oct_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['nov_total'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_baru'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_lama'] ?></td>
                        <td style="text-align: right;"><?= $total_kunjungan_lama_baru['des_total'] ?></td>
                        <td style="text-align: right;"><?= 
                        ($total_kunjungan_lama_baru['jan_total'] + $total_kunjungan_lama_baru['feb_total'] + $total_kunjungan_lama_baru['mar_total'] + $total_kunjungan_lama_baru['apr_total'] + $total_kunjungan_lama_baru['may_total']
                        + $total_kunjungan_lama_baru['jun_total'] + $total_kunjungan_lama_baru['jul_total'] + $total_kunjungan_lama_baru['ags_total'] + $total_kunjungan_lama_baru['sep_total'] + $total_kunjungan_lama_baru['oct_total']
                        + $total_kunjungan_lama_baru['nov_total'] + $total_kunjungan_lama_baru['des_total'])
                        ?></td>
                      </tr>
                  <?php 
                 ?>
               
              </tbody>
              
          </table>
      </div>
        <?php endif;?>
      <?php endif;?>
  
      <div >
          <h3 id="table_order_rad_total_kunj_title">Order Radiologi Tahun  <?= $start_year; ?> - <?= $end_year; ?></h3></h3>
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead>
                  <tr>
                      <th class="text-center align-middle"></th>
                      <th class="text-center align-middle">JAN</th>
                      <th class="text-center align-middle">FEB</th>
                      <th class="text-center align-middle">MAR</th>
                      <th class="text-center align-middle">APR</th>
                      <th class="text-center align-middle">MAY</th>
                      <th class="text-center align-middle">JUN</th>
                      <th class="text-center align-middle">JUL</th>
                      <th class="text-center align-middle">AGS</th>
                      <th class="text-center align-middle">SEP</th>
                      <th class="text-center align-middle">OCT</th>
                      <th class="text-center align-middle">NOV</th>
                      <th class="text-center align-middle">DEC</th>
                      <th class="text-center align-middle"><b>TOTAL</b></th>
                  </tr>
              </thead>
              <tbody>
                  <?php 
                    $jan = $feb = $mar = $apr = $may = $jun = $jul = $ags = $sep = $oct = $nov = $des = $total =  0;
                    foreach($total_orders as $total_order) : ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_order['tahun']?></td>
                        <td style="text-align: right;"><?= $total_order['jan'] ?></td>
                        <td style="text-align: right;"><?= $total_order['feb'] ?></td>
                        <td style="text-align: right;"><?= $total_order['mar'] ?></td>
                        <td style="text-align: right;"><?= $total_order['apr'] ?></td>
                        <td style="text-align: right;"><?= $total_order['may'] ?></td>
                        <td style="text-align: right;"><?= $total_order['jun'] ?></td>
                        <td style="text-align: right;"><?= $total_order['jul'] ?></td>
                        <td style="text-align: right;"><?= $total_order['ags'] ?></td>
                        <td style="text-align: right;"><?= $total_order['sep'] ?></td>
                        <td style="text-align: right;"><?= $total_order['oct'] ?></td>
                        <td style="text-align: right;"><?= $total_order['nov'] ?></td>
                        <td style="text-align: right;"><?= $total_order['des'] ?></td>
                        <td style="text-align: right;"><?= $total_order['total_month'] ?></td>
                      </tr>
                  <?php $jan += $total_order['jan']; $feb += $total_order['feb']; $mar += $total_order['mar']; $apr += $total_order['apr']; $may += $total_order['may']; $jun += $total_order['jun']; $jul += $total_order['jul']; $ags += $total_order['ags']; $sep += $total_order['sep']; $oct += $total_order['oct']; $nov += $total_order['nov']; $des += $total_order['des']; $total += $total_order['total_month']; 
                endforeach; ?>
                <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><b>TOTAL</b></td>
                        <td style="text-align: right;"><?= $jan ?></td>
                        <td style="text-align: right;"><?= $feb ?></td>
                        <td style="text-align: right;"><?= $mar ?></td>
                        <td style="text-align: right;"><?= $apr ?></td>
                        <td style="text-align: right;"><?= $may ?></td>
                        <td style="text-align: right;"><?= $jun ?></td>
                        <td style="text-align: right;"><?= $jul ?></td>
                        <td style="text-align: right;"><?= $ags ?></td>
                        <td style="text-align: right;"><?= $sep ?></td>
                        <td style="text-align: right;"><?= $oct ?></td>
                        <td style="text-align: right;"><?= $nov ?></td>
                        <td style="text-align: right;"><?= $des ?></td>
                        <td style="text-align: right;"><?= $total ?></td>
                      </tr>
              </tbody>
              
          </table>
      </div>
      <br>
      <div>

      <?php if (!empty($total_orders)) : ?>
        <?php if ($total_orders[count($total_orders) - 1]['tahun'] == $end_year) : $total_order = $total_orders[count($total_orders) - 1];?>
        <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead>
                  <tr>
                      <th class="text-center align-middle"></th>
                      <th class="text-center align-middle">JAN</th>
                      <th class="text-center align-middle">FEB</th>
                      <th class="text-center align-middle">MAR</th>
                      <th class="text-center align-middle">APR</th>
                      <th class="text-center align-middle">MAY</th>
                      <th class="text-center align-middle">JUN</th>
                      <th class="text-center align-middle">JUL</th>
                      <th class="text-center align-middle">AGS</th>
                      <th class="text-center align-middle">SEP</th>
                      <th class="text-center align-middle">OCT</th>
                      <th class="text-center align-middle">NOV</th>
                      <th class="text-center align-middle">DEC</th>
                      <th class="text-center align-middle"><b>TOTAL</b></th>
                  </tr>
              </thead>
              <tbody>
                  <?php ?>
                   
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $total_order['tahun']?></td>
                        <td style="text-align: right;"><?= $total_order['jan'] ?></td>
                        <td style="text-align: right;"><?= $total_order['feb'] ?></td>
                        <td style="text-align: right;"><?= $total_order['mar'] ?></td>
                        <td style="text-align: right;"><?= $total_order['apr'] ?></td>
                        <td style="text-align: right;"><?= $total_order['may'] ?></td>
                        <td style="text-align: right;"><?= $total_order['jun'] ?></td>
                        <td style="text-align: right;"><?= $total_order['jul'] ?></td>
                        <td style="text-align: right;"><?= $total_order['ags'] ?></td>
                        <td style="text-align: right;"><?= $total_order['sep'] ?></td>
                        <td style="text-align: right;"><?= $total_order['oct'] ?></td>
                        <td style="text-align: right;"><?= $total_order['nov'] ?></td>
                        <td style="text-align: right;"><?= $total_order['des'] ?></td>
                        <td style="text-align: right;"><?= $total_order['total_month'] ?></td>
                      </tr>
                
               
              </tbody>
              
          </table>
          <?php endif; ?>
      <?php endif ;?>
      </div>

      <div >
      <h3 id="table_order_rad_total_kunj_title">Kunjungan Radiologi Baru & Lama Tahun  <?= $start_year; ?> - <?= $end_year; ?></h3></h3>
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead >
                  <tr>
                      <th rowspan="2" class="text-center align-middle"></th>
                      <th colspan="5" class="text-center align-middle">JAN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">FEB-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">MAR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">APR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">MAY-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">JUN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">JUL-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">AUG-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">SEP-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">OCT-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">NOV-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">DEC-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th rowspan="2" class="text-center align-middle">TOTAL</th>
                  </tr>
                  <tr>
                    <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody>
              <?php 
                    $jan_usg = $feb_usg = $mar_usg = $apr_usg = $may_usg = $jun_usg = $jul_usg = $ags_usg = $sep_usg = $oct_usg = $nov_usg = $des_usg = $total_usg =  0;
                    $jan_usg_kebidanan = $feb_usg_kebidanan = $mar_usg_kebidanan = $apr_usg_kebidanan = $may_usg_kebidanan = $jun_usg_kebidanan = $jul_usg_kebidanan = $ags_usg_kebidanan = $sep_usg_kebidanan = $oct_usg_kebidanan = $nov_usg_kebidanan = $des_usg_kebidanan = $total_baru =  0;
                    $jan_ct_scan = $feb_ct_scan = $mar_ct_scan = $apr_ct_scan = $may_ct_scan = $jun_ct_scan = $jul_ct_scan = $ags_ct_scan = $sep_ct_scan = $oct_ct_scan = $nov_ct_scan = $des_ct_scan = $total_ct_scan =  0;
                    $jan_rontgen = $feb_rontgen = $mar_rontgen = $apr_rontgen = $may_rontgen = $jun_rontgen = $jul_rontgen = $ags_rontgen = $sep_rontgen = $oct_rontgen = $nov_rontgen = $des_rontgen = $total_rontgen =  0;
                    $jan_total = $feb_total = $mar_total = $apr_total = $may_total = $jun_total = $jul_total = $ags_total = $sep_total = $oct_total = $nov_total = $des_total = $total =  0;
                    foreach($orders as $order) : ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><?= $order['tahun']?></td>
                        <td style="text-align: right;"><?= $order['jan_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_total'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_total'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_total'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_total'] ?></td>
                        <td style="text-align: right;"><?= $order['may_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['may_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['may_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['may_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['may_total'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_total'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_total'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_total'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_total'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_total'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_total'] ?></td>
                        <td style="text-align: right;"><?= $order['des_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['des_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['des_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['des_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['des_total'] ?></td>
                        <td style="text-align: right;"><?= 
                        ($order['jan_total'] + $order['feb_total'] + $order['mar_total'] + $order['apr_total'] + $order['may_total']
                        + $order['jun_total'] + $order['jul_total'] + $order['ags_total'] + $order['sep_total'] + $order['oct_total']
                        + $order['nov_total'] + $order['des_total'])
                        ?></td>
                      </tr>
                  <?php 
                  $jan_usg += $order['jan_usg']; $feb_usg += $order['feb_usg']; $mar_usg += $order['mar_usg']; $apr_usg += $order['apr_usg']; $may_usg += $order['may_usg']; $jun_usg += $order['jun_usg']; $jul_usg += $order['jul_usg']; $ags_usg += $order['ags_usg']; $sep_usg += $order['sep_usg']; $oct_usg += $order['oct_usg']; $nov_usg += $order['nov_usg']; $des_usg += $order['des_usg'];  
                  $jan_usg_kebidanan += $order['jan_usg_kebidanan']; $feb_usg_kebidanan += $order['feb_usg_kebidanan']; $mar_usg_kebidanan += $order['mar_usg_kebidanan']; $apr_usg_kebidanan += $order['apr_usg_kebidanan']; $may_usg_kebidanan += $order['may_usg_kebidanan']; $jun_usg_kebidanan += $order['jun_usg_kebidanan']; $jul_usg_kebidanan += $order['jul_usg_kebidanan']; $ags_usg_kebidanan += $order['ags_usg_kebidanan']; $sep_usg_kebidanan += $order['sep_usg_kebidanan']; $oct_usg_kebidanan += $order['oct_usg_kebidanan']; $nov_usg_kebidanan += $order['nov_usg_kebidanan']; $des_usg_kebidanan += $order['des_usg_kebidanan']; 
                  $jan_ct_scan += $order['jan_ct_scan']; $feb_ct_scan += $order['feb_ct_scan']; $mar_ct_scan += $order['mar_ct_scan']; $apr_ct_scan += $order['apr_ct_scan']; $may_ct_scan += $order['may_ct_scan']; $jun_ct_scan += $order['jun_ct_scan']; $jul_ct_scan += $order['jul_ct_scan']; $ags_ct_scan += $order['ags_ct_scan']; $sep_ct_scan += $order['sep_ct_scan']; $oct_ct_scan += $order['oct_ct_scan']; $nov_ct_scan += $order['nov_ct_scan']; $des_ct_scan += $order['des_ct_scan']; ; 
                  $jan_rontgen += $order['jan_rontgen']; $feb_rontgen += $order['feb_rontgen']; $mar_rontgen += $order['mar_rontgen']; $apr_rontgen += $order['apr_rontgen']; $may_rontgen += $order['may_rontgen']; $jun_rontgen += $order['jun_rontgen']; $jul_rontgen += $order['jul_rontgen']; $ags_rontgen += $order['ags_rontgen']; $sep_rontgen += $order['sep_rontgen']; $oct_rontgen += $order['oct_rontgen']; $nov_rontgen += $order['nov_rontgen']; $des_rontgen += $order['des_rontgen']; ;  
                  $jan_total += $order['jan_total']; $feb_total += $order['feb_total']; $mar_total += $order['mar_total']; $apr_total += $order['apr_total']; $may_total += $order['may_total']; $jun_total += $order['jun_total']; $jul_total += $order['jul_total']; $ags_total += $order['ags_total']; $sep_total += $order['sep_total']; $oct_total += $order['oct_total']; $nov_total += $order['nov_total']; $des_total += $order['des_total']; ; 
                  endforeach; ?>
                <tr>
                      <td style="text-align: center;background-color:#D3D3D3;"><b>TOTAL</b></td>

                        <td style="text-align: right;"><?= $jan_usg?></td>
                        <td style="text-align: right;"><?= $jan_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $jan_ct_scan?></td>
                        <td style="text-align: right;"><?= $jan_rontgen?></td>
                        <td style="text-align: right;"><?= $jan_total ?></td>
  
                        <td style="text-align: right;"><?= $feb_usg?></td>
                        <td style="text-align: right;"><?= $feb_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $feb_ct_scan?></td>
                        <td style="text-align: right;"><?= $feb_rontgen?></td>
                        <td style="text-align: right;"><?= $feb_total ?></td>
  
                        <td style="text-align: right;"><?= $mar_usg?></td>
                        <td style="text-align: right;"><?= $mar_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $mar_ct_scan?></td>
                        <td style="text-align: right;"><?= $mar_rontgen?></td>
                        <td style="text-align: right;"><?= $mar_total ?></td>
  
                        <td style="text-align: right;"><?= $apr_usg?></td>
                        <td style="text-align: right;"><?= $apr_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $apr_ct_scan?></td>
                        <td style="text-align: right;"><?= $apr_rontgen?></td>
                        <td style="text-align: right;"><?= $apr_total ?></td>
  
                        <td style="text-align: right;"><?= $may_usg?></td>
                        <td style="text-align: right;"><?= $may_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $may_ct_scan?></td>
                        <td style="text-align: right;"><?= $may_rontgen?></td>
                        <td style="text-align: right;"><?= $may_total ?></td>
  
                        <td style="text-align: right;"><?= $jun_usg?></td>
                        <td style="text-align: right;"><?= $jun_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $jun_ct_scan?></td>
                        <td style="text-align: right;"><?= $jun_rontgen?></td>
                        <td style="text-align: right;"><?= $jun_total ?></td>
  
                        <td style="text-align: right;"><?= $jul_usg?></td>
                        <td style="text-align: right;"><?= $jul_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $jul_ct_scan?></td>
                        <td style="text-align: right;"><?= $jul_rontgen?></td>
                        <td style="text-align: right;"><?= $jul_total ?></td>
  
                        <td style="text-align: right;"><?= $ags_usg?></td>
                        <td style="text-align: right;"><?= $ags_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $ags_ct_scan?></td>
                        <td style="text-align: right;"><?= $ags_rontgen?></td>
                        <td style="text-align: right;"><?= $ags_total ?></td>
  
                        <td style="text-align: right;"><?= $sep_usg?></td>
                        <td style="text-align: right;"><?= $sep_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $sep_ct_scan?></td>
                        <td style="text-align: right;"><?= $sep_rontgen?></td>
                        <td style="text-align: right;"><?= $sep_total ?></td>
  
                        <td style="text-align: right;"><?= $oct_usg?></td>
                        <td style="text-align: right;"><?= $oct_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $oct_ct_scan?></td>
                        <td style="text-align: right;"><?= $oct_rontgen?></td>
                        <td style="text-align: right;"><?= $oct_total ?></td>
  
                        <td style="text-align: right;"><?= $nov_usg?></td>
                        <td style="text-align: right;"><?= $nov_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $nov_ct_scan?></td>
                        <td style="text-align: right;"><?= $nov_rontgen?></td>
                        <td style="text-align: right;"><?= $nov_total ?></td>
  
                        <td style="text-align: right;"><?= $des_usg?></td>
                        <td style="text-align: right;"><?= $des_usg_kebidanan?></td>
                        <td style="text-align: right;"><?= $des_ct_scan?></td>
                        <td style="text-align: right;"><?= $des_rontgen?></td>
                        <td style="text-align: right;"><?= $des_total ?></td>
                        <td style="text-align: right;"><?= 
                        ($jan_total + $feb_total + $mar_total + $apr_total + $may_total
                        + $jun_total + $jul_total + $ags_total + $sep_total + $oct_total
                        + $nov_total + $des_total)
                        ?></td>
                      </tr>
              </tbody>
              
          </table>
      </div>

      <br>

      <?php if (!empty($orders)) : ?>
        <?php if ($orders[count($orders) - 1]['tahun'] == $end_year) : $order = $orders[count($orders) - 1];?>
        <div >
      
          <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
              <thead >
                  <tr>
                      <th rowspan="2" class="text-center align-middle"></th>
                      <th colspan="5" class="text-center align-middle">JAN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">FEB-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">MAR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">APR-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">MAY-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">JUN-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">JUL-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">AUG-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">SEP-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">OCT-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">NOV-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th colspan="5" class="text-center align-middle">DEC-<span class="short_year"><?= substr($end_year,2,2)?></span></th>
                      <th rowspan="2" class="text-center align-middle">TOTAL</th>
                  </tr>
                  <tr>
                  <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                      <th>USG</th>
                      <th>USG Kebidanan</th>
                      <th>CT Scan</th>
                      <th>Rontgen</th>
                      <th>Total</th>
                  </tr>
              </thead>
              <tbody>
              <?php 
                  ?>
                    <tr>
                      <td style="text-align: center;background-color:#D3D3D3;">TOTAL</td>
                      <td style="text-align: right;"><?= $order['jan_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jan_total'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['feb_total'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['mar_total'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['apr_total'] ?></td>
                        <td style="text-align: right;"><?= $order['may_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['may_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['may_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['may_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['may_total'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jun_total'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['jul_total'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['ags_total'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['sep_total'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['oct_total'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['nov_total'] ?></td>
                        <td style="text-align: right;"><?= $order['des_usg'] ?></td>
                        <td style="text-align: right;"><?= $order['des_usg_kebidanan'] ?></td>
                        <td style="text-align: right;"><?= $order['des_ct_scan'] ?></td>
                        <td style="text-align: right;"><?= $order['des_rontgen'] ?></td>
                        <td style="text-align: right;"><?= $order['des_total'] ?></td>
                        <td style="text-align: right;"><?= 
                        ($order['jan_total'] + $order['feb_total'] + $order['mar_total'] + $order['apr_total'] + $order['may_total']
                        + $order['jun_total'] + $order['jul_total'] + $order['ags_total'] + $order['sep_total'] + $order['oct_total']
                        + $order['nov_total'] + $order['des_total'])
                        ?></td>
                      </tr>
                  <?php 
                 ?>
               
              </tbody>
              
          </table>
      </div>
        <?php endif;?>
      <?php endif;?>
  
</body>

</html>