<?php

session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "airline_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>