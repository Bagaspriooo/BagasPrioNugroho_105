<?php
$host = "localhost";
$user = "root";
$pass = "BUGUUU"; // Ganti dengan password MySQL kamu
$db   = "db_blog";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>