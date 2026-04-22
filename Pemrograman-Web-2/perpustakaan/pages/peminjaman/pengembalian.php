<?php 
    include "../../database/koneksi.php";

    if(isset($_GET['idtransaksi'])){
        $idtransaksi = $_GET['idtransaksi'];
        $idanggota = $_GET['idanggota'];
        date_default_timezone_set("Asia/Jakarta"); 
        $dateNow = date("Y-m-d");

        mysqli_query($db,"UPDATE tbpeminjaman SET tglpengembalian='$dateNow' WHERE idtransaksi='$idtransaksi'");
        mysqli_query($db,"UPDATE tbanggota SET status='Inactive' WHERE idanggota='$idanggota'");
    }

    header("location: ../index.php?page=peminjaman"); 
?>