<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "program_rental";

// Buat koneksi
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>