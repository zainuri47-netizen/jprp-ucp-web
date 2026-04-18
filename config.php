<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = "1234"; // Kosongkan jika default XAMPP
$db_name = "jprp";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
session_start();

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
