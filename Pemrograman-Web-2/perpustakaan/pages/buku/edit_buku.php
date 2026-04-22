<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Edit Data Buku</h3>
<?php
    include "../database/koneksi.php";
    $idbuku = $_GET['idbuku'];
    $data = mysqli_query($db, "SELECT * FROM tbbuku WHERE idbuku='$idbuku' LIMIT 1");
    $tampildata = mysqli_fetch_array($data);
?>
<form action="buku/edit.php?idbuku=<?php echo $idbuku ?>" method="POST" onsubmit="return cek()">
    <table>
        <tr>
            <td style="width: 150px;">ID Buku</td>
            <td><p style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"><?php echo $tampildata['idbuku']?></p></td>
        </tr>
        <tr>
            <td style="width: 150px;">Judul Buku</td>
            <td><input type="text" name="judulbuku" id="judulbuku" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="width: 150px;">Kategori</td>
            <td>
                <select name="kategori" id="kategori" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Kategori ~</option>
                    <option value="Ekonomi & Bisnis">Ekonomi & Bisnis</option>
                    <option value="Keguruan & Ilmu Pendidikan">Keguruan & Ilmu Pendidikan</option>
                    <option value="MIPA">MIPA</option>
                    <option value="Hukum">Hukum</option>
                    <option value="Sastra">Sastra</option>
                    <option value="Teknik">Teknik</option>
                    <option value="Ilmu Komputer">Ilmu Komputer</option>
                    <option value="Agama Islam">Agama Islam</option>
                    <option value="Ilmu Komunikasi">Ilmu Komunikasi</option>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 150px;">Pengarang</td>
            <td><input type="text" name="pengarang" id="pengarang" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="width: 150px;">Penerbit</td>
            <td><input type="text" name="penerbit" id="penerbit" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancel()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Batal</button>
                <input type="submit" name="edit" value="Edit" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
        </tr>
    </table>
</form>
<script>
    function cek() {
        var kategori = document.getElementById('kategori');

        if (kategori.value === "") {
            alert('Pilih kategori terlebih dahulu.');
            return false;
        }else{
            alert('Berhasil mengedit data buku!')
            return true;
        }
    }
    function cancel() {
        window.location.href = 'index.php?page=buku';
    }
</script>