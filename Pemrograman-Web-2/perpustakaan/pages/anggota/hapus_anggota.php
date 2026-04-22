<?php 
    include "../../database/koneksi.php";

    if(isset($_GET['idanggota'])){
        $idanggota     = $_GET['idanggota'];

        mysqli_query($db,"UPDATE tbanggota SET is_delete = true WHERE idanggota='$idanggota'");
    }

    header("location: ../index.php?page=anggota"); 
?>