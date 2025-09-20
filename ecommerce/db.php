<?php
session_start();
$host = "sql208.byetcluster.com"; // ganti sesuai hosting
$user = "if0_39925037";          // username database
$pass = "PASSWORD_ANDA";         // password database
$db   = "if0_39925037_shopdb";   // nama database

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
