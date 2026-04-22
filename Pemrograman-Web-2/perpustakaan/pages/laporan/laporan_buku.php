<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Laporan Data Buku</h3>
<h5 style="font-size: 16px;margin-bottom:10px;">Filter Laporan:</h5>
<form action="laporan/cetak_laporan.php" method="POST" onsubmit="return cek()" target="_blank">
    <table>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxSemuaData" style="margin-right: 10px;margin-bottom:10px;" onchange="toggleSemuaData()">&emsp;Semua Data</td>
        </tr>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxKategori" style="margin-right: 10px;" onchange="toggleKategori()">&emsp;Kategori</td>
            <td>
                <select disabled name="kategori" id="kategori" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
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
            <td style="width: 200px;"><input type="checkbox" id="checkboxPengarang" style="margin-right: 10px;" onchange="togglePengarang()">&emsp;Pengarang</td>
            <td>
                <select disabled name="pengarang" id="pengarang" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Pengarang ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT DISTINCT pengarang FROM tbbuku WHERE is_delete = false ORDER BY idbuku ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['pengarang'] ?>"><?php echo $tampildata['pengarang'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 200px;"><input type="checkbox" id="checkboxPenerbit" style="margin-right: 10px;" onchange="togglePenerbit()">&emsp;Penerbit</td>
            <td>
                <select disabled name="penerbit" id="penerbit" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Penerbit ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT DISTINCT penerbit FROM tbbuku WHERE is_delete = false ORDER BY idbuku ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['penerbit'] ?>"><?php echo $tampildata['penerbit'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancelFilter()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Bersihkan</button>
                <input type="submit" name="laporan_buku" value="Tampilkan" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
            <td></td>
        </tr>
    </table>
</form>
<script>
    function toggleSemuaData(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxKategori = document.getElementById('checkboxKategori');
        var checkboxPengarang = document.getElementById('checkboxPengarang');
        var checkboxPenerbit = document.getElementById('checkboxPenerbit');
        var selectKategori = document.getElementById("kategori");
        var selectPengarang = document.getElementById("pengarang");
        var selectPenerbit = document.getElementById("penerbit");

        if(checkboxSemuaData.checked){
            checkboxKategori.disabled=true;
            checkboxPengarang.disabled=true;
            checkboxPenerbit.disabled=true;
            checkboxKategori.checked=false;
            checkboxPengarang.checked=false;
            checkboxPenerbit.checked=false;
            selectKategori.selectedIndex=0;
            selectKategori.disabled=true;
            selectPengarang.selectedIndex=0;
            selectPengarang.disabled=true;
            selectPenerbit.selectedIndex=0;
            selectPenerbit.disabled=true;
        }
        if(!checkboxSemuaData.checked){
            checkboxKategori.disabled=false;
            checkboxPengarang.disabled=false;
            checkboxPenerbit.disabled=false;
        }

    }
    function toggleKategori(){
        var checkboxKategori = document.getElementById('checkboxKategori');
        var selectKategori = document.getElementById("kategori");

        if(checkboxKategori.checked){
            selectKategori.disabled=false;
        }

        if(!checkboxKategori.checked){
            selectKategori.disabled=true;
            selectKategori.selectedIndex=0;
        }
    }
    function togglePengarang(){
        var checkboxPengarang = document.getElementById('checkboxPengarang');
        var selectPengarang = document.getElementById("pengarang");

        if(checkboxPengarang.checked){
            selectPengarang.disabled=false;
        }

        if(!checkboxPengarang.checked){
            selectPengarang.disabled=true;
            selectPengarang.selectedIndex=0;
        }
    }
    function togglePenerbit(){
        var checkboxPenerbit = document.getElementById('checkboxPenerbit');
        var selectPenerbit = document.getElementById("penerbit");

        if(checkboxPenerbit.checked){
            selectPenerbit.disabled=false;
        }

        if(!checkboxPenerbit.checked){
            selectPenerbit.disabled=true;
            selectPenerbit.selectedIndex=0;
        }
    }
    function cek(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxKategori = document.getElementById('checkboxKategori');
        var checkboxPengarang = document.getElementById('checkboxPengarang');
        var checkboxPenerbit = document.getElementById('checkboxPenerbit');
        var selectKategori = document.getElementById("kategori");
        var selectPengarang = document.getElementById("pengarang");
        var selectPenerbit = document.getElementById("penerbit");

        if(!checkboxSemuaData.checked&&!checkboxKategori.checked&&!checkboxPengarang.checked&&!checkboxPenerbit.checked){
            alert('Pilih setidaknya satu tipe filter.');
            return false;
        }

        if(checkboxKategori.checked&&selectKategori.value==""){
            alert('Mohon lengkapi filter berdasarkan kategori.');
            return false;
        }

        if(checkboxPengarang.checked&&selectPengarang.value==""){
            alert('Mohon lengkapi filter berdasarkan pengarang.');
            return false;
        }

        if(checkboxPenerbit.checked&&selectPenerbit.value==""){
            alert('Mohon lengkapi filter berdasarkan penerbit.');
            return false;
        }

        let filter = '';
        if(checkboxSemuaData.checked){
            filter+="Semua Data "
        }
        if(checkboxKategori.checked){
            filter+="Kategori"
            filter+="("+selectKategori.value+") "
        }
        if(checkboxPengarang.checked){
            filter+="Pengarang"
            filter+="("+selectPengarang.value+") "
        }
        if(checkboxPenerbit.checked){
            filter+="Penerbit"
            filter+="("+selectPenerbit.value+") "
        }
        localStorage.setItem('filter',filter);

        var currentDate = new Date();
        var tanggal = currentDate.getDate();
        var bulan = currentDate.getMonth() + 1;
        var tahun = currentDate.getFullYear();
        var formattedDate = ('0' + tanggal).slice(-2) + '-' + ('0' + bulan).slice(-2) + '-' + tahun;
        localStorage.setItem('title','Laporan Data Buku ('+formattedDate+')');
        localStorage.setItem('header_title','Laporan Data Buku');
        localStorage.setItem('header_month',bulan);
        localStorage.setItem('header_year',tahun);
    }
    function cancelFilter() {
        window.location.href = 'index.php?page=laporan_buku';
    }
</script>