<?php
class Auth {
    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ["status" => false, "pesan" => "Username dan password wajib diisi!"];
        }

        $username_aman = mysqli_real_escape_string($this->koneksi, $username);
        $result = mysqli_query($this->koneksi, "SELECT * FROM users WHERE username = '$username_aman'");

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                return ["status" => true];
            } else {
                return ["status" => false, "pesan" => "Password salah!"];
            }
        }

        return ["status" => false, "pesan" => "Username tidak ditemukan!"];
    }

    public function register($username, $password, $konfirmasi) {
        if (empty($username) || empty($password) || empty($konfirmasi)) {
            return ["status" => false, "pesan" => "Semua field wajib diisi!"];
        }
        if (strlen($password) < 6) {
            return ["status" => false, "pesan" => "Password minimal 6 karakter!"];
        }
        if ($password !== $konfirmasi) {
            return ["status" => false, "pesan" => "Password dan konfirmasi tidak sama!"];
        }

        $username_aman = mysqli_real_escape_string($this->koneksi, $username);
        $cek = mysqli_query($this->koneksi, "SELECT id FROM users WHERE username = '$username_aman'");
        if (mysqli_num_rows($cek) > 0) {
            return ["status" => false, "pesan" => "Username sudah digunakan!"];
        }

        $hash  = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, password) VALUES ('$username_aman', '$hash')";
        if (mysqli_query($this->koneksi, $query)) {
            return ["status" => true, "username" => $username];
        }

        return ["status" => false, "pesan" => "Terjadi kesalahan, coba lagi."];
    }

    public function logout() {
        session_destroy();
    }

    public function cekLogin() {
        return isset($_SESSION['user_id']);
    }
}
?>
