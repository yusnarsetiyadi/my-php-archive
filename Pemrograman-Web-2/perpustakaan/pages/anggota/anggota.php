<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Tampil Data Anggota</h3>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=tambah_anggota">Tambah Anggota</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=anggota&mode=next">Selanjutnya</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;margin-right:10px" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=anggota&mode=previous">Sebelumnya</a></button>
<br>
<br>
<table border="1">
    <tr>
        <th width="5%" style="padding:5px;background-color: brown;color: white;">No</th>
        <th width="10%" style="padding:5px;background-color: brown;color: white;">ID Anggota</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Nama</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Jenis Kelamin</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Alamat</th>
        <th width="10%" style="padding:5px;background-color: brown;color: white;">Status</th>
        <th width="10%" style="padding:5px;background-color: brown;color: white;">Opsi</th>
    </tr>

    <?php
        include "../database/koneksi.php";

        $offset = 0;
        if (isset($_GET['mode']) && $_GET['mode'] == 'next') {
            $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] + 5 : 5;
            $nextData = mysqli_query($db, "SELECT * FROM tbanggota WHERE is_delete = false ORDER BY idanggota ASC LIMIT 1 OFFSET $offset");
            if (mysqli_num_rows($nextData) == 0) {
                $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] : 0;
            }
        } elseif (isset($_GET['mode']) && $_GET['mode'] == 'previous' && isset($_SESSION['offset']) && $_SESSION['offset'] >= 5) {
            $offset = $_SESSION['offset'] - 5;
        }
        $_SESSION['offset'] = $offset;
    
        $data  = mysqli_query($db,"SELECT * FROM tbanggota WHERE is_delete = false ORDER BY idanggota ASC LIMIT 5 OFFSET $offset");
        $nomor=1;
        if($offset==0){
            $nomor = 1;
        }else{
            $nomor+=$offset;
        }

        while ($tampildata = mysqli_fetch_array($data)) {
            $idanggota = $tampildata['idanggota'];
            $dataPeminjaman = mysqli_query($db, "SELECT * FROM tbpeminjaman WHERE idanggota='$idanggota' AND tglpengembalian IS NULL LIMIT 1");
            $tampildataPeminjaman = mysqli_fetch_array($dataPeminjaman);
            if(isset($tampildataPeminjaman)){
                $idanggotaPeminjam=$tampildataPeminjaman['idanggota'];
                mysqli_query($db,"UPDATE tbanggota SET status='Active' WHERE idanggota='$idanggotaPeminjam'");
            }else{
                mysqli_query($db,"UPDATE tbanggota SET status='Inactive' WHERE idanggota='$idanggota'");
            }
            $nowNumber=$nomor;
    ?>

        <tr>
            <td width="5%" style="padding:5px;text-align:center;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $nomor++?></td>
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idanggota'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['nama'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['jeniskelamin'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['alamat']?></td>
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['status']?></td>
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>" align="center">
                <button style="border-radius: 5px;border: 2px solid #007bff;cursor: pointer;background-color:#ffb100;color:white;" onmouseover="this.style.backgroundColor='#ff8800';" onmouseout="this.style.backgroundColor='#ffb100';">
                    <a style="text-decoration: none;color: white" href="index.php?page=edit_anggota&idanggota=<?php echo $tampildata['idanggota'];?>">Edit</a>
                </button>
                |
                <button style="border-radius: 5px;border: 2px solid #007bff;cursor: pointer;background-color:red;color:white;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">
                    <a style="text-decoration: none;color: white" href="anggota/hapus_anggota.php?idanggota=<?php echo $tampildata['idanggota'];?>" onclick="return confirmDelete()">Hapus</a>
                </button>
            </td>
        </tr>

    <?php
        }
    ?>
</table>
<script>
    function confirmDelete() {
        if(confirm("Apakah yakin ingin menghapus data anggota?")){
            alert("Berhasil menghapus data anggota!");
            return true;
        }else{
            return false;
        }
    }
</script>