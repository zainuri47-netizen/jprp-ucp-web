<?php 
include 'config.php'; 
if(isset($_SESSION['ucp_id'])) header("Location: dashboard.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JPRP - Login UCP Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #0f0f0f; color: #e0e0e0; font-family: 'Rajdhani', sans-serif; }
        .card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 10px; }
        .btn-success { background-color: #00ff88; border: none; font-weight: bold; color: #000; }
        .btn-success:hover { background-color: #00cc6e; }
        .text-cyan { color: #00ffff; }
        .form-control { background-color: #262626; border: 1px solid #444; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-cyan">LOGIN <span class="text-white">UCP</span></h2>
                    <p class="text-secondary small">Masuk untuk mengelola karakter Anda</p>
                </div>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username UCP</label>
                        <input type="text" name="ucp_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-success w-100 py-2">MASUK KE PANEL</button>
                </form>

                <div class="mt-4 text-center">
                    <p class="small">Belum punya akun? <a href="index.php" class="text-cyan text-decoration-none">Daftar Akun Baru</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['login'])) {
    $ucp = mysqli_real_escape_string($conn, $_POST['ucp_name']);
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM ucp_accounts WHERE ucp_name = '$ucp'");
    
    if(mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        
        // Verifikasi password Bcrypt
        if(password_verify($pass, $data['password'])) {
            // Cek Banned
            if($data['is_banned'] == 1) {
                echo "<script>alert('Akun UCP Anda telah dibanned dari server!');</script>";
            } else {
                $_SESSION['ucp_id'] = $data['id'];
                $_SESSION['ucp_name'] = $data['ucp_name'];
                header("Location: dashboard.php");
            }
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Akun UCP tidak ditemukan!');</script>";
    }
}
?>

</body>
</html>
