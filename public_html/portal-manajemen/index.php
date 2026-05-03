<?php
/**
 * LOKASI FILE: public_html/portal-manajemen/index.php
 * FUNGSI: Master Layout Dashboard Admin & Pengatur Rute Modul (Router) + Fix Mobile Sidebar.
 */

session_start();

// 1. Cek Keamanan: Apakah Admin sudah login? Jika belum, tendang ke login.php
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// 2. Hubungkan ke Database PDO
// Karena index.php ada di dalam public_html/portal-manajemen/, kita harus mundur 2 folder (../../) untuk mencapai smkpgri4_dps
require_once '../../smkpgri4_dps/config/database.php';

// 3. Buat Konstanta Keamanan agar modul tidak bisa diakses langsung via URL (Direct Access)
define('SECURE_ACCESS', true);

// 4. Ambil nama modul dari URL (Contoh: ?modul=berita), jika kosong, tampilkan 'dashboard'
$modul = isset($_GET['modul']) ? $_GET['modul'] : 'dashboard';

// 5. Ambil data admin yang sedang login
$nama_admin = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Administrator';

// 6. Ambil logo dari tabel pengaturan (Agar otomatis sinkron dengan yang ada di Halaman Publik)
$logo_admin_url = '';
try {
    $stmt_pengaturan = $pdo->query("SELECT logo FROM pengaturan WHERE id = 1");
    if ($stmt_pengaturan) {
        $data_pengaturan = $stmt_pengaturan->fetch(PDO::FETCH_ASSOC);
        if (!empty($data_pengaturan['logo'])) {
            $url = $data_pengaturan['logo'];
            $id = '';
            // Ekstrak ID Google Drive jika sumbernya dari Drive
            if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            
            if (!empty($id)) {
                $logo_admin_url = "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
            } else {
                $logo_admin_url = htmlspecialchars($url);
            }
        }
    }
} catch(Exception $e) {}

// Fallback (Cadangan) jika Admin belum pernah mengatur logo
if(empty($logo_admin_url)) {
    $logo_admin_url = 'https://ui-avatars.com/api/?name=Admin&background=f97316&color=fff';
}

