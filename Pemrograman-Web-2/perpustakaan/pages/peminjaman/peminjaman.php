<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Transaksi Peminjaman</h3>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=tambah_peminjaman">Transaksi Baru</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=peminjaman&mode=next">Selanjutnya</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;margin-right:10px" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=peminjaman&mode=previous">Sebelumnya</a></button>
<br>
<br>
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
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Opsi</th>
    </tr>

    <?php
        include "../database/koneksi.php";

        $offset = 0;
        if (isset($_GET['mode']) && $_GET['mode'] == 'next') {
            $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] + 3 : 3;
            $nextData = mysqli_query($db, "SELECT tbpeminjaman.idtransaksi,tbpeminjaman.idanggota,tbanggota.nama,tbpeminjaman.idbuku,tbbuku.judulbuku,tbpeminjaman.tglpeminjaman,tbpeminjaman.tglpengembalian FROM tbpeminjaman JOIN tbanggota ON tbpeminjaman.idanggota = tbanggota.idanggota JOIN tbbuku ON tbpeminjaman.idbuku = tbbuku.idbuku ORDER BY idtransaksi ASC LIMIT 1 OFFSET $offset");
            if (mysqli_num_rows($nextData) == 0) {
                $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] : 0;
            }
        } elseif (isset($_GET['mode']) && $_GET['mode'] == 'previous' && isset($_SESSION['offset']) && $_SESSION['offset'] >= 3) {
            $offset = $_SESSION['offset'] - 3;
        }
        $_SESSION['offset'] = $offset;
    
        $data  = mysqli_query($db,"SELECT tbpeminjaman.idtransaksi,tbpeminjaman.idanggota,tbanggota.nama,tbpeminjaman.idbuku,tbbuku.judulbuku,tbpeminjaman.tglpeminjaman,tbpeminjaman.tglpengembalian FROM tbpeminjaman JOIN tbanggota ON tbpeminjaman.idanggota = tbanggota.idanggota JOIN tbbuku ON tbpeminjaman.idbuku = tbbuku.idbuku ORDER BY idtransaksi ASC LIMIT 3 OFFSET $offset");
        $nomor=1;
        if($offset==0){
            $nomor = 1;
        }else{
            $nomor+=$offset;
        }

        while ($tampildata = mysqli_fetch_array($data)) {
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
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>" align="center">
                <div style="display: flex;flex-direction:column;">
                    <button style="border-radius: 5px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-bottom:5px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
                        <a style="text-decoration: none;color: white" href="index.php?page=cetak_nota_peminjaman&idtransaksi=<?php echo $tampildata['idtransaksi'];?>">Cetak Nota</a>
                    </button>
                    <button style="border-radius: 5px;border: 2px solid #007bff;cursor: <?php echo ($tampildata['tglpengembalian']==null) ? 'pointer' : 'not-allowed' ?> ;background-color:blue;color:white;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';" <?php echo ($tampildata['tglpengembalian']==null) ? '' : 'disabled' ?>>
                        <a <?php echo ($tampildata['tglpengembalian']==null) ? '' : 'id="link"' ?> style="text-decoration: none;color: white; <?php echo ($tampildata['tglpengembalian']==null) ? '' : 'cursor: not-allowed;' ?>" <?php echo ($tampildata['tglpengembalian']==null) ? '' : 'disabled' ?>  href="peminjaman/pengembalian.php?idtransaksi=<?php echo $tampildata['idtransaksi'];?>&idanggota=<?php echo $tampildata['idanggota'];?>" <?php echo ($tampildata['tglpengembalian']==null) ? 'onclick="return confirmPengembalian()"' : '' ?>>Pengembalian</a>
                    </button>
                </div>
            </td>
        </tr>
    <?php
        }
    ?>
</table>
<script>
    function confirmPengembalian() {
        if(confirm("Apakah yakin ingin melakukan pengembalian?")){
            alert("Berhasil melakukan pengembalian!");
            return true;
        }else{
            return false;
        }
    }
    document.getElementById("link").addEventListener("click", function(event) {
        event.preventDefault();
        alert("Pengembalian sudah pernah dilakukan."); 
    });
</script>