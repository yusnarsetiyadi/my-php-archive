<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['edit'])){
        $idanggota      = $_GET['idanggota'];
        $nama           = $_POST['nama'];
        $jeniskelamin   = $_POST['jeniskelamin'];
        $alamat         = $_POST['alamat'];

        $data = mysqli_query($db, "SELECT * FROM tbanggota WHERE idanggota='$idanggota' LIMIT 1");
        $tampildata = mysqli_fetch_array($data);
        if($nama==""){
            $nama=$tampildata['nama'];
        }
        if($jeniskelamin==""){
            $jeniskelamin=$tampildata['jeniskelamin'];
        }
        if($alamat==""){
            $alamat=$tampildata['alamat'];
        }

        mysqli_query($db,"UPDATE tbanggota SET nama='$nama',jeniskelamin='$jeniskelamin',alamat='$alamat' WHERE idanggota='$idanggota'");
    }

    header("location: ../index.php?page=anggota"); 
?>