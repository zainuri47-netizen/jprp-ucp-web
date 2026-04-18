<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>JPRP - Register UCP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <div class="card bg-secondary p-4 mx-auto" style="max-width: 400px;">
        <h3 class="text-center">Daftar Akun UCP</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Nama UCP</label>
                <input type="text" name="ucp_name" class="form-control" placeholder="Contoh: Kenjie01" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Daftar Sekarang</button>
        </form>
    </div>
</div>
<?php
if(isset($_POST['register'])) {
    $ucp = mysqli_real_escape_string($conn, $_POST['ucp_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = mysqli_query($conn, "SELECT id FROM ucp_accounts WHERE ucp_name='$ucp'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Nama UCP sudah dipakai!');</script>";
    } else {
        mysqli_query($conn, "INSERT INTO ucp_accounts (ucp_name, password, email) VALUES ('$ucp', '$pass', '$email')");
        echo "<script>alert('Berhasil! Silakan login.'); window.location='login.php';</script>";
    }
}
?>
</body>
</html>
