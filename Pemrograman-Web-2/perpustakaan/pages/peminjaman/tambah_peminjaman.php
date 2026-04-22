<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Input Transaksi Peminjaman</h3>
<?php
    if(isset($_GET['submit_notification'])){
        $submit_notification = $_GET['submit_notification'];
    }else{
        $submit_notification="";
    }
?>
<form action="peminjaman/tambah.php" method="POST" onsubmit="return cek()">
    <table>
        <tr>
            <td style="width: 150px;">ID Transaksi</td>
            <td><input type="text" name="idtransaksi" id="idtransaksi" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
            <td><p style="height: 35px;display: flex;align-items: center;padding-left:10px;margin-top:0px;margin-bottom:10px;color:red;"><i><?php echo $submit_notification ?></i></p></td>
        </tr>
        <tr>
            <td style="width: 150px;">Anggota</td>
            <td>
                <select name="anggota" id="anggota" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Data Anggota ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT * FROM tbanggota WHERE is_delete = false ORDER BY idanggota ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['idanggota'] ?>"><?php echo $tampildata['nama'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 150px;">Buku</td>
            <td>
                <select name="buku" id="buku" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Data Buku ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT * FROM tbbuku WHERE is_delete = false ORDER BY idbuku ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['idbuku'] ?>"><?php echo $tampildata['judulbuku'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 150px;">Tanggal Pinjam</td>
            <td><input type="date" name="tglpeminjaman" disabled value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("Y-m-d"); ?>" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancel()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Batal</button>
                <input type="submit" name="simpan" value="Simpan" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
            <td></td>
        </tr>
    </table>
</form>
<script>
    function cek() {
        var idtransaksi = document.getElementById('idtransaksi');
        var anggota = document.getElementById('anggota');
        var buku = document.getElementById('buku');

        if (idtransaksi.value === ""){
            alert('ID Transaksi tidak boleh kosong.');
            return false;
        }
        if (anggota.value === "") {
            alert('Pilih anggota terlebih dahulu.');
            return false;
        }
        if (buku.value === "") {
            alert('Pilih buku terlebih dahulu.');
            return false;
        }

        if(confirm("Apakah yakin ingin melakukan peminjaman? pastikan semua data sudah benar!")){
            alert('Berhasil menambah transaksi peminjaman!')
        return true;
        }else{
            return false;
        }
    }
    function cancel() {
        window.location.href = 'index.php?page=peminjaman';
    }
</script>