// ==========================================
// FUNGSI BANTUAN UNTUK MENU SIDEBAR (Agar kode HTML rapi)
// ==========================================
function navItem($modul_name, $label, $icon, $current_modul) {
    // Jika modul yang diklik sama dengan modul saat ini, beri warna Oranye (Aktif)
    $active_class = ($current_modul == $modul_name) 
                    ? 'bg-brand-500 text-white shadow-md shadow-brand-500/30' 
                    : 'text-gray-400 hover:text-white hover:bg-slate-800';
    
    return "<a href=\"?modul={$modul_name}\" class=\"flex items-center gap-3 px-4 py-3 rounded-xl transition-all {$active_class} mobile-nav-link\">
                <i class=\"{$icon} w-5 text-center text-lg\"></i>
                <span class=\"font-medium text-sm\">{$label}</span>
            </a>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMK PGRI 4 Denpasar</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 500: '#f97316', 600: '#ea580c' },
                        dark: '#0f172a'
                    }
                }
            }
        }
    </script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Modifikasi Scrollbar agar lebih elegan */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #334155; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-gray-800">

    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[90] hidden transition-opacity lg:hidden"></div>

    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-[100] w-72 bg-slate-900 text-white flex flex-col shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:flex flex-shrink-0">
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800">
            <h1 class="text-xl font-bold flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center shadow-lg shadow-brand-500/30 overflow-hidden p-1">
                    <img src="<?= $logo_admin_url ?>" alt="Logo Admin" class="w-full h-full object-contain">
                </div>
                <span class="tracking-wide">Admin Panel</span>
            </h1>
            <button id="btn-close-sidebar" class="lg:hidden text-slate-400 hover:text-white transition-colors outline-none focus:outline-none">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
        </div>
        
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-6 sidebar-scroll">
            
            <div>
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Utama</p>
                <div class="space-y-1">
                    <?= navItem('dashboard', 'Ringkasan', 'fa-solid fa-chart-pie', $modul) ?>
                </div>
            </div>

            <div>
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Manajemen Konten</p>
                <div class="space-y-1">
                    <?= navItem('slider', 'Hero Banner', 'fa-solid fa-images', $modul) ?>
                    <?= navItem('berita', 'Berita & Artikel', 'fa-solid fa-newspaper', $modul) ?>
                    <?= navItem('galeri', 'Galeri Foto', 'fa-solid fa-camera-retro', $modul) ?>
                </div>
            </div>

            <div>
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Profil & Akademik</p>
                <div class="space-y-1">
                    <?= navItem('pimpinan', 'Sambutan Pimpinan', 'fa-solid fa-user-tie', $modul) ?> <?= navItem('program', 'Visi, Misi & Program', 'fa-solid fa-bullseye', $modul) ?>
                    <?= navItem('struktur', 'Struktur Organisasi', 'fa-solid fa-sitemap', $modul) ?>
                    <?= navItem('jurusan', 'Program Keahlian', 'fa-solid fa-graduation-cap', $modul) ?>
                </div>
            </div>

            <div>
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Direktori SDM</p>
                <div class="space-y-1">
                    <?= navItem('guru', 'Tenaga Pendidik (Guru)', 'fa-solid fa-chalkboard-user', $modul) ?>
                    <?= navItem('pegawai', 'Staf & Pegawai (TU)', 'fa-solid fa-id-badge', $modul) ?>
                    <?= navItem('bk', 'Layanan Konseling (BK)', 'fa-solid fa-user-doctor', $modul) ?>
                </div>
            </div>

            <div>
                <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Interaksi & Sistem</p>
                <div class="space-y-1">
                    <?= navItem('spmb', 'Info Penerimaan (SPMB)', 'fa-solid fa-user-plus', $modul) ?>
                    <?= navItem('pesan', 'Kotak Masuk (Pesan)', 'fa-solid fa-envelope', $modul) ?>
                    <?= navItem('pengaturan', 'Pengaturan Website', 'fa-solid fa-gear', $modul) ?>
                    <?= navItem('profil', 'Edit Akun & Logo', 'fa-solid fa-user-gear', $modul) ?> </div>
            </div>

        </nav>
        
        <div class="p-4 border-t border-slate-800 bg-slate-900/50">
            <div class="flex items-center gap-3 px-2">
                <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-slate-300">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-white"><?= htmlspecialchars(ucfirst($nama_admin)) ?></p>
                    <p class="text-xs text-brand-400">Super Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50 relative">
        
        <header class="bg-white border-b border-gray-100 h-20 flex items-center justify-between px-6 lg:px-10 z-10 shadow-sm">
            
            <button id="btn-open-sidebar" class="lg:hidden w-10 h-10 flex items-center justify-center text-gray-500 hover:text-brand-500 rounded-lg hover:bg-slate-50 transition-colors outline-none focus:outline-none">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
            
            <div class="hidden md:block">
                <p class="text-sm text-gray-500 font-medium"><i class="fa-regular fa-calendar text-brand-500 mr-2"></i> <?= date('l, d F Y') ?></p>
            </div>

            <div class="flex items-center gap-4">
                <a href="../index.php" target="_blank" class="hidden sm:flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-bold transition-colors">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
                <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>
                <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari Dashboard?');" class="flex items-center gap-2 px-4 py-2 bg-red-50 hover:bg-red-500 hover:text-white text-red-500 rounded-lg text-sm font-bold transition-colors">
                    <i class="fa-solid fa-power-off"></i> Keluar
                </a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 lg:p-10 relative">
            <?php
            // Memeriksa apakah file modul yang dipanggil ada di dalam folder smkpgri4_dps/modules_admin/
            $file_modul = "../../smkpgri4_dps/modules_admin/" . $modul . ".php";
            
            if (file_exists($file_modul)) {
                // Jika file ada, tampilkan isinya di sini
                include $file_modul;
            } else {
                // Jika file belum dibuat atau salah nama, tampilkan pesan peringatan
                echo "
                <div class='flex flex-col items-center justify-center h-full text-center max-w-md mx-auto'>
                    <div class='w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center text-slate-300 text-5xl mb-6'>
                        <i class='fa-solid fa-person-digging'></i>
                    </div>
                    <h2 class='text-2xl font-bold text-dark mb-2'>Modul Belum Tersedia</h2>
                    <p class='text-gray-500'>Maaf, modul <b>'{$modul}'</b> yang Anda panggil belum dibuat atau file tidak ditemukan di sistem.</p>
                    <a href='?modul=dashboard' class='mt-8 px-6 py-3 bg-brand-500 text-white rounded-xl font-bold hover:bg-brand-600 transition-colors shadow-md'>
                        Kembali ke Beranda
                    </a>
                </div>";
            }
            ?>
        </div>
        
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const btnOpen = document.getElementById('btn-open-sidebar');
            const btnClose = document.getElementById('btn-close-sidebar');
            const navLinks = document.querySelectorAll('.mobile-nav-link');

            // Fungsi untuk Buka/Tutup Sidebar
            function toggleSidebar() {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }

            // Pasang event click ke tombol
            if (btnOpen) btnOpen.addEventListener('click', toggleSidebar);
            if (btnClose) btnClose.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);

            // Tutup sidebar otomatis jika link menu diklik di HP
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1024) { // 1024px adalah breakpoint 'lg' di Tailwind
                        sidebar.classList.add('-translate-x-full');
                        overlay.classList.add('hidden');
                    }
                });
            });
        });
    </script>

</body>
</html>