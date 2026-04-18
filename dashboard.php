<?php 
include 'config.php';
if(!isset($_SESSION['ucp_id'])) header("Location: login.php");
$ucp_id = $_SESSION['ucp_id'];

// --- LOGIKA PEMBUATAN KARAKTER ---
if(isset($_POST['create_char'])) {
    $cname = mysqli_real_escape_string($conn, $_POST['char_name']);
    $gender = (int)$_POST['gender'];
    $skin = (int)$_POST['skin'];
    
    // Ubah format HTML Date (YYYY-MM-DD) menjadi format Pawn (DD/MM/YYYY)
    $raw_date = $_POST['birthdate'];
    $birthdate = date("d/m/Y", strtotime($raw_date)); 
    
    if(strpos($cname, '_') === false) {
        echo "<script>alert('Gunakan format Nama_Belakang!'); window.location='dashboard.php';</script>";
        exit;
    }
    
    $check_count = mysqli_query($conn, "SELECT id FROM users WHERE ucp_id='$ucp_id'");
    if(mysqli_num_rows($check_count) >= 3) {
        echo "<script>alert('Maksimal 3 karakter!'); window.location='dashboard.php';</script>";
    } else {
        // Masukkan data termasuk spawn bawaan JPRP (Terminal/Bandara)
        $spawn_x = 1682.6084;
        $spawn_y = -2327.8940;
        $spawn_z = 13.5469;
        $spawn_a = 3.4335;

        $query = "INSERT INTO users (ucp_id, name, gender, birthdate, skin, money, level, health, posx, posy, posz, angle) 
                  VALUES ('$ucp_id', '$cname', $gender, '$birthdate', $skin, 5000, 1, 100.0, $spawn_x, $spawn_y, $spawn_z, $spawn_a)";
        
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Karakter berhasil dibuat!'); window.location='dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>JPRP - Dashboard UCP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f0f0f; color: #e0e0e0; }
        .card { background-color: #1a1a1a; border: 1px solid #333; }
        .skin-option { cursor: pointer; text-align: center; transition: 0.2s; }
        .skin-option:hover { transform: scale(1.1); }
        .skin-img { border: 2px solid transparent; border-radius: 8px; background: #262626; padding: 5px; }
        input[type="radio"]:checked + .skin-img { border-color: #00ffff; background: #004444; }
        .form-control, .form-select { background-color: #262626; border: 1px solid #444; color: white; }
        .form-control:focus, .form-select:focus { background-color: #2d2d2d; color: white; border-color: #00ffff; box-shadow: none; }
        ::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark border-bottom border-secondary px-4">
    <span class="navbar-brand fw-bold text-info">JPRP UCP</span>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">
    <h4 class="mb-4">Panel Utama, <span class="text-info"><?php echo $_SESSION['ucp_name']; ?></span></h4>
    <div class="row">
        
        <div class="col-md-7 mb-4">
            <div class="card p-3 h-100">
                <h5 class="border-bottom border-secondary pb-2 mb-3">Daftar Karakter</h5>
                <div class="row">
                    <?php
                    $chars = mysqli_query($conn, "SELECT * FROM users WHERE ucp_id='$ucp_id'");
                    if(mysqli_num_rows($chars) == 0) {
                        echo '<p class="text-secondary">Anda belum memiliki karakter.</p>';
                    }
                    while($c = mysqli_fetch_assoc($chars)) {
                    ?>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex bg-dark p-2 rounded border border-secondary align-items-center">
                                <img src="https://assets.open.mp/assets/images/skins/<?php echo $c['skin']; ?>.png" width="45" alt="Skin" class="me-3 bg-secondary rounded">
                                <div>
                                    <h6 class="mb-1 text-info fw-bold"><?php echo str_replace('_', ' ', $c['name']); ?></h6>
                                    <small class="text-muted">Level <?php echo $c['level']; ?> | $<?php echo number_format($c['money']); ?></small>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card p-3 border-info">
                <h6 class="text-info border-bottom border-secondary pb-2 mb-3">Formulir Karakter Baru</h6>
                <form method="POST">
                    <div class="mb-2">
                        <label class="small text-muted">Nama Karakter</label>
                        <input type="text" name="char_name" class="form-control form-control-sm" placeholder="Nama_Belakang" required>
                    </div>
                    
                    <div class="mb-2">
                        <label class="small text-muted">Tanggal Lahir</label>
                        <input type="date" name="birthdate" class="form-control form-control-sm" required>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted">Jenis Kelamin</label>
                        <select name="gender" id="genderSelect" class="form-select form-select-sm" required>
                            <option value="" disabled selected>Pilih...</option>
                            <option value="1">Laki-laki</option>
                            <option value="2">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small text-muted d-block">Pilihan Skin</label>
                        <div id="skinContainer" class="d-flex flex-wrap gap-2 mt-2">
                            <span class="text-secondary small">Pilih jenis kelamin terlebih dahulu.</span>
                        </div>
                    </div>

                    <button type="submit" name="create_char" class="btn btn-info w-100 fw-bold">CIPTAKAN KARAKTER</button>
                </form>
            </div>
        </div>
        
    </div>
</div>

<script>
    // Sinkronisasi Array Skin dari Script Pawn JPRP
    const maleSkins = [2, 7, 14, 15, 18, 21, 22, 23, 26, 29];
    const femaleSkins = [9, 11, 12, 13, 31, 39, 40, 41, 55, 56];

    document.getElementById('genderSelect').addEventListener('change', function() {
        const gender = this.value;
        const container = document.getElementById('skinContainer');
        container.innerHTML = ''; // Bersihkan container

        let skins = (gender == '1') ? maleSkins : femaleSkins;

        skins.forEach(skin => {
            // Mengambil gambar transparan HD dari library open.mp
            container.innerHTML += `
                <label class="skin-option">
                    <input type="radio" name="skin" value="${skin}" required style="display:none;">
                    <img src="https://assets.open.mp/assets/images/skins/${skin}.png" width="50" class="skin-img">
                    <div class="small mt-1 text-muted">ID: ${skin}</div>
                </label>
            `;
        });
    });
</script>

</body>
</html>
