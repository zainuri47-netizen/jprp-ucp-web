<?php 
include 'config.php'; 
// Jika sudah login, lempar ke dashboard
if(isset($_SESSION['ucp_id'])) header("Location: dashboard.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JPRP - Register Akun UCP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0f0f0f; color: #e0e0e0; font-family: 'Rajdhani', sans-serif; }
        .card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 10px; box-shadow: 0 0 20px rgba(0,255,255,0.1); }
        .btn-primary { background-color: #0088ff; border: none; font-weight: bold; }
        .btn-primary:hover { background-color: #0055ff; }
        .text-cyan { color: #00ffff; }
        .form-control { background-color: #262626; border: 1px solid #444; color: white; }
        .form-control:focus { background-color: #2d2d2d; color: white; border-color: #00ffff; box-shadow: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-5">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">JEMBER <span class="text-cyan">PRIDE</span></h2>
                    <p class="text-secondary">Pendaftaran Akun UCP (User Control Panel)</p>
                </div>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username UCP</label>
                        <input type="text" name="ucp_name" class="form-control" placeholder="Contoh: Kenjie77" required>
                        <div class="form-text text-muted">Gunakan nama akun tunggal, bukan nama karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-primary w-100 py-2">DAFTAR SEKARANG</button>
                </form>

                <div class="mt-4 text-center">
                    <p class="small">Sudah punya akun? <a href="login.php" class="text-cyan text-decoration-none">Login ke Panel</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['register'])) {
    $ucp = mysqli_real_escape_string($conn, $_POST['ucp_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Validasi username tidak boleh mengandung spasi
    if (preg_match('/\s/', $ucp)) {
        echo "<script>alert('Username UCP tidak boleh mengandung spasi!');</script>";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM ucp_accounts WHERE ucp_name='$ucp'");
        if(mysqli_num_rows($check) > 0) {
            echo "<script>alert('Nama UCP sudah terdaftar!');</script>";
        } else {
            $query = "INSERT INTO ucp_accounts (ucp_name, password, email) VALUES ('$ucp', '$pass', '$email')";
            if(mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
            }
        }
    }
}
?>

</body>
</html>
