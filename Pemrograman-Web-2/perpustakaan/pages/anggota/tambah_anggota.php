<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Tambah Data Anggota</h3>
<?php
    if(isset($_GET['submit_notification'])){
        $submit_notification = $_GET['submit_notification'];
    }else{
        $submit_notification="";
    }
?>
<form action="anggota/tambah.php" method="POST" onsubmit="return cek()">
    <table>
        <tr>
            <td style="width: 150px;">ID Anggota</td>
            <td><input type="text" name="idanggota" id="idanggota" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
            <td><p style="height: 35px;display: flex;align-items: center;padding-left:10px;margin-top:0px;margin-bottom:10px;color:red;"><i><?php echo $submit_notification ?></i></p></td>
        </tr>
        <tr>
            <td style="width: 150px;">Nama</td>
            <td><input type="text" name="nama" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="width: 150px;">Jenis Kelamin</td>
            <td>
                <div style="display: flex;flex-direction:row;height: 35px;align-items: center;margin-top:0px;width:500px;margin-bottom:10px;">
                    <input type="radio" id="Pria" name="jeniskelamin" value="Pria" style="float: left; margin-right: 10px;">
                    <label for="Pria" style="display: inline-block; margin-right: 20px;">Pria</label><br>
                    <input type="radio" id="Wanita" name="jeniskelamin" value="Wanita" style="float: left; margin-right: 10px;">
                    <label for="Wanita" style="display: inline-block; margin-right: 20px;">Wanita</label><br>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width: 150px;">Alamat</td>
            <td><input type="text" name="alamat" style="border: 3px solid gray;height: 80px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;"></td>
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
        var radioButtons = document.getElementsByName("jeniskelamin");
        var idanggota = document.getElementById('idanggota');
        
        let isChecked = false;
        for (let i = 0; i < radioButtons.length; i++) {
            if (radioButtons[i].checked) {
                isChecked = true;
                break; 
            }
        }

        if (!isChecked) {
            alert('Pilih jenis kelamin terlebih dahulu.');
            return false;
        }
        if (idanggota === ""){
            alert('ID Anggota tidak boleh kosong.');
            return false;
        }

        alert('Berhasil menambah data anggota!')
        return true;
    }
    function cancel() {
        window.location.href = 'index.php?page=anggota';
    }
</script>