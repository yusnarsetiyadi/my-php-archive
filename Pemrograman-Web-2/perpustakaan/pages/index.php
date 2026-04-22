<?php
session_start();

if (isset($_GET['page']) && $_GET['page'] == 'keluar') {
    session_destroy();
    header("location: ../index.php");
    exit();
}

if (isset($_GET['page']) && $_GET['page'] == 'cetak_nota_peminjaman' && isset($_GET['idtransaksi'])) {
    include "../database/koneksi.php";
    
    $idtransaksi = $_GET['idtransaksi'];
    $user = $_SESSION['username'];
    $query = "SELECT * FROM tbpeminjaman WHERE idtransaksi = '$idtransaksi' LIMIT 1";
    $result = mysqli_query($db, $query);
    $data = mysqli_fetch_array($result);

    $idanggota = $data['idanggota'];
    $queryAnggota = "SELECT * FROM tbanggota WHERE idanggota = '$idanggota' LIMIT 1";
    $resultAnggota = mysqli_query($db, $queryAnggota);
    $dataAnggota = mysqli_fetch_array($resultAnggota);

    $idbuku = $data['idbuku'];
    $queryBuku = "SELECT * FROM tbbuku WHERE idbuku = '$idbuku' LIMIT 1";
    $resultBuku = mysqli_query($db, $queryBuku);
    $dataBuku = mysqli_fetch_array($resultBuku);
    
    $data_txt = '';
    $data_txt .= "Nota Transaksi Peminjaman (".$data['idtransaksi']."):" . "\n\n";
    $data_txt .= "ID Transaksi = " . $data['idtransaksi'] . (($data['tglpengembalian']==null) ? " (Peminjaman)" : " (Pengembalian)") . "\n\n";
    $data_txt .= "Data Anggota yang bersangkutan: " . "\n";
    $data_txt .= "ID Anggota = " . $data['idanggota'] . "\n";
    $data_txt .= "Nama = " . $dataAnggota['nama'] . "\n";
    $data_txt .= "Jenis Kelamin = " . $dataAnggota['jeniskelamin'] . "\n";
    $data_txt .= "Alamat = " . $dataAnggota['alamat'] . "\n";
    $data_txt .= "Status = " . $dataAnggota['status'] . "\n\n";
    $data_txt .= "Data Buku yang dipinjam: " . "\n";
    $data_txt .= "ID Buku = " . $data['idbuku'] . "\n";
    $data_txt .= "Judul Buku = " . $dataBuku['judulbuku'] . "\n";
    $data_txt .= "Kategori = " . $dataBuku['kategori'] . "\n";
    $data_txt .= "Pengarang = " . $dataBuku['pengarang'] . "\n";
    $data_txt .= "Penerbit = " . $dataBuku['penerbit'] . "\n\n";
    $data_txt .= "Riwayat Transaksi Peminjaman: " . "\n";
    $data_txt .= "Tanggal Peminjaman = " . $data['tglpeminjaman'] . "\n";
    $data_txt .= "Tanggal Pengembalian = " . (($data['tglpengembalian']==null) ? "-" : $data['tglpengembalian']) . "\n\n";

    $filename = "nota_peminjaman_" . $data['idtransaksi'] . ".txt";
    
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    header('Content-Length: ' . strlen($data_txt));
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo $data_txt;
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Unpam</title>
    <style>
        *{
            box-sizing: border-box;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
        .wraper {
            margin: 20px 20px 20px 20px;
        }
        .header {
            background-color: #c0c0c0;
            text-align: center;
            height: 110px;
            display: flex;
            align-items: center;
        }
        .header img{
            margin-left: 10px;
        }
        .title{
            display: flex;
            flex-direction: column;
        }
        .title h2,
        .title p{
            margin-left: 400px;
            color: black;
            margin-bottom: 10px;
        }
        .title h2{
            margin-bottom: 0px;
        }
        .hello {
            background-color: brown;
            height: 38px;
            display: flex;
            align-items: center;
            padding-left: 10px;
            color: white;
            font-weight: bold;
        }
        .sidemenu {
            float: left;
            width: 20%;
            height: 465px;
            background: #c0c0c0;
            padding-top: 5px;
            color: white;
            border-right: 1px solid gray;
            overflow: scroll;
        }
        .sidemenu ul {
            list-style-type: none;
            padding: 0;
        }
        .sidemenu a {
            color: black;
            font-weight: bold;  
        }
        .list_menu {
            display: flex;
            flex-direction: column;
            margin: 0px;
            width: 100%;
        }
        .list_menu li {
            padding: 10px;
            height: auto;
            list-style-type: none;
            width: auto;
        }
        .list_menu .title{
            background-color: brown;
        }
        .list_menu li a {
            text-decoration: none;
        }
        .list_menu li a:hover {
            font-weight: bold;
            color: blue;
            text-shadow: 0px 0px 1px #000;
        }
        .content {
            float: left;
            padding: 20px;
            width: 80%;
            background-color: #f1f1f1;
            height: 396px;
        }
        .footer {
            background-color: #c0c0c0;
            padding: 10px;
            display: flex;
            align-items: center;
            height: 69px;
        }
        .footer p{
            margin-left: 315px;
            color: black;
            font-size: medium;
            font-size: 16;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <img src="../assets/logo-buku.png" height="100px" width="100px">
            <div class="title">
                <h2>Perpustakaan Unpam</h2>
                <p>Jl. Raya Puspitek, Buaran, Kec. Pamulang, Kota Tangerang Selatan, Banten 15310</p>
            </div>
        </div>
        <div class="hello">
            Hai <?php echo $_SESSION['username'] ?>
        </div>
        <div>
            <div class="sidemenu">
                <ul class="list_menu">
                    <li><a href="index.php?page=beranda">Beranda</a></li>
                    <li class="title">Master Data dan Transaksi</li>
                    <li><a href="index.php?page=anggota">Data Anggota</a></li>
                    <li><a href="index.php?page=buku">Data Buku</a></li>
                    <li><a href="index.php?page=peminjaman">Transaksi Peminjaman</a></li>
                    <li class="title">Laporan</li>
                    <li><a href="index.php?page=laporan_anggota">Lap. Data Anggota</a></li>
                    <li><a href="index.php?page=laporan_buku">Lap. Data Buku</a></li>
                    <li><a href="index.php?page=laporan_peminjaman">Lap. Transaksi Peminjaman</a></li>
                    <li class="title">Opsi</li>
                    <li><a href="index.php?page=profil_perpustakaan">Profil Perpustakaan</a></li>
                    <li><a href="index.php?page=keluar">Keluar</a></li>
                </ul>
            </div>
            <div class="content">
                <?php
                    if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                        switch ($page) {
                            case 'beranda':
                                include "beranda/beranda.php";
                                break;
                            case 'profil_perpustakaan':
                                include "beranda/profil_perpustakaan.php";
                                break;
                            case 'buku':
                                include "buku/buku.php";
                                break;
                            case 'tambah_buku':
                                include "buku/tambah_buku.php";
                                break;
                            case 'edit_buku':
                                include "buku/edit_buku.php";
                                break;
                            case 'anggota':
                                include "anggota/anggota.php";
                                break;
                            case 'tambah_anggota':
                                include "anggota/tambah_anggota.php";
                                break;
                            case 'edit_anggota':
                                include "anggota/edit_anggota.php";
                                break;
                            case 'peminjaman':
                                include "peminjaman/peminjaman.php";
                                break;
                            case 'tambah_peminjaman':
                                include "peminjaman/tambah_peminjaman.php";
                                break;
                            case 'cetak_nota_peminjaman':
                                include "peminjaman/cetak_nota_peminjaman.php";
                                break;
                            case 'laporan_anggota':
                                include "laporan/laporan_anggota.php";
                                break;
                            case 'laporan_buku':
                                include "laporan/laporan_buku.php";
                                break;
                            case 'laporan_peminjaman':
                                include "laporan/laporan_peminjaman.php";
                                break;
                            default:
                                echo "Maaf, halaman belum tersedia";
                                break;
                        }
                        if($_GET['page']=="keluar"){
                            header("location: ../index.php");
                        }
                    }
                ?>
            </div>
            <div class="footer">
                <p>Copyright @2022 | Universitas Pamulang by Yusnar Setiyadi</p>
            </div>
        </div>
    </div>
</body>
</html>