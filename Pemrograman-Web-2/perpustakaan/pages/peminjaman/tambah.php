<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['simpan'])){
        date_default_timezone_set("Asia/Jakarta"); 
        $dateNow = date("Y-m-d");

        $idtransaksi    = $_POST['idtransaksi'];
        $anggota        = $_POST['anggota'];
        $buku           = $_POST['buku'];

        try{
            $result=mysqli_query($db,"INSERT INTO tbpeminjaman VALUES ('$idtransaksi','$anggota','$buku','$dateNow',null)");

            if($result){
                mysqli_query($db,"UPDATE tbanggota SET status='Active' WHERE idanggota='$anggota'");
                header("location: ../index.php?page=peminjaman");
            } else {
                throw new Exception("Ups, Gagal menyimpan data, ID Transaksi sudah dipakai. Silahkan coba lagi.");
            }
        }catch (Exception $e){
            $message="Ups, Gagal menyimpan data, ID Transaksi sudah dipakai. Silahkan coba lagi.";
            header("location: ../index.php?page=tambah_peminjaman&submit_notification=$message");
        }
    }
?>