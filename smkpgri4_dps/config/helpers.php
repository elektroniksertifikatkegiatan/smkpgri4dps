<?php
/**
 * LOKASI FILE: smkpgri4_dps/config/helpers.php
 * FUNGSI: Kumpulan fungsi bantuan (utility) global untuk keamanan, URL, dan pemformatan.
 */

// 1. Fungsi Anti-XSS (Cross-Site Scripting) [SANGAT PENTING]
// Gunakan fungsi ini SETIAP KALI menampilkan data teks dari database ke layar (role publik)
function escape($string) {
    // Mengubah karakter spesial HTML menjadi entitas aman agar tidak tereksekusi sebagai kode
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// 2. Fungsi Base URL yang Dinamis
// Memudahkan pemanggilan aset (CSS/JS/Gambar) tanpa perlu mengetik URL panjang berulang kali
function base_url($path = '') {
    // Mendeteksi protokol (http atau https)
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    // Mendapatkan nama domain saat ini (misal: smkpgri4denpasar.sch.id)
    $domain = $_SERVER['HTTP_HOST'];
    
    // Gabungkan menjadi URL utuh
    return $protocol . "://" . $domain . "/" . ltrim($path, '/');
}

// 3. Fungsi Format Tanggal Indonesia (Contoh: 15 Maret 2026)
// Mengubah format YYYY-MM-DD dari MySQL menjadi format yang enak dibaca
function tanggal_indo($tanggal) {
    $bulan = array (
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
    
    // $pecahkan[0] = tahun, $pecahkan[1] = bulan, $pecahkan[2] = tanggal
    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

// 4. Fungsi Pembuat Slug (URL Friendly)
// Mengubah judul "Berita Sekolah Terbaru!" menjadi "berita-sekolah-terbaru" untuk URL
function buat_slug($string) {
    // Ubah ke huruf kecil semua
    $slug = strtolower(trim($string));
    // Ganti karakter non-huruf/angka dengan strip (-)
    $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
    // Hapus strip yang berlebihan
    $slug = preg_replace('/-+/', '-', $slug);
    // Hapus strip di awal dan akhir string
    return trim($slug, '-');
}

// 5. Fungsi Cek Sesi Login Admin
// Dipanggil di setiap halaman modules_admin untuk memastikan hanya yang punya akses yang bisa masuk
function cek_login() {
    // Mulai sesi jika belum dimulai
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Jika tidak ada sesi login admin yang valid, tendang kembali ke halaman login
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: " . base_url('portal-manajemen/login.php'));
        exit;
    }
}
?>