<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ucp = mysqli_real_escape_string($conn, $_POST['ucp_name']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT); // Keamanan Tinggi
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Cek apakah UCP sudah ada
    $cek = mysqli_query($conn, "SELECT id FROM ucp_accounts WHERE ucp_name = '$ucp'");
    if(mysqli_num_rows($cek) > 0) die("Nama UCP sudah terdaftar!");

    $sql = "INSERT INTO ucp_accounts (ucp_name, password, email) VALUES ('$ucp', '$pass', '$email')";
    if(mysqli_query($conn, $sql)) {
        echo "Akun UCP Berhasil Dibuat! Silakan Login.";
    }
}
?>
<form method="POST">
    <input type="text" name="ucp_name" placeholder="Nama UCP (Bukan Nama Karakter)" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Daftar UCP</button>
</form>
