<?php
/**
 * SCRIPT AUTO BACKUP & CLEANUP
 * SMK PGRI 4 Denpasar
 * Eksekutor via Cron Job (CLI)
 */

// Mencegah script timeout jika ukuran file sangat besar
set_time_limit(0); 
error_reporting(0);

// ==========================================
// 1. KONFIGURASI DATABASE
// (Silakan sesuaikan User dan Password Anda)
// ==========================================
$db_user = 'smkx7733_smkpgri4dps';    // Ganti dengan Username Database Anda
$db_pass = 'P6)!5H1OxBa~u5mz';   // Ganti dengan Password Database Anda
$db_name = 'smkx7733_smkpgri4dps';   // Nama Database

// ==========================================
// 2. DETEKSI FOLDER OTOMATIS (DINAMIS)
// ==========================================
// Sistem akan otomatis mendeteksi path /home/username_cpanel/ Anda
$base_dir = dirname(__DIR__); 
$backup_dir = $base_dir . '/backups/';

// Membuat folder 'backups' di luar public_html jika belum ada
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Penamaan file berdasarkan tanggal hari ini
$tanggal = date('Y-m-d');
$db_backup_file = $backup_dir . 'db_backup_' . $tanggal . '.sql';
$web_backup_file = $backup_dir . 'web_backup_' . $tanggal . '.tar.gz';

// ==========================================
// 3. PROSES BACKUP (DATABASE & FILE)
// ==========================================
// Mengeksekusi mysqldump untuk database
$cmd_db = escapeshellcmd("mysqldump -u {$db_user} -p'{$db_pass}' {$db_name} > {$db_backup_file}");
exec($cmd_db);

// Mengeksekusi kompresi ZIP (tar.gz) untuk folder public_html dan smkpgri4_dps
$cmd_file = escapeshellcmd("tar -czf {$web_backup_file} -C {$base_dir} public_html smkpgri4_dps");
exec($cmd_file);

// ==========================================
// 4. SISTEM AUTO-DELETE (HAPUS FILE > 7 HARI)
// ==========================================
$waktu_sekarang = time();
$batas_waktu = 7 * 24 * 60 * 60; // 7 Hari dalam hitungan detik

// Membaca semua file di dalam folder backups
foreach (glob($backup_dir . "*") as $file) {
    if (is_file($file)) {
        // Jika umur file lebih tua dari 7 hari, maka hapus
        if ($waktu_sekarang - filemtime($file) >= $batas_waktu) {
            unlink($file);
        }
    }
}

echo "Proses Selesai: Backup berhasil dibuat dan file yang berumur lebih dari 7 hari telah dihapus dari server.";
?>