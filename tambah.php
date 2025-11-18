<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    $_SESSION['pesan'] = "Akses ditolak! Anda bukan Admin."; 
    header('Location: dashboard.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_penerbangan'];
    $maskapai = $_POST['maskapai'];
    $asal = $_POST['kota_asal'];
    $tujuan = $_POST['kota_tujuan'];
    $berangkat = $_POST['waktu_berangkat'];
    $tiba = $_POST['waktu_tiba'];
    $kursi = $_POST['total_kursi'];
    $harga = $_POST['harga'];

    $sql = "INSERT INTO flights (kode_penerbangan, maskapai, kota_asal, kota_tujuan, waktu_berangkat, waktu_tiba, total_kursi, harga)
            VALUES ('$kode', '$maskapai', '$asal', '$tujuan', '$berangkat', '$tiba', $kursi, $harga)";
    
    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['pesan_sukses'] = "Penerbangan baru berhasil ditambahkan!";
    } else {
        $_SESSION['pesan'] = "Error: " . mysqli_error($koneksi);
    }
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerbangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Airline Booking System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="navbar-text text-white me-3">
                        Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Tambah Penerbangan Baru</h5>
                </div>
                <div class="card-body">
                    <form action="tambah.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Penerbangan</label>
                            <input type="text" class="form-control" name="kode_penerbangan" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Maskapai</label>
                            <input type="text" class="form-control" name="maskapai" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Asal</label>
                                <input type="text" class="form-control" name="kota_asal" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kota Tujuan</label>
                                <input type="text" class="form-control" name="kota_tujuan" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Waktu Berangkat</label>
                                <input type="datetime-local" class="form-control" name="waktu_berangkat" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Waktu Tiba</label>
                                <input type="datetime-local" class="form-control" name="waktu_tiba" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Total Kursi</label>
                                <input type="number" class="form-control" name="total_kursi" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga (Rp)</label>
                                <input type="number" class="form-control" name="harga" required>
                            </div>
                        </div>
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>