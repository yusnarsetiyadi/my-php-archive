<?php 
    include "../../database/koneksi.php";

    if(isset($_POST['daftar'])){
        $nama  = $_POST['nama'];
        $alamat   = $_POST['alamat'];
        $username  = $_POST['username'];
        $password   = $_POST['password'];

        $data = mysqli_query($db, "SELECT * FROM tbuser ORDER BY iduser DESC LIMIT 1");
        $tampildata = mysqli_fetch_array($data);

        $iduser="U".str_pad(intval(substr($tampildata['iduser'],1))+1,strlen(substr($tampildata['iduser'],1)),"0",STR_PAD_LEFT);  

        $result=mysqli_query($db,"SELECT * FROM tbuser WHERE username='$username'");
        $tampildatauser = mysqli_fetch_array($result);
        if($tampildata['username']==$username){
            $message="Ups, Username sudah terdaftar.";
            header("location: daftar.php?submit_notification=$message");
        }else{
            mysqli_query($db,"INSERT INTO tbuser VALUES ('$iduser','$nama','$alamat','$username','$password')");
            header("location: ../../index.php");
        }
    }
?>