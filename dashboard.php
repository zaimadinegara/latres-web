<?php
include 'koneksi.php';

$is_logged_in = isset($_SESSION['username']);
$is_admin = false;
if ($is_logged_in && $_SESSION['role'] == 'admin') {
    $is_admin = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Airline Booking</title>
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
                <?php if ($is_logged_in): ?>
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-light" href="index.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    
    <?php
    if (isset($_SESSION['pesan'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['pesan'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['pesan']);
    }
    if (isset($_SESSION['pesan_sukses'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['pesan_sukses'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['pesan_sukses']);
    }
    ?>

    <?php

    if ($is_admin): 
    ?>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Manajemen Penerbangan</h5>
            <a href="tambah.php" class="btn btn-success">Tambah Penerbangan</a>
        </div>
        <div class="card-body">
            <div class="row">
                <?php
                $sql_flights = "SELECT * FROM flights ORDER BY waktu_berangkat ASC";
                $hasil_flights = mysqli_query($koneksi, $sql_flights);
                
                if (mysqli_num_rows($hasil_flights) > 0) {
                    while($f = mysqli_fetch_assoc($hasil_flights)) {
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $f['kode_penerbangan']; ?> - <?php echo $f['maskapai']; ?></h5>
                            <p class="card-text mb-1"><?php echo $f['kota_asal']; ?> &rarr; <?php echo $f['kota_tujuan']; ?></p>
                            <small class="text-muted d-block">Berangkat: <?php echo date('d/m/Y H:i', strtotime($f['waktu_berangkat'])); ?></small>
                            <p class="card-text fw-bold mt-2">Rp <?php echo number_format($f['harga']); ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="edit.php?id=<?php echo $f['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="hapus.php?id=<?php echo $f['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo "<p class='text-center'>Belum ada data penerbangan.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Semua Pemesanan</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID Booking</th>
                            <th>User</th>
                            <th>Penerbangan</th>
                            <th>Penumpang</th>
                            <th>Tgl. Pesan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_bookings = "SELECT b.*, u.username, f.kode_penerbangan 
                                         FROM bookings b
                                         JOIN users u ON b.user_id = u.id
                                         JOIN flights f ON b.flight_id = f.id
                                         ORDER BY b.tanggal_pesan DESC";
                        $hasil_bookings = mysqli_query($koneksi, $sql_bookings);
                        if (mysqli_num_rows($hasil_bookings) > 0) {
                            while($b = mysqli_fetch_assoc($hasil_bookings)) {
                                echo "<tr>";
                                echo "<td>B-" . $b['id'] . "</td>";
                                echo "<td>" . $b['username'] . "</td>";
                                echo "<td>" . $b['kode_penerbangan'] . "</td>";
                                echo "<td>" . $b['nama_penumpang'] . "</td>";
                                echo "<td>" . date('d/m/Y H:i', strtotime($b['tanggal_pesan'])) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Belum ada pemesanan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <?php
    else: 
    ?>

    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Pesan Tiket Pesawat</h5></div>
        <div class="card-body">
            <div class="row">
                <?php
                $sql_flights = "SELECT * FROM flights WHERE waktu_berangkat > NOW() ORDER BY waktu_berangkat ASC";
                $hasil_flights = mysqli_query($koneksi, $sql_flights);
                
                if (mysqli_num_rows($hasil_flights) > 0) {
                    while($f = mysqli_fetch_assoc($hasil_flights)) {
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $f['kode_penerbangan']; ?> - <?php echo $f['maskapai']; ?></h5>
                            <p class="card-text mb-1"><?php echo $f['kota_asal']; ?> &rarr; <?php echo $f['kota_tujuan']; ?></p>
                            <small class="text-muted d-block">Berangkat: <?php echo date('d/m/Y H:i', strtotime($f['waktu_berangkat'])); ?></small>
                            <p class="card-text fw-bold mt-2">Rp <?php echo number_format($f['harga']); ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <a href="booking.php?id=<?php echo $f['id']; ?>" class="btn btn-primary w-100">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
                <?php 
                    } 
                } else {
                    echo "<p class='text-center'>Tidak ada penerbangan yang tersedia.</p>";
                }
                ?>
            </div>
        </div>
    </div>

    <?php if ($is_logged_in): ?>
    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Pemesanan Saya</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Booking</th>
                            <th>Penerbangan</th>
                            <th>Rute</th>
                            <th>Penumpang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $user_id_saya = $_SESSION['user_id'];
                        $sql_saya = "SELECT b.*, f.kode_penerbangan, f.kota_asal, f.kota_tujuan
                                     FROM bookings b
                                     JOIN flights f ON b.flight_id = f.id
                                     WHERE b.user_id = $user_id_saya
                                     ORDER BY b.tanggal_pesan DESC";
                        $hasil_saya = mysqli_query($koneksi, $sql_saya);
                        
                        if (mysqli_num_rows($hasil_saya) > 0) {
                            while($b = mysqli_fetch_assoc($hasil_saya)) {
                                echo "<tr>";
                                echo "<td>B-" . $b['id'] . "</td>";
                                echo "<td>" . $b['kode_penerbangan'] . "</td>";
                                echo "<td>" . $b['kota_asal'] . " &rarr; " . $b['kota_tujuan'] . "</td>";
                                echo "<td>" . $b['nama_penumpang'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>Anda belum memesan tiket.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php endif; ?>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>