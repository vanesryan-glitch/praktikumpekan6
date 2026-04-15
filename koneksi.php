<?php
class Database {
    private $host     = "localhost";
    private $user     = "root";
    private $password = "";
    private $database = "praktikump6_crud";
    public  $koneksi;

    public function __construct() {
        $this->koneksi = mysqli_connect($this->host, $this->user, $this->password, $this->database);
        if (!$this->koneksi) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
        mysqli_set_charset($this->koneksi, "utf8");
    }

    public function getKoneksi() {
        return $this->koneksi;
    }

    public function __destruct() {
        if ($this->koneksi) {
            mysqli_close($this->koneksi);
        }
    }
}

$db      = new Database();
$koneksi = $db->getKoneksi();
?>
