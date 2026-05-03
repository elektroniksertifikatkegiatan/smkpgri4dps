<?php
/**
 * LOKASI FILE: smkpgri4_dps/config/database.php
 * FUNGSI: Menangani koneksi ke database MySQL menggunakan PDO secara aman.
 */

// 1. Konfigurasi Kredensial Database
// WAJIB DIGANTI: Sesuaikan dengan detail database yang Anda buat di cPanel
define('DB_HOST', 'localhost');         // Biasanya tetap 'localhost' di cPanel
define('DB_USER', 'smkx7733_smkpgri4dps');  // Contoh: 'smkpgri4_userdb'
define('DB_PASS', 'P6)!5H1OxBa~u5mz');  // Password yang dibuat saat menambah user ke database
define('DB_NAME', 'smkx7733_smkpgri4dps');      // Contoh: 'smkpgri4_website'

// 2. Set Timezone menyesuaikan lokasi Denpasar, Bali (WITA)
date_default_timezone_set('Asia/Makassar');

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    
    private $dbh; // Database Handler
    private $error;

    public function __construct() {
        // Set DSN (Data Source Name) dengan charset utf8mb4 agar mendukung semua karakter & emoji
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname . ';charset=utf8mb4';

        // 3. Optimasi opsi PDO untuk keamanan dan performa (Hardening)
        $options = array(
            // Menjaga koneksi tetap hidup (persistent) untuk menghemat resource server
            PDO::ATTR_PERSISTENT => true, 
            
            // Mengubah error menjadi Exception agar mudah di-debug tapi aman dari layar publik
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
            
            // Fetch data sebagai array asosiatif secara default agar lebih bersih
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
            
            // WAJIB FALSE: Memastikan MySQL Database engine yang melakukan prepare statement, 
            // bukan PHP. Ini perlindungan tertinggi dari SQL Injection.
            PDO::ATTR_EMULATE_PREPARES => false 
        );

        // 4. Mencoba membuat instance PDO
        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            
            // Jika koneksi gagal, hentikan eksekusi halaman. 
            // Sengaja tidak menampilkan $this->error ke layar agar struktur/password tidak bocor jika terjadi kesalahan.
            die("Koneksi Sistem Gagal. Sistem sedang dalam pemeliharaan atau kredensial database tidak valid.");
        }
    }

    // Method untuk mengambil koneksi database agar bisa digunakan oleh modul lain
    public function getConnection() {
        return $this->dbh;
    }
}

// 5. Inisialisasi koneksi global agar mudah dipanggil di file manapun
$database = new Database();
$pdo = $database->getConnection();

?>