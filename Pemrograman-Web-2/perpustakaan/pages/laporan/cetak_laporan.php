<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document Laporan</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
            }
            .header-laporan {
                padding: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .logo img {
                max-width: 100px;
            }
            .judul h1 {
                text-align: center;
                margin: 0;
            }
            .judul p {
                text-align: center;
                margin: 5px 0;
                color: #666;
            }
            .hidden-print {
                display: none;
            }
            @media print {
                .hidden-print {
                    display: none !important;
                }
            }
        </style>
        <script>
            function cetakLaporan(){
                var filename = localStorage.getItem('title');
                document.title = filename;

                var printButton = document.getElementById('button');
                printButton.classList.add('hidden-print');

                window.print();

                printButton.classList.remove('hidden-print');
            }
            document.addEventListener("DOMContentLoaded", function() {
                const judul = localStorage.getItem("title");
                const judulLaporan = localStorage.getItem("header_title");
                const bulanLaporan = localStorage.getItem("header_month");
                const tahunLaporan = localStorage.getItem("header_year");
                const filterLaporan = localStorage.getItem("filter");
                var namaBulan = [
                    "Januari", "Februari", "Maret", "April", "Mei", "Juni",
                    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
                ];
                var bulan = namaBulan[bulanLaporan-1];
                document.title = judul;
                document.getElementById("header-title").textContent = judulLaporan;
                document.getElementById("periode").textContent = 'Periode: '+bulan+' '+tahunLaporan;
                document.getElementById("filter").textContent = 'Filter: '+filterLaporan;
            });
        </script>
    </head>
    <body>
        <header class="header-laporan">
            <div class="logo">
                <img src="../../assets/logo-buku.png" alt="Logo Perusahaan">
            </div>
            <div class="judul">
                <h1 id="header-title"></h1>
                <p id="periode"></p>
                <p id="filter"></p>
            </div>
            <div class="logo">
                <img src="../../assets/logo-buku.png" alt="Logo Perusahaan">
            </div>
        </header>
        <br>
        <?php
            include "../../database/koneksi.php";

            if (isset($_POST['laporan_anggota'])) {
        ?>
        <div style="display: flex;justify-content:center;align-items:center">
        <table border="1">
            <tr>
                <th width="5%" style="padding:5px;background-color: brown;color: white;">No</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">ID Anggota</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Nama</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Jenis Kelamin</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Alamat</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Status</th>
            </tr>
        <?php
                $query = "SELECT * FROM tbanggota WHERE is_delete = false";

                if (isset($_POST['jeniskelamin']) && !empty($_POST['jeniskelamin'])) {
                    $jeniskelamin = $_POST['jeniskelamin'];
                    $query .= " AND jeniskelamin = '$jeniskelamin'";
                }
                if (isset($_POST['alamat']) && !empty($_POST['alamat'])) {
                    $alamat = $_POST['alamat'];
                    $query .= " AND alamat = '$alamat'";
                }
                if (isset($_POST['status']) && !empty($_POST['status'])) {
                    $status = $_POST['status'];
                    $query .= " AND status = '$status'";
                }

                $query .= " ORDER BY idanggota ASC";

                $data = mysqli_query($db,$query);
                $nomor=1;
                while ($tampildata = mysqli_fetch_array($data)){
                    $nowNumber=$nomor;
        ?>
            <tr>
                <td width="5%" style="padding:5px;text-align:center;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $nomor++?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idanggota'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['nama'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['jeniskelamin'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['alamat']?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['status']?></td>
            </tr>
        <?php
                }
        ?>
        </table>
        </div>
        <?php
            }
            
            if (isset($_POST['laporan_buku'])) {
        ?>
        <div style="display: flex;justify-content:center;align-items:center">
        <table border="1">
            <tr>
                <th width="5%" style="padding:5px;background-color: brown;color: white;">No</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">ID Buku</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Judul Buku</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Kategori</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Pengarang</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Penerbit</th>
            </tr>
        <?php
                $query = "SELECT * FROM tbbuku WHERE is_delete = false";

                if (isset($_POST['kategori']) && !empty($_POST['kategori'])) {
                    $kategori = $_POST['kategori'];
                    $query .= " AND kategori = '$kategori'";
                }
                if (isset($_POST['pengarang']) && !empty($_POST['pengarang'])) {
                    $pengarang = $_POST['pengarang'];
                    $query .= " AND pengarang = '$pengarang'";
                }
                if (isset($_POST['penerbit']) && !empty($_POST['penerbit'])) {
                    $penerbit = $_POST['penerbit'];
                    $query .= " AND penerbit = '$penerbit'";
                }

                $query .= " ORDER BY idbuku ASC";

                $data = mysqli_query($db,$query);
                $nomor=1;
                while ($tampildata = mysqli_fetch_array($data)){
                    $nowNumber=$nomor;
        ?>
            <tr>
                <td width="5%" style="padding:5px;text-align:center;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $nomor++?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idbuku'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['judulbuku'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['kategori'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['pengarang']?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['penerbit']?></td>
            </tr>
        <?php
                }
        ?>
        </table>
        </div>
        <?php
            }
    
            if (isset($_POST['laporan_peminjaman'])) {
        ?>
        <div style="display: flex;justify-content:center;align-items:center">
        <table border="1">
            <tr>
                <th width="3%" style="padding:5px;background-color: brown;color: white;">No</th>
                <th width="12%" style="padding:5px;background-color: brown;color: white;">ID Transaksi</th>
                <th width="10%" style="padding:5px;background-color: brown;color: white;">ID Anggota</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Nama</th>
                <th width="10%" style="padding:5px;background-color: brown;color: white;">ID Buku</th>
                <th width="15%" style="padding:5px;background-color: brown;color: white;">Judul Buku</th>
                <th width="13%" style="padding:5px;background-color: brown;color: white;">Tanggal Peminjaman</th>
                <th width="13%" style="padding:5px;background-color: brown;color: white;">Tanggal Pengembalian</th>
            </tr>
        <?php
                $anggota                = isset($_POST['anggota']) ? $_POST['anggota'] : '';
                $buku                   = isset($_POST['buku']) ? $_POST['buku'] : '';
                $tglpeminjamanstart     = isset($_POST['tglpeminjamanstart']) ? $_POST['tglpeminjamanstart'] : '';
                $tglpeminjamanend       = isset($_POST['tglpeminjamanend']) ? $_POST['tglpeminjamanend'] : '';
                $tglpengembalianstart   = isset($_POST['tglpengembalianstart']) ? $_POST['tglpengembalianstart'] : '';
                $tglpengembalianend     = isset($_POST['tglpengembalianend']) ? $_POST['tglpengembalianend'] : '';

                $query = "SELECT tbpeminjaman.idtransaksi,tbpeminjaman.idanggota,tbanggota.nama,tbpeminjaman.idbuku,tbbuku.judulbuku,tbpeminjaman.tglpeminjaman,tbpeminjaman.tglpengembalian FROM tbpeminjaman JOIN tbanggota ON tbpeminjaman.idanggota = tbanggota.idanggota JOIN tbbuku ON tbpeminjaman.idbuku = tbbuku.idbuku WHERE 1=1";

                if (!empty($anggota)) {
                    $query .= " AND tbanggota.nama = '$anggota'";
                }
                if (!empty($buku)) {
                    $query .= " AND tbbuku.judulbuku = '$buku'";
                }
                if (!empty($tglpeminjamanstart) && !empty($tglpeminjamanend)) {
                    $query .= " AND tbpeminjaman.tglpeminjaman BETWEEN '$tglpeminjamanstart' AND '$tglpeminjamanend'";
                }
                if (!empty($tglpengembalianstart) && !empty($tglpengembalianend)) {
                    $query .= " AND tbpeminjaman.tglpengembalian BETWEEN '$tglpengembalianstart' AND '$tglpengembalianend'";
                }

                $query .= " ORDER BY idtransaksi ASC";

                $data = mysqli_query($db,$query);
                $nomor=1;
                while ($tampildata = mysqli_fetch_array($data)){
                    $nowNumber=$nomor;
        ?>
            <tr>
                <td width="3%" style="padding:5px;text-align:center;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $nomor++?></td>
                <td width="12%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idtransaksi'] ?></td>
                <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idanggota'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['nama'] ?></td>
                <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idbuku'] ?></td>
                <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['judulbuku'] ?></td>
                <td width="13%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['tglpeminjaman']?></td>
                <td width="13%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['tglpengembalian']?></td>
            </tr>
        <?php
                }
        ?>
        </table>
        </div>
        <?php
            }
        ?>
        <br>
        <div style="display:flex;justify-content:center;align-items:center;">
            <button id="button" type="button" onclick="cetakLaporan()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: blue;color:white;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">Cetak Laporan</button>
        </div>
    </body>
</html>
