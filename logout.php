<?php
session_start();
include 'koneksi.php';
include 'Auth.php';

$auth = new Auth($koneksi);
$auth->logout();

header("Location: login.php");
exit;
?>
