<?php
class Database {
    // Properti untuk menyimpan kredensial database
    private $host = "localhost";
    private $username = "root";
    private $password = ""; // Sesuaikan jika database kamu menggunakan password
    private $database = "bioskop";
    public $koneksi;

    // Constructor untuk menginisialisasi koneksi secara otomatis saat objek dibuat
    public function __construct() {
        // Membuat koneksi menggunakan ekstensi MySQLi dengan gaya OOP
        $this->koneksi = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Memeriksa apakah koneksi berhasil atau gagal
        if ($this->koneksi->connect_error) {
            die("Koneksi ke database gagal: " . $this->koneksi->connect_error);
        } else {
            // Notifikasi sukses yang kamu minta
            echo "Notifikasi: Koneksi ke basis data 'bioskop' berhasil terhubung!";
        }
    }
}

// Membuat objek dari class Database untuk mengeksekusi koneksi
$db = new Database();
?>