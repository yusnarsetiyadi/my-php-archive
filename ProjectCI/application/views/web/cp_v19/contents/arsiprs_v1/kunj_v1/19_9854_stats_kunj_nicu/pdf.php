<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'PDF'; ?></title>
</head>

<body>
    <h3>Kunjungan NICU Tahun <?= $start_year; ?> - <?= $end_year; ?></h3>
    <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
        <thead>
            <tr>
                <th>Tahun</th>
                <th>JAN</th>
                <th>FEB</th>
                <th>MAR</th>
                <th>APR</th>
                <th>MAY</th>
                <th>JUN</th>
                <th>JUL</th>
                <th>AUG</th>
                <th>SEP</th>
                <th>OCT</th>
                <th>NOV</th>
                <th>DEC</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php $total_bulanan = []; ?>
            <?php foreach ($yearly_data as $year => $months) : ?>
                <tr>
                    <td style="text-align: center;"><?= $year; ?></td>
                    <?php $total_tahunan = 0; ?>
                    <?php foreach ($months as $month => $total) : ?>
                        <?php
                        $total_tahunan += $total;
                        if (isset($total_bulanan[$month])) {
                            $total_bulanan[$month] += $total;
                        } else {
                            $total_bulanan[$month] = $total;
                        }
                        ?>
                        <td style="text-align: center;"><?= $total; ?></td>
                    <?php endforeach; ?>
                    <td style="text-align: center;"><?= $total_tahunan; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: center;">TOTAL</td>
                <?php $total_keseluruhan = 0; ?>
                <?php foreach ($total_bulanan as $month => $t) : ?>
                    <?php $total_keseluruhan += $t; ?>
                    <td style="text-align: center;"><?= $t; ?></td>
                <?php endforeach; ?>
                <td style="text-align: center;"><?= $total_keseluruhan; ?></td>
            </tr>
        </tfoot>
    </table>
    <h3>Kunjungan NICU Tahun <?= $end_year; ?></h3>
    <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
        <thead>
            <tr>
                <th><?= $end_year; ?></th>
                <th>JAN</th>
                <th>FEB</th>
                <th>MAR</th>
                <th>APR</th>
                <th>MAY</th>
                <th>JUN</th>
                <th>JUL</th>
                <th>AUG</th>
                <th>SEP</th>
                <th>OCT</th>
                <th>NOV</th>
                <th>DEC</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">TOTAL</td>
                <?php $total_selected_year = 0; ?>
                <?php foreach ($selected_year as $month => $total) : ?>
                    <?php $total_selected_year += $total; ?>
                    <td style="text-align: center;"><?= $total; ?></td>
                <?php endforeach; ?>
                <td style="text-align: center;"><?= $total_selected_year; ?></td>
            </tr>    
        </tbody>
    </table>
    <h3>Kunjungan NICU Lama & Baru Tahun <?= $start_year; ?> - <?= $end_year; ?></h3>
    <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
        <thead>
            <tr>
                <th rowspan="2">Tahun</th>
                <?php foreach (['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $month): ?>
                    <th colspan="3"><?= $month ?></th>
                <?php endforeach; ?>
                <th rowspan="2">TOTAL</th>
            </tr>
            <tr>
                <?php foreach (['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $month): ?>
                    <th>Lama</th>
                    <th>Baru</th>
                    <th>Total</th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php $total_bulanan = []; ?>
            <?php foreach ($detail_yearly_data as $year => $months) : ?>
                <tr>
                    <td style="text-align: center;"><?= $year; ?></td>
                    <?php $total_tahunan = 0; ?>
                    <?php foreach ($months as $month_name => $month) : ?>
                        <?php
                        $total_tahunan += $month['total'];
                        if (isset($total_bulanan[$month_name])) {
                            $total_bulanan[$month_name]['baru'] += $month['baru'];
                            $total_bulanan[$month_name]['lama'] += $month['lama'];
                            $total_bulanan[$month_name]['total'] += $month['total'];
                        } else {
                            $total_bulanan[$month_name]['baru'] = $month['baru'];
                            $total_bulanan[$month_name]['lama'] = $month['lama'];
                            $total_bulanan[$month_name]['total'] = $month['total'];
                        }
                        ?>
                        <td style="text-align: center;"><?= $month['baru']; ?></td>
                        <td style="text-align: center;"><?= $month['lama']; ?></td>
                        <td style="text-align: center;"><?= $month['total']; ?></td>
                    <?php endforeach; ?>
                    <td style="text-align: center;"><?= $total_tahunan; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td style="text-align: center;">TOTAL</td>
                <?php $total_keseluruhan = 0; ?>
                <?php foreach ($total_bulanan as $month) : ?>
                    <?php $total_keseluruhan += $month['total']; ?>
                    <td style="text-align: center;"><?= $month['baru']; ?></td>
                    <td style="text-align: center;"><?= $month['lama']; ?></td>
                    <td style="text-align: center;"><?= $month['total']; ?></td>
                <?php endforeach; ?>
                <td style="text-align: center;"><?= $total_keseluruhan; ?></td>
            </tr>
        </tfoot>
    </table>
    <h3>Kunjungan NICU Lama & Baru Tahun <?= $end_year; ?></h3>
    <table border="1" cellspacing="0" cellpadding="5" style="width:100%;">
        <thead>
            <tr>
                <th rowspan="2"></th>
                <?php foreach (['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $month): ?>
                    <th colspan="3"><?= $month ?>-<?= substr($end_year, -2);; ?></th>
                <?php endforeach; ?>
                <th rowspan="2">TOTAL</th>
            </tr>
            <tr>
                <?php foreach (['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $month): ?>
                    <th>Lama</th>
                    <th>Baru</th>
                    <th>Total</th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">TOTAL</td>
                <?php $total_selected_year = 0; ?>
                <?php foreach ($detail_selected_year as $month) : ?>
                    <?php $total_selected_year += $month['total']; ?>
                    <td style="text-align: center;"><?= $month['baru']; ?></td>
                    <td style="text-align: center;"><?= $month['lama']; ?></td>
                    <td style="text-align: center;"><?= $month['total']; ?></td>
                <?php endforeach; ?>
                <td style="text-align: center;"><?= $total_selected_year; ?></td>
            </tr>
        </tbody>
    </table>
</body>

</html>