<h3 style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;">Laporan Data Peminjaman</h3>
<h5 style="font-size: 16px;margin-bottom:10px;">Filter Laporan:</h5>
<form action="laporan/cetak_laporan.php" method="POST" onsubmit="return cek()" target="_blank">
    <table>
        <tr>
            <td style="width: 210px;"><input type="checkbox" id="checkboxSemuaData" style="margin-right: 10px;margin-bottom:10px;" onchange="toggleSemuaData()">&emsp;Semua Data</td>
        </tr>
        <tr>
            <td style="width: 210px;"><input type="checkbox" id="checkboxAnggota" style="margin-right: 10px;" onchange="toggleAnggota()">&emsp;Anggota</td>
            <td>
                <select disabled name="anggota" id="anggota" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Anggota ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT DISTINCT tbanggota.nama FROM tbpeminjaman JOIN tbanggota ON tbpeminjaman.idanggota = tbanggota.idanggota ORDER BY idtransaksi ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['nama'] ?>"><?php echo $tampildata['nama'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 210px;"><input type="checkbox" id="checkboxBuku" style="margin-right: 10px;" onchange="toggleBuku()">&emsp;Buku</td>
            <td>
                <select disabled name="buku" id="buku" style="border: 3px solid gray;height: 35px;border-radius:5px;display: flex;align-items: center;padding-left:10px;margin-top:0px;width:500px;margin-bottom:10px;">
                    <option value="">~ Pilih Buku ~</option>
                    <?php 
                        include "../database/koneksi.php";
                        $data = mysqli_query($db, "SELECT DISTINCT tbbuku.judulbuku FROM tbpeminjaman JOIN tbbuku ON tbpeminjaman.idbuku = tbbuku.idbuku ORDER BY idtransaksi ASC");
                        while ($tampildata = mysqli_fetch_array($data)){
                    ?>
                        <option value="<?php echo $tampildata['judulbuku'] ?>"><?php echo $tampildata['judulbuku'] ?></option>
                    <?php 
                        }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <td style="width: 210px;"><input type="checkbox" id="checkboxRangeTglPeminjaman" style="margin-right: 10px;" onchange="toggleRangeTglPeminjaman()">&emsp;Tanggal Peminjaman</td>
            <td>
                <input disabled type="date" name="tglpeminjamanstart" id="tglpeminjamanstart" style="border: 3px solid gray;height: 35px;border-radius:5px;padding-left:10px;margin-top:0px;width:200px;margin-bottom:10px;"> - 
                <input disabled type="date" name="tglpeminjamanend" id="tglpeminjamanend" style="border: 3px solid gray;height: 35px;border-radius:5px;padding-left:10px;margin-top:0px;width:200px;margin-bottom:10px;">
            </td>
        </tr>
        <tr>
            <td style="width: 210px;"><input type="checkbox" id="checkboxRangeTglPengembalian" style="margin-right: 10px;" onchange="toggleRangeTglPengembalian()">&emsp;Tanggal Pengembalian</td>
            <td>
                <input disabled type="date" name="tglpengembalianstart" id="tglpengembalianstart" style="border: 3px solid gray;height: 35px;border-radius:5px;padding-left:10px;margin-top:0px;width:200px;margin-bottom:10px;"> - 
                <input disabled type="date" name="tglpengembalianend" id="tglpengembalianend" style="border: 3px solid gray;height: 35px;border-radius:5px;padding-left:10px;margin-top:0px;width:200px;margin-bottom:10px;">
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="float: right;">
                <button type="button" onclick="cancelFilter()" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color: red;color:white;margin-top:15px;margin-left:10px;" onmouseover="this.style.backgroundColor='#800000';" onmouseout="this.style.backgroundColor='red';">Bersihkan</button>
                <input type="submit" name="laporan_peminjaman" value="Tampilkan" style="font-size: 16px;border-radius: 5px;height: 30px;border: 2px solid #007bff;cursor: pointer;background-color:blue;color:white;margin-top:15px;" onmouseover="this.style.backgroundColor='#00008b';" onmouseout="this.style.backgroundColor='blue';">
            </td>
            <td></td>
        </tr>
    </table>
