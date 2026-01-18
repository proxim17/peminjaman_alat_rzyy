<?php
include "koneksi.php";
if (isset($_POST["username"])) {

$username = $_POST["username"];
$password = $_POST["password"];

$cek =mysqli_query($koneksi,"SELECT*FROM user WHERE username ='$username' AND password='$password'");

if (mysqli_num_rows($cek) == 1) {
    $data = mysqli_fetch_array($cek);
    $_SESSION["user"]= $data;
     echo "<script>location=' /admin/dashboard_admin.php';</script>";}

else {echo "<script>alert('Username atau password tidak ditemukan');window.location='index.php';</script>";}
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css?v=<?= time() ?>">
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <title>Login Page</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-in">
            <form method='post'>
                <h1>Login</h1>
                <span>silahkan isi </span>
                <input type="username" name="username" placeholder="Username">
                <input type="password" name='password'placeholder="Password">
                <button type="submit">Sign In</button>
            </form>
        </div>
<!-- LOGINN PAGE AKHIR-->
       
       
       
       
       
       
       
       
       
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login">Sign In</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Friend!</h1>
                    <p>Register with your personal details to use all of site features</p>
                
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>

</html>