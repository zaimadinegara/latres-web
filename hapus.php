<?php
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    $_SESSION['pesan'] = "Akses ditolak!";
    header('Location: dashboard.php'); 
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = $_GET['id'];
$sql = "DELETE FROM flights WHERE id = $id";

if (mysqli_query($koneksi, $sql)) {
    $_SESSION['pesan_sukses'] = "Data penerbangan berhasil dihapus.";
} else {
    $_SESSION['pesan'] = "Gagal menghapus data. Pastikan tidak ada booking terkait data ini.";
}

header('Location: dashboard.php');
exit;
?>