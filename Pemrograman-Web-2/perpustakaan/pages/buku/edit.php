<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['edit'])){
        $idbuku     = $_GET['idbuku'];
        $kategori   = $_POST['kategori'];
        $judulbuku  = $_POST['judulbuku'];
        $pengarang  = $_POST['pengarang'];
        $penerbit   = $_POST['penerbit'];

        $data = mysqli_query($db, "SELECT * FROM tbbuku WHERE idbuku='$idbuku' LIMIT 1");
        $tampildata = mysqli_fetch_array($data);
        if($judulbuku==""){
            $judulbuku=$tampildata['judulbuku'];
        }
        if($pengarang==""){
            $pengarang=$tampildata['pengarang'];
        }
        if($penerbit==""){
            $penerbit=$tampildata['penerbit'];
        }

        mysqli_query($db,"UPDATE tbbuku SET judulbuku='$judulbuku',kategori='$kategori',pengarang='$pengarang',penerbit='$penerbit' WHERE idbuku='$idbuku'");
    }

    header("location: ../index.php?page=buku"); 
?>