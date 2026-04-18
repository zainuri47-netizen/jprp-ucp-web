<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Cek Format Nama (Harus ada Underscore _)
    if (strpos($username, '_') === false) {
        die("<script>alert('Format nama salah! Gunakan Nama_Belakang.'); window.location='index.php';</script>");
    }

    // 2. Cek Password Sama
    if ($password !== $confirm) {
        die("<script>alert('Password tidak cocok!'); window.location='index.php';</script>");
    }

    // 3. Cek apakah Username sudah terdaftar
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE name = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        die("<script>alert('Nama ini sudah digunakan!'); window.location='index.php';</script>");
    }

    // 4. Enkripsi MD5 (Sesuai dengan kode Pawn kamu)
    $hashed_pass = md5($password);

    // 5. Simpan ke Database
    // Nilai default seperti money=5000, level=1 bisa diatur di sini atau di DB
    $sql = "INSERT INTO users (name, password, money, level, health) VALUES ('$username', '$hashed_pass', 5000, 1, 100.0)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pendaftaran Berhasil! Silakan Login di Server.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
