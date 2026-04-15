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

$mahasiswaObj = new Mahasiswa($koneksi);
$id           = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mahasiswa    = $mahasiswaObj->getById($id);

if (!$mahasiswa) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $file  = isset($_FILES['foto']) ? $_FILES['foto'] : null;
    $hasil = $mahasiswaObj->edit(
        $id,
        $_POST['nim'],
        $_POST['nama'],
        $_POST['jurusan'],
        $file,
        $mahasiswa['foto']
    );

    if ($hasil['status']) {
        header("Location: index.php");
        exit;
    } else {
        $error = $hasil['pesan'];
    }
}

$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Smart Noted</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <a href="index.php" class="logo">
        <i class="ri-graduation-cap-line"></i>
        <span class="logo-text">Smart Noted</span>
    </a>
    <ul class="navbar">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#data">Data Mahasiswa</a></li>
    </ul>
    <div class="main">
        <span class="user"><i class="ri-user-3-fill"></i> <?= $username ?></span>
        <a href="logout.php" class="logout-btn"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>
</nav>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-section-inner">

        <div class="section-header">
            <span class="section-tag"> Edit Data</span>
            <h1 class="section-title">Edit Data Mahasiswa</h1>
            <p class="section-sub">Perbarui informasi mahasiswa yang sudah terdaftar dalam sistem.</p>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <h3><i class="ri-edit-2-line"></i> Form Edit Mahasiswa</h3>
                <a href="index.php" class="btn-back-link"><i class="ri-arrow-left-line"></i> Kembali</a>
            </div>

            <?php if ($error): ?>
            <div class="alert-error">
                <i class="ri-error-warning-line"></i> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>NIM <span class="req">*</span></label>
                        <div class="input-group">
                            <i class="ri-id-card-line"></i>
                            <input type="text" name="nim"
                                   value="<?= htmlspecialchars(isset($_POST['nim']) ? $_POST['nim'] : $mahasiswa['nim']) ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap <span class="req">*</span></label>
                        <div class="input-group">
                            <i class="ri-user-3-line"></i>
                            <input type="text" name="nama"
                                   value="<?= htmlspecialchars(isset($_POST['nama']) ? $_POST['nama'] : $mahasiswa['nama']) ?>">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jurusan <span class="req">*</span></label>
                    <div class="input-group">
                        <i class="ri-book-open-line"></i>
                        <input type="text" name="jurusan"
                               value="<?= htmlspecialchars(isset($_POST['jurusan']) ? $_POST['jurusan'] : $mahasiswa['jurusan']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Mahasiswa <span style="color:#888;font-weight:400;">(Kosongkan jika tidak ingin mengubah)</span></label>

                    <?php if (!empty($mahasiswa['foto'])): ?>
                    <div class="current-foto">
                        <img src="uploads/<?= htmlspecialchars($mahasiswa['foto']) ?>" alt="Foto <?= htmlspecialchars($mahasiswa['nama']) ?>">
                        <p><i class="ri-image-line"></i> Foto saat ini: <strong><?= htmlspecialchars($mahasiswa['foto']) ?></strong></p>
                    </div>
                    <?php endif; ?>

                    <div class="upload-area">
                        <i class="ri-image-add-line"></i>
                        <p>Klik untuk ganti foto atau drag &amp; drop di sini</p>
                        <span>JPG, JPEG, PNG, GIF — Maks. 2MB</span>
                        <input type="file" name="foto" id="foto" accept="image/*">
                    </div>
                    <div class="upload-preview" id="previewWrap" style="display:none;">
                        <img id="previewImg" src="" alt="Preview Foto Baru">
                        <button type="button" class="remove-preview" onclick="removePreview()">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit btn-update">
                        <i class="ri-refresh-line"></i> Simpan
                    </button>
                    <a href="index.php" class="btn-cancel">
                        <i class="ri-close-line"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-bottom">
        <p>&copy; 2025 Smart Noted.</p>
    </div>
</footer>

<script>
document.getElementById('foto').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewWrap').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function removePreview() {
    document.getElementById('foto').value = '';
    document.getElementById('previewImg').src = '';
    document.getElementById('previewWrap').style.display = 'none';
}
</script>

</body>
</html>
