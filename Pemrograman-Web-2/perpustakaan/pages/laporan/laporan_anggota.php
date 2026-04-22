<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Laporan Data Anggota</h3>
<h5 style="font-size: 16px;margin-bottom:10px;">Filter Laporan:</h5>
<form action="laporan/cetak_laporan.php" method="POST" onsubmit="return cek()" target="_blank">
    <table>
        <tr>
        <td style="width: 200px;"><input type="checkbox" id="checkboxSemuaData" style="margin-right: 10px;margin-bottom:10px;" onchange="toggleSemuaData()">&emsp;Semua Data</td>
        </tr>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxJenisKelamin" style="margin-right: 10px;" onchange="toggleJenisKelamin()">&emsp;Jenis Kelamin</td>
            <td>
                <div style="display: flex;flex-direction:row;height: 35px;align-items: center;margin-top:0px;width:500px;margin-bottom:10px;">
                    <input disabled type="radio" id="Pria" name="jeniskelamin" value="Pria" style="float: left; margin-right: 10px;">
                    <label for="Pria" style="display: inline-block; margin-right: 20px;">Pria</label><br>
                    <input disabled type="radio" id="Wanita" name="jeniskelamin" value="Wanita" style="float: left; margin-right: 10px;">
                    <label for="Wanita" style="display: inline-block; margin-right: 20px;">Wanita</label><br>
                </div>
            </td>
        </tr>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxAlamat" style="margin-right: 10px;" onchange="toggleAlamat()">&emsp;Alamat</td>
            <td>
                <select disabled name="alamat" id="alamat" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Alamat ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT DISTINCT alamat FROM tbanggota WHERE is_delete = false ORDER BY idanggota ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['alamat'] ?>"><?php echo $tampildata['alamat'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxStatus" style="margin-right: 10px;" onchange="toggleStatus()">&emsp;Status</td>
            <td>
                <select disabled name="status" id="status" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Status ~</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancelFilter()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Bersihkan</button>
                <input type="submit" name="laporan_anggota" value="Tampilkan" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
            <td></td>
        </tr>
    </table>
</form>
<script>
    function toggleSemuaData(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxJenisKelamin = document.getElementById('checkboxJenisKelamin');
        var checkboxAlamat = document.getElementById('checkboxAlamat');
        var checkboxStatus = document.getElementById('checkboxStatus');
        var radioPria = document.getElementById("Pria");
        var radioWanita = document.getElementById("Wanita");
        var selectAlamat = document.getElementById("alamat");
        var selectStatus = document.getElementById("status");

        if(checkboxSemuaData.checked){
            checkboxJenisKelamin.disabled=true;
            checkboxAlamat.disabled=true;
            checkboxStatus.disabled=true;
            checkboxJenisKelamin.checked=false;
            checkboxAlamat.checked=false;
            checkboxStatus.checked=false;
            radioPria.checked=false;
            radioWanita.checked=false;
            radioPria.disabled=true;
            radioWanita.disabled=true;
            selectAlamat.selectedIndex=0;
            selectAlamat.disabled=true;
            selectStatus.selectedIndex=0;
            selectStatus.disabled=true;
        }
        if(!checkboxSemuaData.checked){
            checkboxJenisKelamin.disabled=false;
            checkboxAlamat.disabled=false;
            checkboxStatus.disabled=false;
        }

    }
    function toggleJenisKelamin(){
        var checkboxJenisKelamin = document.getElementById("checkboxJenisKelamin");
        var radioPria = document.getElementById("Pria");
        var radioWanita = document.getElementById("Wanita");

        if(checkboxJenisKelamin.checked){
            radioPria.disabled=false;
            radioWanita.disabled=false;
        }

        if(!checkboxJenisKelamin.checked){
            radioPria.disabled=true;
            radioWanita.disabled=true;
            radioPria.checked=false;
            radioWanita.checked=false;
        }
    }
    function toggleAlamat(){
        var checkboxAlamat = document.getElementById("checkboxAlamat");
        var selectAlamat = document.getElementById("alamat");

        if(checkboxAlamat.checked){
            selectAlamat.disabled=false;
        }

        if(!checkboxAlamat.checked){
            selectAlamat.disabled=true;
            selectAlamat.selectedIndex=0;
        }
    }
    function toggleStatus(){
        var checkboxStatus = document.getElementById("checkboxStatus");
        var selectStatus = document.getElementById("status");

        if(checkboxStatus.checked){
            selectStatus.disabled=false;
        }

        if(!checkboxStatus.checked){
            selectStatus.disabled=true;
            selectStatus.selectedIndex=0;
        }
    }
    function cek(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxJenisKelamin = document.getElementById('checkboxJenisKelamin');
        var checkboxAlamat = document.getElementById('checkboxAlamat');
        var checkboxStatus = document.getElementById('checkboxStatus');
        var radioPria = document.getElementById("Pria");
        var radioWanita = document.getElementById("Wanita");
        var selectAlamat = document.getElementById("alamat");
        var selectStatus = document.getElementById("status");

        if(!checkboxSemuaData.checked&&!checkboxJenisKelamin.checked&&!checkboxAlamat.checked&&!checkboxStatus.checked){
            alert('Pilih setidaknya satu tipe filter.');
            return false;
        }

        if(checkboxJenisKelamin.checked&&!radioPria.checked&&!radioWanita.checked){
            alert('Mohon lengkapi filter berdasarkan jenis kelamin.');
            return false;
        }

        if(checkboxAlamat.checked&&selectAlamat.value==""){
            alert('Mohon lengkapi filter berdasarkan alamat.');
            return false;
        }

        if(checkboxStatus.checked&&selectStatus.value==""){
            alert('Mohon lengkapi filter berdasarkan status.');
            return false;
        }

        let filter = '';
        if(checkboxSemuaData.checked){
            filter+="Semua Data "
        }
        if(checkboxJenisKelamin.checked){
            filter+="Jenis Kelamin"
            if(radioPria.checked){
                filter+="("+radioPria.value+") "
            }else{
                filter+="("+radioWanita.value+") "
            }
        }
        if(checkboxAlamat.checked){
            filter+="Alamat"
            filter+="("+selectAlamat.value+") "
        }
        if(checkboxStatus.checked){
            filter+="Status"
            filter+="("+selectStatus.value+") "
        }
        localStorage.setItem('filter',filter);

        var currentDate = new Date();
        var tanggal = currentDate.getDate();
        var bulan = currentDate.getMonth() + 1;
        var tahun = currentDate.getFullYear();
        var formattedDate = ('0' + tanggal).slice(-2) + '-' + ('0' + bulan).slice(-2) + '-' + tahun;
        localStorage.setItem('title','Laporan Data Anggota ('+formattedDate+')');
        localStorage.setItem('header_title','Laporan Data Anggota');
        localStorage.setItem('header_month',bulan);
        localStorage.setItem('header_year',tahun);
    }
    function cancelFilter() {
        window.location.href = 'index.php?page=laporan_anggota';
    }
</script>