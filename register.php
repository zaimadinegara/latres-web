<?php
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $user = $_POST['username'];
    $pass1 = $_POST['password'];
    $pass2 = $_POST['konfirmasi_password'];

    if ($pass1 != $pass2) {
        $_SESSION['pesan'] = "Konfirmasi password tidak cocok!";
        header('Location: register.php');
        exit;
    }

    $sql_cek = "SELECT id FROM users WHERE username = '$user'";
    $hasil_cek = mysqli_query($koneksi, $sql_cek);
    
    if (mysqli_num_rows($hasil_cek) > 0) {
        $_SESSION['pesan'] = "Username '$user' sudah terdaftar!";
        header('Location: register.php');
        exit;
    }

    $pass_plain = $pass1;
    $role = 'user';

    $sql_insert = "INSERT INTO users (nama_lengkap, username, password, role) 
                   VALUES ('$nama', '$user', '$pass_plain', '$role')";
    
    if (mysqli_query($koneksi, $sql_insert)) {
        $_SESSION['pesan_sukses'] = "Registrasi berhasil! Silakan login.";
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Terjadi error: " . mysqli_error($koneksi);
        header('Location: register.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; padding: 2rem 0; }
        .reg-box { background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 450px; }
    </style>
</head>
<body>
    <div class="reg-box">
        <h3 class="text-center mb-4">REGISTER</h3>
        
        <?php
        if (isset($_SESSION['pesan'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['pesan'] . '</div>';
            unset($_SESSION['pesan']);
        }
        ?>
        
        <form action="register.php" method="POST">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required>
                <label for="nama_lengkap">Nama Lengkap</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" placeholder="Konfirmasi Password" required>
                <label for="konfirmasi_password">Konfirmasi Password</label>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
            <p class="mt-3 text-center">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </p>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>