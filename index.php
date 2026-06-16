<?php
    session_start();
    $_SESSION['login'] = false;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Manajemen Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="login-container">
    <div class="login-box">
        <h1>PANEL LOGIN</h1>
        <hr>
        <form action="cek_login.php" method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="user" placeholder="Masukkan Username" >
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="pass" placeholder="Masukkan Password" >
            </div>
            <div class="input-group">  
                <button type="submit" class="submit">Login</button>
            </div>
        </form> 
    </div>
</body>
</html>