</form>
<script>
    function toggleSemuaData(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxAnggota = document.getElementById('checkboxAnggota');
        var checkboxBuku = document.getElementById('checkboxBuku');
        var checkboxRangeTglPeminjaman = document.getElementById('checkboxRangeTglPeminjaman');
        var checkboxRangeTglPengembalian = document.getElementById('checkboxRangeTglPengembalian');
        var selectAnggota = document.getElementById("anggota");
        var selectBuku = document.getElementById("buku");
        var tglpeminjamanstart = document.getElementById("tglpeminjamanstart");
        var tglpeminjamanend = document.getElementById("tglpeminjamanend");
        var tglpengembalianstart = document.getElementById("tglpengembalianstart");
        var tglpengembalianend = document.getElementById("tglpengembalianend");

        if(checkboxSemuaData.checked){
            checkboxAnggota.disabled=true;
            checkboxBuku.disabled=true;
            checkboxRangeTglPeminjaman.disabled=true;
            checkboxRangeTglPengembalian.disabled=true;
            checkboxAnggota.checked=false;
            checkboxBuku.checked=false;
            checkboxRangeTglPeminjaman.checked=false;
            checkboxRangeTglPengembalian.checked=false;
            selectAnggota.selectedIndex=0;
            selectAnggota.disabled=true;
            selectBuku.selectedIndex=0;
            selectBuku.disabled=true;
            tglpeminjamanstart.value="";
            tglpeminjamanstart.disabled=true;
            tglpeminjamanend.value="";
            tglpeminjamanend.disabled=true;
            tglpengembalianstart.value="";
            tglpengembalianstart.disabled=true;
            tglpengembalianend.value="";
            tglpengembalianend.disabled=true;
        }
        if(!checkboxSemuaData.checked){
            checkboxAnggota.disabled=false;
            checkboxBuku.disabled=false;
            checkboxRangeTglPeminjaman.disabled=false;
            checkboxRangeTglPengembalian.disabled=false;
        }

    }
    function toggleAnggota(){
        var checkboxAnggota = document.getElementById('checkboxAnggota');
        var selectAnggota = document.getElementById("anggota");

        if(checkboxAnggota.checked){
            selectAnggota.disabled=false;
        }

        if(!checkboxAnggota.checked){
            selectAnggota.disabled=true;
            selectAnggota.selectedIndex=0;
        }
    }
    function toggleBuku(){
        var checkboxBuku = document.getElementById('checkboxBuku');
        var selectBuku = document.getElementById("buku");

        if(checkboxBuku.checked){
            selectBuku.disabled=false;
        }

        if(!checkboxBuku.checked){
            selectBuku.disabled=true;
            selectBuku.selectedIndex=0;
        }
    }
    function toggleRangeTglPeminjaman(){
        var checkboxRangeTglPeminjaman = document.getElementById('checkboxRangeTglPeminjaman');
        var tglpeminjamanstart = document.getElementById("tglpeminjamanstart");
        var tglpeminjamanend = document.getElementById("tglpeminjamanend");

        if(checkboxRangeTglPeminjaman.checked){
            tglpeminjamanstart.disabled=false;
            tglpeminjamanend.disabled=false;
        }

        if(!checkboxRangeTglPeminjaman.checked){
            tglpeminjamanstart.disabled=true;
            tglpeminjamanstart.value="";
            tglpeminjamanend.disabled=true;
            tglpeminjamanend.value="";
        }
    }
    function toggleRangeTglPengembalian(){
        var checkboxRangeTglPengembalian = document.getElementById('checkboxRangeTglPengembalian');
        var tglpengembalianstart = document.getElementById("tglpengembalianstart");
        var tglpengembalianend = document.getElementById("tglpengembalianend");

        if(checkboxRangeTglPengembalian.checked){
            tglpengembalianstart.disabled=false;
            tglpengembalianend.disabled=false;
        }

        if(!checkboxRangeTglPengembalian.checked){
            tglpengembalianstart.disabled=true;
            tglpengembalianstart.value="";
            tglpengembalianend.disabled=true;
            tglpengembalianend.value="";
        }
    }
    function cek(){
        var checkboxSemuaData = document.getElementById('checkboxSemuaData');
        var checkboxAnggota = document.getElementById('checkboxAnggota');
        var checkboxBuku = document.getElementById('checkboxBuku');
        var checkboxRangeTglPeminjaman = document.getElementById('checkboxRangeTglPeminjaman');
        var checkboxRangeTglPengembalian = document.getElementById('checkboxRangeTglPengembalian');
        var selectAnggota = document.getElementById("anggota");
        var selectBuku = document.getElementById("buku");
        var tglpeminjamanstart = document.getElementById("tglpeminjamanstart");
        var tglpeminjamanend = document.getElementById("tglpeminjamanend");
        var tglpengembalianstart = document.getElementById("tglpengembalianstart");
        var tglpengembalianend = document.getElementById("tglpengembalianend");

        if(!checkboxSemuaData.checked&&!checkboxAnggota.checked&&!checkboxBuku.checked&&!checkboxRangeTglPeminjaman.checked&&!checkboxRangeTglPengembalian.checked){
            alert('Pilih setidaknya satu tipe filter.');
            return false;
        }

        if(checkboxAnggota.checked&&selectAnggota.value==""){
            alert('Mohon lengkapi filter berdasarkan anggota.');
            return false;
        }

        if(checkboxBuku.checked&&selectBuku.value==""){
            alert('Mohon lengkapi filter berdasarkan buku.');
            return false;
        }

        if(checkboxRangeTglPeminjaman.checked&&(tglpeminjamanstart.value==""||tglpeminjamanend.value=="")){
            alert('Mohon lengkapi filter berdasarkan tgl peminjaman.');
            return false;
        }

        if(checkboxRangeTglPengembalian.checked&&(tglpengembalianstart.value==""||tglpengembalianend.value=="")){
            alert('Mohon lengkapi filter berdasarkan tgl pengembalian.');
            return false;
        }

        let filter = '';
        if(checkboxSemuaData.checked){
            filter+="Semua Data "
        }
        if(checkboxAnggota.checked){
            filter+="Anggota"
            filter+="("+selectAnggota.value+") "
        }
        if(checkboxBuku.checked){
            filter+="Buku"
            filter+="("+selectBuku.value+") "
        }
        if(checkboxRangeTglPeminjaman.checked){
            filter+="Tgl Peminjaman"
            filter+="("+tglpeminjamanstart.value+" - "+tglpeminjamanend.value+") "
        }
        if(checkboxRangeTglPengembalian.checked){
            filter+="Tgl Pengembalian"
            filter+="("+tglpengembalianstart.value+" - "+tglpengembalianend.value+") "
        }
        localStorage.setItem('filter',filter);

        var currentDate = new Date();
        var tanggal = currentDate.getDate();
        var bulan = currentDate.getMonth() + 1;
        var tahun = currentDate.getFullYear();
        var formattedDate = ('0' + tanggal).slice(-2) + '-' + ('0' + bulan).slice(-2) + '-' + tahun;
        localStorage.setItem('title','Laporan Transaksi Peminjaman ('+formattedDate+')');
        localStorage.setItem('header_title','Laporan Transaksi Peminjaman');
        localStorage.setItem('header_month',bulan);
        localStorage.setItem('header_year',tahun);
    }
    function cancelFilter() {
        window.location.href = 'index.php?page=laporan_peminjaman';
    }
</script>