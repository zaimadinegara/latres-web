<?php
session_start(); 
session_unset();
session_destroy();

session_start();
$_SESSION['pesan_sukses'] = "Anda berhasil logout.";
header('Location: index.php');
exit;
?>