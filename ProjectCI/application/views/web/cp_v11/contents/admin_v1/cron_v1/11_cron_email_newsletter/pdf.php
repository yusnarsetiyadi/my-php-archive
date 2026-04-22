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
                    <th>Email</th>
                    <th>Email Newsletter</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($data as $k0 => $v0) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $v0['email'] ?></td>
                        <td><?= $v0['email_subject'] ?></td>
                        <td><?= $v0['email_sent_date'] ?></td>
                    <tr>
                    <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>