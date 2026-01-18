<?php
//INCLUDE BEBERAPA FILE UNTUK KONEKSINYA
include __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/init.php';


 
if (isset($_POST["username"])) {
$username = $_POST["username"];
$password = md5($_POST["password"]);

//CEK DATA APAKAH SESUAI DENGAN DATABASE
$cek =mysqli_query($koneksi,"SELECT * FROM user WHERE username ='$username' AND password='$password'");

//SESSION
if (mysqli_num_rows($cek) == 1) {
    $data = mysqli_fetch_array($cek);
    $_SESSION["login"]= true;
    $_SESSION["id_user"]= $data["id_user"];
    $_SESSION["username"]= $data["username"];
    $_SESSION["role"]= $data["role"];

//REDIREC SESUAI ROLE 
            //JIKA ADMIN
    if ($data["role"] == "admin") {
            echo "<script>location='" . BASE_URL . "/admin/dashboard.php';</script>"; 
            //JIKA PETUGAS
        } elseif ($data["role"] == "petugas") {
            echo "<script>location='" . BASE_URL . "/petugas/dashboard.php';</script>";
            //JIKA PEMINJAM
        } else {
            echo "<script>location='" . BASE_URL . "/peminjam/dashboard.php';</script>";
        }
//JIKA SEMUANYA SALAH ATAU TIDAK ADA KECOCOKAN
        } else {
        echo "<script>
            alert('Username atau password tidak ditemukan');
            window.location='" . BASE_URL . "/index.php';
        </script>";
         }
         exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=<?= time() ?>">
    <title>Login Page</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-in">
            <form method='post'>
                <h1>Login</h1>
                <span>silahkan isi </span>
                <input type="text" name="username" placeholder="Username">
                <input type="text" name='password'placeholder="Password">
                <button type="submit" name="login">Masuk</button>
            </form>
        </div>
<!-- LOGINN PAGE AKHIR-->
       
       

       
<!-- REGISTER SESI0ON-->
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Sudah Punya akun?</h1>
                    <p>Langsung saja login, masukkan username dan password anda</p>
                    <button class="hidden" id="login">Daftar</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <img src="<?= BASE_URL ?>/img/icon/alat2.png" width="400px">
                    <p>Daftarkan akun anda, untuk melakukan peminjaman dan pengembalian alat</p>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>/js/script.js?v=<?= time() ?>"></script>
</body>

</html>