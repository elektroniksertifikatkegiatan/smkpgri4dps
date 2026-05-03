<?php
/**
 * LOKASI FILE: public_html/portal-manajemen/logout.php
 * FUNGSI: Menghapus sesi aktif dan mengembalikan Admin ke halaman login.
 */

// Mulai sesi untuk mengenalinya
session_start();

// Hapus semua variabel sesi
session_unset();

// Hancurkan sesi sepenuhnya dari server
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>