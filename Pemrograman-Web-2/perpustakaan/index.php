<?php
include "database/koneksi.php";
session_start();
$login_notification = "";

// if (isset($_SESSION['is_login']) && $_SESSION['is_login']) {
//     header("location: pages/index.php?page=beranda");
// }

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $select_admin_query = "SELECT * FROM tbuser WHERE username='$username' AND password = '$password'";

    $select_admin = $db->query($select_admin_query);

    if ($select_admin->num_rows > 0) {
        $admin = $select_admin->fetch_assoc();

        // $_SESSION['is_login'] = true;
        $_SESSION['username'] = $admin['nama'];

        header("location: pages/index.php?page=beranda");
    }else{
        $login_notification = "User tidak ditemukan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Masuk</title>
	<style>
        body{
            font-family: sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            width: 100vw;
            margin: 0;
            background: url(assets/bg-login.jpg) no-repeat center center fixed;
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
        .tulisan_login{
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: white;
        }
        .kotak_login{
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
        .form_login{
            box-sizing : border-box;
            width: 100%;
            padding: 10px;
            font-size: 11pt;
            margin-bottom: 20px;
            background: transparent;
            color: white;
        }
        .form_login_password{
            box-sizing : border-box;
            width: 100%;
            padding: 10px;
            font-size: 11pt;
            margin-bottom: 5px;
            background: transparent;
            color: white;
        }
        .tombol_login{
            background-color: brown;
            color: white;
            font-size: 11pt;
            width: 100%;
            border: none;
            border-radius: 3px;
            padding: 10px 20px;
            border-radius: 10px;
        }
        .tombol_login:hover{
            cursor: pointer;
            background-color: #622a0f;
        }
    </style>
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById('password');
            var showPasswordCheckbox = document.getElementById('showPassword');

            if (showPasswordCheckbox.checked) {
                passwordInput.type = 'text';
            } else {
                passwordInput.type = 'password';
            }
        }
    </script>
</head>
<body>
	<div class="kotak_login">
		<p class="tulisan_login">Perpustakaan Unpam</p>
        <p style="text-align: center;color:red;"><i><?= $login_notification ?></i></p>
        <br>
		<form action="<?php $_SERVER['PHP_SELF'] ?>" method="POST">
			<label>Username</label>
			<input type="text" name="username" class="form_login">
 
			<label>Password</label>
			<input type="password" name="password" class="form_login_password" id="password">
            <input type="checkbox" id="showPassword" onchange="togglePasswordVisibility()" style="margin-bottom: 20px;">
            <label for="showPassword">Show Password</label>
 
			<input type="submit" class="tombol_login" name="login" value="Masuk">
		</form>
        <p style="text-align: center;"><i>Belum punya akun? <a href="pages/daftar/daftar.php">Daftar</a></i></p>	
        <p style="text-align: center;margin-top:30px">Develop by Yusnar Setiyadi</p>
	</div>
</body>
</html>