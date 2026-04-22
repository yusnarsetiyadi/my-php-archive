<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['tambah'])){
        $idanggota      = $_POST['idanggota'];
        $nama           = $_POST['nama'];
        $jeniskelamin   = $_POST['jeniskelamin'];
        $alamat         = $_POST['alamat'];

        try{
            $result=mysqli_query($db,"INSERT INTO tbanggota VALUES ('$idanggota','$nama','$jeniskelamin','$alamat',null)");

            if($result){
                header("location: ../index.php?page=anggota");
            } else {
                throw new Exception("Ups, Gagal menyimpan data, ID Anggota sudah dipakai. Silahkan coba lagi.");
            }
        }catch (Exception $e){
            $message="Ups, Gagal menyimpan data, ID Anggota sudah dipakai. Silahkan coba lagi.";
            header("location: ../index.php?page=tambah_anggota&submit_notification=$message");
        }
    }
?>