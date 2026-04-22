<!DOCTYPE html>
<html>
<head>
	<title>Daftar</title>
	<style>
        body{
            font-family: sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            width: 100vw;
            margin: 0;
            background: url(../../assets/bg-login.jpg) no-repeat center center fixed;
            background-size: cover;
            animation: hueRotateBackground 10s infinite linear;
        }
        @keyframes hueRotateBackground {
            0% {
                filter: hue-rotate(0deg);
            }
            100% {
                filter: hue-rotate(360deg);
            }
        }
        .tulisan_daftar{
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: white;
        }
        .kotak_daftar{
            width: 350px;
            background: transparent;
            margin: 80px auto;
            padding: 30px 20px;
            border: 1px solid black;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        label{
            font-size: 11pt;
            font-weight: bold;
            color: white;
        }
        .form_daftar{
            box-sizing : border-box;
            width: 100%;
            padding: 10px;
            font-size: 11pt;
            margin-bottom: 20px;
            background: transparent;
            color: white;
        }
        .tombol_daftar{
            background-color: brown;
            color: white;
            font-size: 11pt;
            width: 100%;
            border: none;
            border-radius: 3px;
            padding: 10px 20px;
            border-radius: 10px;
        }
        .tombol_daftar:hover{
            cursor: pointer;
            background-color: #622a0f;
        }
    </style>
</head>
<body>
    <?php
        if(isset($_GET['submit_notification'])){
            $submit_notification = $_GET['submit_notification'];
        }else{
            $submit_notification="";
        }
    ?>
	<div class="kotak_daftar">
		<p class="tulisan_daftar">Perpustakaan Unpam</p>
        <p style="text-align: center;color:red;"><i><?= $submit_notification ?></i></p>
        <br>
		<form action="submit_daftar.php" method="POST" onsubmit="return cek()">
            <label>Nama</label>
			<input type="text" name="nama" class="form_daftar">

            <label>Alamat</label>
			<input type="text" name="alamat" class="form_daftar">

			<label>Username</label>
			<input type="text" name="username" id="username" class="form_daftar">
 
			<label>Password</label>
			<input type="password" name="password" id="password" class="form_daftar">
 
			<input type="submit" class="tombol_daftar" name="daftar" value="Daftar">
		</form>
        <p style="text-align: center;"><i><a href="../../index.php">Kembali</a></i></p>	
        <p style="text-align: center;margin-top:30px">Develop by Yusnar Setiyadi</p>
	</div>
    <script>
        function cek() {
        var username = document.getElementById('username');
        var password = document.getElementById('password');

        if (username.value.length>8||password.value.length>8) {
            alert('Username atau Password tidak boleh lebih dari 8 karakter');
            return false;
        }

        alert('Berhasil daftar!')
        return true;
    }
    </script>
</body>
</html>