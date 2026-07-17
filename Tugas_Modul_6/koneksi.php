<?php
// koneksi.php
// File koneksi ke database db_toko

$host    = "localhost";
$user    = "root";      // sesuaikan dengan username MySQL Anda
$pass    = "";           // sesuaikan dengan password MySQL Anda
$dbname  = "db_toko";

$koneksi = mysqli_connect($host, $user, $pass, $dbname);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>