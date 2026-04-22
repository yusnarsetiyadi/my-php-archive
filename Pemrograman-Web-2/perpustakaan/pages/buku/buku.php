<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Tampil Data Buku</h3>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=tambah_buku">Tambah Buku</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=buku&mode=next">Selanjutnya</a></button>
<button style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;float:right;margin-right:10px" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';"><a style="text-decoration: none;color: white" href="index.php?page=buku&mode=previous">Sebelumnya</a></button>
<br>
<br>
<table border="1">
    <tr>
        <th width="5%" style="padding:5px;background-color: brown;color: white;">No</th>
        <th width="10%" style="padding:5px;background-color: brown;color: white;">ID Buku</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Judul Buku</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Kategori</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Pengarang</th>
        <th width="15%" style="padding:5px;background-color: brown;color: white;">Penerbit</th>
        <th width="10%" style="padding:5px;background-color: brown;color: white;">Opsi</th>
    </tr>

    <?php
        include "../database/koneksi.php";

        $offset = 0;
        if (isset($_GET['mode']) && $_GET['mode'] == 'next') {
            $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] + 5 : 5;
            $nextData = mysqli_query($db, "SELECT * FROM tbbuku WHERE is_delete = false ORDER BY idbuku ASC LIMIT 1 OFFSET $offset");
            if (mysqli_num_rows($nextData) == 0) {
                $offset = isset($_SESSION['offset']) ? $_SESSION['offset'] : 0;
            }
        } elseif (isset($_GET['mode']) && $_GET['mode'] == 'previous' && isset($_SESSION['offset']) && $_SESSION['offset'] >= 5) {
            $offset = $_SESSION['offset'] - 5;
        }
        $_SESSION['offset'] = $offset;
    
        $data  = mysqli_query($db,"SELECT * FROM tbbuku WHERE is_delete = false ORDER BY idbuku ASC LIMIT 5 OFFSET $offset");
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
            <td width="5%" style="padding:5px;text-align:center;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $nomor++?></td>
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['idbuku'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['judulbuku'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['kategori'] ?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['pengarang']?></td>
            <td width="15%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>"> <?php echo $tampildata['penerbit']?></td>
            <td width="10%" style="padding:5px;<?php echo ($nowNumber%2==0) ? 'background-color: #d3d3d3;' : '' ?>" align="center">
                <button style="border-radius: 5px;border: 2px solid #007bff;cursor: pointer;background-color:#ffb100;color:white;" onmouseover="this.style.backgroundColor='#ff8800';" onmouseout="this.style.backgroundColor='#ffb100';">
                    <a style="text-decoration: none;color: white" href="index.php?page=edit_buku&idbuku=<?php echo $tampildata['idbuku'];?>">Edit</a>
                </button>
                |
                <button style="border-radius: 5px;border: 2px solid #007bff;cursor: pointer;background-color:red;color:white;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">
                    <a style="text-decoration: none;color: white" href="buku/hapus_buku.php?idbuku=<?php echo $tampildata['idbuku'];?>" onclick="return confirmDelete()">Hapus</a>
                </button>
            </td>
        </tr>

    <?php
        }
    ?>
</table>
<script>
    function confirmDelete() {
        if(confirm("Apakah yakin ingin menghapus data buku?")){
            alert("Berhasil menghapus data buku!");
            return true;
        }else{
            return false;
        }
    }
</script>