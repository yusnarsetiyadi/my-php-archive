<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['tambah'])){
        $idbuku     = $_POST['idbuku'];
        $judulbuku  = $_POST['judulbuku'];
        $kategori   = $_POST['kategori'];
        $pengarang  = $_POST['pengarang'];
        $penerbit   = $_POST['penerbit'];

        try{
            $result=mysqli_query($db,"INSERT INTO tbbuku VALUES ('$idbuku','$judulbuku','$kategori','$pengarang','$penerbit')");

            if($result){
                header("location: ../index.php?page=buku");
            } else {
                throw new Exception("Ups, Gagal menyimpan data, ID Buku sudah dipakai. Silahkan coba lagi.");
            }
        }catch (Exception $e){
            $message="Ups, Gagal menyimpan data, ID Buku sudah dipakai. Silahkan coba lagi.";
            header("location: ../index.php?page=tambah_buku&submit_notification=$message");
        }
    }
?>