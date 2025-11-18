<?php
include 'koneksi.php';

if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $hasil = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($hasil) == 1) {
        $user = mysqli_fetch_assoc($hasil);
        
        if ($password == $user['password']) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['pesan'] = "Password salah!";
        }
    } else {
        $_SESSION['pesan'] = "Username tidak ditemukan!";
    }
    
    header('Location: index.php'); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Airline System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-box { background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,.1); width: 400px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h3 class="text-center mb-4">LOGIN</h3>
        
        <?php

        if (isset($_SESSION['pesan'])) {
            echo '<div class="alert alert-danger" role="alert">' . $_SESSION['pesan'] . '</div>';
            unset($_SESSION['pesan']); 
        }

        if (isset($_SESSION['pesan_sukses'])) { 
            echo '<div class="alert alert-success" role="alert">' . $_SESSION['pesan_sukses'] . '</div>';
            unset($_SESSION['pesan_sukses']);
        }
        ?>
        
        <form action="index.php" method="POST">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            <p class="mt-3 text-center">
                Belum punya akun? <a href="register.php">Register di sini</a>
            </p>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>