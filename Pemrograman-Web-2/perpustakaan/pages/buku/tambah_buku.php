<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Tambah Data Buku</h3>
<?php
    if(isset($_GET['submit_notification'])){
        $submit_notification = $_GET['submit_notification'];
    }else{
        $submit_notification="";
    }
?>
<form action="buku/tambah.php" method="POST" onsubmit="return cek()">
    <table>
        <tr>
            <td style="width: 150px;">ID Buku</td>
            <td><input type="text" name="idbuku" id="idbuku" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
            <td><p style="height: 35px;display: flex;align-items: center;padding-left:10px;margin-top:0px;margin-bottom:10px;color:red;"><i><?php echo $submit_notification ?></i></p></td>
        </tr>
        <tr>
            <td style="width: 150px;">Judul Buku</td>
            <td><input type="text" name="judulbuku" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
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
            <td><input type="text" name="pengarang" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="width: 150px;">Penerbit</td>
            <td><input type="text" name="penerbit" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancel()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Batal</button>
                <input type="submit" name="tambah" value="Tambah" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
            <td></td>
        </tr>
    </table>
</form>
<script>
    function cek() {
        var combo = document.getElementById('kategori');
        var idbuku = document.getElementById('idbuku');
        var selectedValue = combo.value;
        var cekValue = idbuku.value

        if (selectedValue === "") {
            alert('Pilih kategori terlebih dahulu.');
            return false;
        }
        if (cekValue === ""){
            alert('ID Buku tidak boleh kosong.');
            return false;
        }

        alert('Berhasil menambah data buku!')
        return true;
    }
    function cancel() {
        window.location.href = 'index.php?page=buku';
    }
</script>