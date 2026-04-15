<?php
session_start();
include 'koneksi.php';
include 'Auth.php';
include 'Mahasiswa.php';

$auth = new Auth($koneksi);
if (!$auth->cekLogin()) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $mahasiswaObj = new Mahasiswa($koneksi);
    $mahasiswaObj->hapus($id);
}

header("Location: index.php");
exit;
?>
