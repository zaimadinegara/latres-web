<?php
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['pesan'] = "Anda harus login untuk memesan tiket!"; 
    header('Location: index.php'); 
    exit;
}

if ($_SESSION['role'] == 'admin') {
    $_SESSION['pesan'] = "Admin tidak bisa memesan tiket.";
    header('Location: dashboard.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}
$flight_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

if (isset($_POST['konfirmasi'])) {
    $nama_penumpang = $_POST['nama_penumpang'];
    $no_ktp = $_POST['nomor_ktp'];

    $sql = "INSERT INTO bookings (user_id, flight_id, nama_penumpang, nomor_ktp)
            VALUES ($user_id, $flight_id, '$nama_penumpang', '$no_ktp')";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['pesan_sukses'] = "Pemesanan tiket berhasil!";
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Error: " . mysqli_error($koneksi);
        header('Location: booking.php?id=' . $flight_id);
        exit;
    }
}

$sql_get = "SELECT * FROM flights WHERE id = $flight_id";
$hasil_get = mysqli_query($koneksi, $sql_get);
if (mysqli_num_rows($hasil_get) == 0) {
    header('Location: dashboard.php');
    exit;
}
$flight = mysqli_fetch_assoc($hasil_get);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Tiket</title>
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
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Konfirmasi Pemesanan</h5>
                </div>
                <div class="card-body">
                    <h6 class="text-primary">Detail Penerbangan</h6>
                    <h5><?php echo $flight['kode_penerbangan']; ?> - <?php echo $flight['maskapai']; ?></h5>
                    <p class="mb-1"><?php echo $flight['kota_asal']; ?> &rarr; <?php echo $flight['kota_tujuan']; ?></p>
                    <small class="text-muted d-block">Berangkat: <?php echo date('d/m/Y H:i', strtotime($flight['waktu_berangkat'])); ?></small>
                    <h4 class="text-danger mt-2">Rp <?php echo number_format($flight['harga']); ?></h4>
                    <hr>
                    
                    <h6 class="text-primary mt-4">Data Penumpang</h6>
                    <form action="booking.php?id=<?php echo $flight_id; ?>" method="POST">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nama_penumpang" name="nama_penumpang" placeholder="Nama Penumpang" required>
                            <label for="nama_penumpang">Nama Penumpang</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nomor_ktp" name="nomor_ktp" placeholder="Nomor KTP/Paspor" required>
                            <label for="nomor_ktp">Nomor KTP/Paspor</label>
                        </div>
                        <button type="submit" name="konfirmasi" class="btn btn-success w-100">Konfirmasi Pesan</button>
                        <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>