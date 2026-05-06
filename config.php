<?php
$host = "localhost";
$user = "root"; // sesuaikan dengan user dbeaver Anda
$pass = "";     // sesuaikan password
$db   = "health";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>