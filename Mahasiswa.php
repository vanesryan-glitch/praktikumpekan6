<?php
class Mahasiswa {
    private $koneksi;
    private $uploadDir = "uploads/";
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    private $maxSize = 2097152; // 2MB

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function getAll() {
        return mysqli_query($this->koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
    }

    public function getById($id) {
        $id = (int)$id;
        $result = mysqli_query($this->koneksi, "SELECT * FROM mahasiswa WHERE id = $id");
        return mysqli_num_rows($result) > 0 ? mysqli_fetch_assoc($result) : null;
    }

    public function countAll() {
        $result = mysqli_query($this->koneksi, "SELECT COUNT(*) as total FROM mahasiswa");
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    public function countJurusan() {
        $result = mysqli_query($this->koneksi, "SELECT COUNT(DISTINCT jurusan) as total FROM mahasiswa");
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    public function tambah($nim, $nama, $jurusan, $file = null) {
        if (empty($nim) || empty($nama) || empty($jurusan)) {
            return ["status" => false, "pesan" => "Semua field wajib diisi!"];
        }

        $nim_aman     = mysqli_real_escape_string($this->koneksi, trim($nim));
        $nama_aman    = mysqli_real_escape_string($this->koneksi, trim($nama));
        $jurusan_aman = mysqli_real_escape_string($this->koneksi, trim($jurusan));

        $cek = mysqli_query($this->koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nim_aman'");
        if (mysqli_num_rows($cek) > 0) {
            return ["status" => false, "pesan" => "NIM sudah terdaftar!"];
        }

        $fotoResult = $this->uploadFoto($file);
        if ($fotoResult['status'] === 'error') {
            return ["status" => false, "pesan" => $fotoResult['pesan']];
        }
        $foto_aman = mysqli_real_escape_string($this->koneksi, $fotoResult['nama']);

        $query = "INSERT INTO mahasiswa (nim, nama, jurusan, foto) VALUES ('$nim_aman', '$nama_aman', '$jurusan_aman', '$foto_aman')";
        if (mysqli_query($this->koneksi, $query)) {
            return ["status" => true];
        }

        return ["status" => false, "pesan" => "Gagal menyimpan data, coba lagi."];
    }

    public function edit($id, $nim, $nama, $jurusan, $file = null, $fotoLama = '') {
        $id = (int)$id;
        if (empty($nim) || empty($nama) || empty($jurusan)) {
            return ["status" => false, "pesan" => "Semua field wajib diisi!"];
        }

        $nim_aman     = mysqli_real_escape_string($this->koneksi, trim($nim));
        $nama_aman    = mysqli_real_escape_string($this->koneksi, trim($nama));
        $jurusan_aman = mysqli_real_escape_string($this->koneksi, trim($jurusan));

        $cek = mysqli_query($this->koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nim_aman' AND id != $id");
        if (mysqli_num_rows($cek) > 0) {
            return ["status" => false, "pesan" => "NIM sudah digunakan mahasiswa lain!"];
        }

        $foto_nama = $fotoLama;
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $fotoResult = $this->uploadFoto($file);
            if ($fotoResult['status'] === 'error') {
                return ["status" => false, "pesan" => $fotoResult['pesan']];
            }
            // Hapus foto lama
            if (!empty($fotoLama) && file_exists($this->uploadDir . $fotoLama)) {
                unlink($this->uploadDir . $fotoLama);
            }
            $foto_nama = $fotoResult['nama'];
        }

        $foto_aman = mysqli_real_escape_string($this->koneksi, $foto_nama);
        $query = "UPDATE mahasiswa SET nim='$nim_aman', nama='$nama_aman', jurusan='$jurusan_aman', foto='$foto_aman' WHERE id=$id";
        if (mysqli_query($this->koneksi, $query)) {
            return ["status" => true];
        }

        return ["status" => false, "pesan" => "Gagal mengupdate data, coba lagi."];
    }

    public function hapus($id) {
        $id = (int)$id;
        $cek = mysqli_query($this->koneksi, "SELECT id, foto FROM mahasiswa WHERE id = $id");
        if (mysqli_num_rows($cek) > 0) {
            $row = mysqli_fetch_assoc($cek);
            if (!empty($row['foto'])) {
                $fotoPath = $this->uploadDir . $row['foto'];
                if (file_exists($fotoPath)) {
                    unlink($fotoPath);
                }
            }
            mysqli_query($this->koneksi, "DELETE FROM mahasiswa WHERE id = $id");
            return true;
        }
        return false;
    }

    private function uploadFoto($file) {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return ["status" => "skip", "nama" => ""];
        }

        $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (getimagesize($file['tmp_name']) === false) {
            return ["status" => "error", "pesan" => "File yang diunggah bukan gambar!"];
        }
        if (!in_array($imageFileType, $this->allowedTypes)) {
            return ["status" => "error", "pesan" => "Format file tidak diizinkan! Gunakan JPG, JPEG, PNG, atau GIF."];
        }
        if ($file['size'] > $this->maxSize) {
            return ["status" => "error", "pesan" => "Ukuran file maksimal 2MB!"];
        }

        $files = glob($this->uploadDir . "*.*");
        $highestNumber = 0;
        foreach ($files as $f) {
            $filename = pathinfo($f, PATHINFO_FILENAME);
            if (is_numeric($filename) && (int)$filename > $highestNumber) {
                $highestNumber = (int)$filename;
            }
        }
        $newFileName = ($highestNumber + 1) . "." . $imageFileType;
        $targetFile  = $this->uploadDir . $newFileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return ["status" => "ok", "nama" => $newFileName];
        }

        return ["status" => "error", "pesan" => "Gagal mengunggah foto, coba lagi."];
    }
}
?>
