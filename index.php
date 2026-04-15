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

$mahasiswaObj  = new Mahasiswa($koneksi);
$result        = $mahasiswaObj->getAll();
$total_mhs     = $mahasiswaObj->countAll();
$total_jurusan = $mahasiswaObj->countJurusan();

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Noted</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav>
    <a href="index.php" class="logo">
        <i class="ri-graduation-cap-line"></i>
        <span class="logo-text">Smart Noted</span>
    </a>
    <ul class="navbar">
        <li><a href="#home" class="active">Home</a></li>
        <li><a href="#data">Data Mahasiswa</a></li>
    </ul>
    <div class="main">
        <span class="user">
            <i class="ri-user-3-fill"></i>
            <?= $username ?>
        </span>
        <a href="logout.php" class="logout-btn">
            <i class="ri-logout-box-r-line"></i> Logout
        </a>
    </div>
</nav>

<!-- ===== HERO SECTION ===== -->
<section class="hero" id="home">
    <div class="hero-bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    <main class="content">
        <div class="hero-icon-wrap">
            <i class="ri-graduation-cap-fill"></i>
        </div>
        <div class="text-box">
            <span class="badge">✦ Sistem Manajemen Akademik</span>
            <h1>Smart <span class="highlight">Noted</span></h1>
            <p>
                Smart Note adalah platform yang dirancang untuk memudahkan pengelolaan catatan, tugas, serta jadwal belajar. 
                    Dengan tampilan yang bersih dan fitur pengingat otomatis, kamu dapat memantau kemajuan belajar, mengatur 
                    aktivitas harian, hingga menyimpan materi penting — semua dalam satu dashboard terintegrasi.
            </p>
            <div class="cta-group">
                <a href="#data" class="cta">Lihat Data</a>
                <a href="tambah.php" class="cta-outline">+ Tambah Mahasiswa</a>
            </div>
        </div>
    </main>
</section>

<!-- ===== STATS BAR ===== -->
<div class="stats-bar">
    <div class="stat-item">
        <span class="stat-number"><?= $total_mhs ?></span>
        <span class="stat-label">Total Mahasiswa</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
        <span class="stat-number"><?= $total_jurusan ?></span>
        <span class="stat-label">Jurusan Terdaftar</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
        <span class="stat-number">CRUD</span>
        <span class="stat-label">Fitur Lengkap</span>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item">
        <span class="stat-number">100%</span>
        <span class="stat-label">Data Terkelola</span>
    </div>
</div>

<!-- ===== FITUR SECTION ===== -->
<section class="page">
    <div class="section-header">
        <span class="section-tag">Fitur Unggulan</span>
        <h1 class="section-title">Kelola Data Mahasiswa dengan Mudah dan Efisien</h1>
        <p class="section-sub">Semua operasi CRUD tersedia dalam satu dashboard terintegrasi.</p>
    </div>
    <div class="features">
        <div class="item">
            <div class="item-icon"><i class="ri-add-circle-line"></i></div>
            <h2>Tambah Data (Create)</h2>
            <p>Daftarkan mahasiswa baru dengan mengisi NIM, nama lengkap, jurusan, dan foto secara mudah melalui form yang tersedia.</p>
            <a href="tambah.php" class="item-btn"><i class="ri-add-line"></i> Tambah Mahasiswa</a>
        </div>
        <div class="item">
            <div class="item-icon"><i class="ri-table-line"></i></div>
            <h2>Lihat Data (Read)</h2>
            <p>Tampilkan seluruh data mahasiswa yang terdaftar dalam tabel yang rapi, terurut, dan mudah dibaca.</p>
            <a href="#data" class="item-btn"><i class="ri-eye-line"></i> Lihat Data</a>
        </div>
        <div class="item">
            <div class="item-icon"><i class="ri-edit-line"></i></div>
            <h2>Edit Data (Update)</h2>
            <p>Perbarui informasi mahasiswa kapan saja jika terdapat perubahan data NIM, nama, jurusan, atau foto.</p>
            <a href="#data" class="item-btn"><i class="ri-edit-2-line"></i> Edit Data</a>
        </div>
        <div class="item">
            <div class="item-icon"><i class="ri-delete-bin-line"></i></div>
            <h2>Hapus Data (Delete)</h2>
            <p>Hapus data mahasiswa yang sudah tidak relevan dari sistem dengan konfirmasi terlebih dahulu.</p>
            <a href="#data" class="item-btn"><i class="ri-delete-bin-6-line"></i> Kelola Data</a>
        </div>
    </div>
</section>

<!-- ===== TABEL DATA MAHASISWA ===== -->
<section class="data-section" id="data">
    <div class="section-header">
        <span class="section-tag">📋 Data Mahasiswa</span>
        <h1 class="section-title">Daftar Seluruh Mahasiswa</h1>
        <p class="section-sub">Kelola data mahasiswa yang terdaftar dalam sistem.</p>
    </div>

    <div class="table-card">
        <div class="table-card-header">
            <h3><i class="ri-table-2"></i> Tabel Mahasiswa</h3>
            <a href="tambah.php" class="btn-tambah">
                <i class="ri-add-line"></i> Tambah Mahasiswa
            </a>
        </div>

        <div class="table-wrap">
            <?php if ($total_mhs > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <?php if (!empty($row['foto'])): ?>
                                <img src="uploads/<?= htmlspecialchars($row['foto']) ?>"
                                     alt="Foto <?= htmlspecialchars($row['nama']) ?>"
                                     class="foto-thumb">
                            <?php else: ?>
                                <div class="foto-placeholder">
                                    <i class="ri-user-3-line"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($row['nim']) ?></strong></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><span class="jurusan-badge"><?= htmlspecialchars($row['jurusan']) ?></span></td>
                        <td>
                            <div class="aksi-group">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">
                                    <i class="ri-edit-2-line"></i> Edit
                                </a>
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-hapus"
                                   onclick="return confirm('Yakin hapus data <?= htmlspecialchars($row['nama']) ?>?')">
                                    <i class="ri-delete-bin-6-line"></i> Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="ri-file-list-3-line"></i>
                <p>Belum ada data mahasiswa. <a href="tambah.php">Tambah sekarang!</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <div class="footer-brand">
                <i class="ri-graduation-cap-line"></i>
                <h3>Smart Noted</h3>
            </div>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Minima, at!.</p>
            <div class="footer-socials">
                <a href="#"><i class="ri-instagram-line"></i></a>
                <a href="#"><i class="ri-twitter-x-line"></i></a>
                <a href="#"><i class="ri-github-line"></i></a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Menu</h4>
            <ul>
                <li><a href="#home"><i class="ri-arrow-right-s-line"></i> Home</a></li>
                <li><a href="#data"><i class="ri-arrow-right-s-line"></i> Data Mahasiswa</a></li>
                <li><a href="tambah.php"><i class="ri-arrow-right-s-line"></i> Tambah Data</a></li>
                <li><a href="logout.php"><i class="ri-arrow-right-s-line"></i> Logout</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Info</h4>
            <ul>
                <li><i class="ri-mail-line"></i> Smartnoted@mahasiswa.ac.id</li>
                <li><i class="ri-phone-line"></i> +62 851 0000 0000</li>
                <li><i class="ri-map-pin-line"></i> Bandung, Indonesia</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2025 Smart Noted.</p>
    </div>
</footer>

<script src="style.js"></script>
</body>
</html>
