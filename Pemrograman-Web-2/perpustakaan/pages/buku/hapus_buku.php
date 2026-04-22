<?php 
    include "../../database/koneksi.php";

    if(isset($_GET['idbuku'])){
        $idbuku     = $_GET['idbuku'];

        mysqli_query($db,"UPDATE tbbuku SET is_delete = true WHERE idbuku='$idbuku'");
    }

    header("location: ../index.php?page=buku"); 
?>