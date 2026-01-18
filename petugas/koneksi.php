<?php

$host         = "localhost";
$username     = "root";
$password     = '';
$dbname       = 'ukk_peminjaman_alat';


    session_start();
  $koneksi = mysqli_connect($host, $username, $password, $dbname);

?>