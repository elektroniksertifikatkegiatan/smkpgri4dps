<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/dashboard.php
 * FUNGSI: Halaman Ringkasan Sistem & Statistik Pengunjung.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// MENGAMBIL DATA STATISTIK DARI DATABASE
// ==========================================
$hari_ini = date('Y-m-d');

// Inisialisasi nilai awal (fallback jika tabel kosong/belum ada)
$pengunjung_hari_ini = 0; $hits_hari_ini = 0; $total_pengunjung = 0;
$jml_berita = 0; $jml_jurusan = 0; $jml_guru = 0; $jml_galeri = 0; $jml_pesan = 0;

try {
    // 1. Statistik Pengunjung Hari Ini
    $stmt_today = $pdo->prepare("SELECT SUM(hits) as total_hits, COUNT(id) as total_ip FROM statistik WHERE tanggal = ?");
    $stmt_today->execute([$hari_ini]);
    $stat_today = $stmt_today->fetch(PDO::FETCH_ASSOC);
    if($stat_today) {
        $pengunjung_hari_ini = $stat_today['total_ip'] ?: 0; 
        $hits_hari_ini = $stat_today['total_hits'] ?: 0;
    }

    // 2. Total Keseluruhan Pengunjung
    $stmt_all = $pdo->query("SELECT COUNT(id) as total_ip FROM statistik");
    $stat_all = $stmt_all->fetch(PDO::FETCH_ASSOC);
    if($stat_all) {
        $total_pengunjung = $stat_all['total_ip'] ?: 0;
    }
    
    // 3. Ringkasan Data Konten Website
    $jml_berita  = $pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn();
    $jml_jurusan = $pdo->query("SELECT COUNT(*) FROM jurusan")->fetchColumn();
    $jml_guru    = $pdo->query("SELECT COUNT(*) FROM guru")->fetchColumn();
    $jml_galeri  = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
    
    // Tambahan: Mengambil jumlah pesan (Kotak Masuk)
    $stmt_pesan = $pdo->query("SHOW TABLES LIKE 'pesan'");
    if($stmt_pesan->rowCount() > 0) {
        $jml_pesan = $pdo->query("SELECT COUNT(*) FROM pesan")->fetchColumn();
    }

} catch(PDOException $e) {
    // Tangkap error diam-diam agar halaman tidak blank putih jika ada tabel yang belum sempurna
    $error_msg = $e->getMessage();
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Selamat Datang, <span class="text-brand-500"><?= htmlspecialchars(ucfirst($_SESSION['admin_username'])) ?>!</span> 👋</h2>
    <p class="text-gray-500 text-sm mt-1">Ini adalah pusat kendali website SMK PGRI 4 Denpasar. Pantau performa website Anda di sini.</p>
</div>

<h3 class="text-lg font-bold text-dark mb-4 border-b border-gray-200 pb-2 flex items-center gap-2">
    <i class="fa-solid fa-chart-line text-brand-500"></i> Laporan Pengunjung (Traffic)
</h3>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl p-6 text-white shadow-lg shadow-indigo-500/30 relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-indigo-100 text-sm font-semibold uppercase tracking-wider mb-1">Pengunjung Hari Ini</p>
            <h3 class="text-4xl font-bold mb-2"><?= number_format($pengunjung_hari_ini, 0, ',', '.') ?> <span class="text-lg font-medium text-indigo-200">User</span></h3>
            <p class="text-xs text-indigo-200"><i class="fa-solid fa-hand-pointer mr-1"></i> <?= number_format($hits_hari_ini, 0, ',', '.') ?> Total Klik Halaman</p>
        </div>
        <i class="fa-solid fa-users absolute -bottom-4 -right-4 text-7xl text-white opacity-20 transform -rotate-12"></i>
    </div>

    <div class="bg-gradient-to-br from-brand-500 to-brand-600 rounded-2xl p-6 text-white shadow-lg shadow-brand-500/30 relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-brand-100 text-sm font-semibold uppercase tracking-wider mb-1">Total Pengunjung</p>
            <h3 class="text-4xl font-bold mb-2"><?= number_format($total_pengunjung, 0, ',', '.') ?> <span class="text-lg font-medium text-brand-200">User</span></h3>
            <p class="text-xs text-brand-200"><i class="fa-solid fa-globe mr-1"></i> Sejak website diluncurkan</p>
        </div>
        <i class="fa-solid fa-chart-bar absolute -bottom-4 -right-4 text-7xl text-white opacity-20 transform -rotate-12"></i>
    </div>
    
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col justify-center items-center text-center">
        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center text-xl mb-3">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h4 class="font-bold text-dark">Penerimaan Siswa (SPMB)</h4>
        <a href="?modul=spmb" class="mt-3 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition-colors">
            Kelola Info SPMB <i class="fa-solid fa-arrow-right ml-1"></i>
        </a>
    </div>

</div>

<h3 class="text-lg font-bold text-dark mb-4 border-b border-gray-200 pb-2 flex items-center gap-2">
    <i class="fa-solid fa-database text-brand-500"></i> Ringkasan Konten Database
</h3>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    
    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center hover:-translate-y-1 transition-transform cursor-pointer" onclick="window.location.href='?modul=berita'">
        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center text-xl mb-2">
            <i class="fa-regular fa-newspaper"></i>
        </div>
        <h4 class="text-2xl font-bold text-dark"><?= number_format($jml_berita) ?></h4>
        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wide mt-1">Berita</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center hover:-translate-y-1 transition-transform cursor-pointer" onclick="window.location.href='?modul=jurusan'">
        <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-full flex items-center justify-center text-xl mb-2">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h4 class="text-2xl font-bold text-dark"><?= number_format($jml_jurusan) ?></h4>
        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wide mt-1">Jurusan</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center hover:-translate-y-1 transition-transform cursor-pointer" onclick="window.location.href='?modul=guru'">
        <div class="w-12 h-12 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center text-xl mb-2">
            <i class="fa-solid fa-chalkboard-user"></i>
        </div>
        <h4 class="text-2xl font-bold text-dark"><?= number_format($jml_guru) ?></h4>
        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wide mt-1">Guru/SDM</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center hover:-translate-y-1 transition-transform cursor-pointer" onclick="window.location.href='?modul=galeri'">
        <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-xl mb-2">
            <i class="fa-solid fa-images"></i>
        </div>
        <h4 class="text-2xl font-bold text-dark"><?= number_format($jml_galeri) ?></h4>
        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wide mt-1">Galeri</p>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex flex-col items-center justify-center text-center hover:-translate-y-1 transition-transform cursor-pointer" onclick="window.location.href='?modul=pesan'">
        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-xl mb-2 relative">
            <i class="fa-solid fa-envelope"></i>
            <?php if($jml_pesan > 0): ?>
            <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
            <?php endif; ?>
        </div>
        <h4 class="text-2xl font-bold text-dark"><?= number_format($jml_pesan) ?></h4>
        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wide mt-1">Pesan Masuk</p>
    </div>

</div>

<div class="mt-8 p-4 bg-brand-50 border border-brand-100 rounded-xl flex items-start gap-3">
    <i class="fa-solid fa-lightbulb text-brand-500 mt-0.5"></i>
    <div>
        <h4 class="text-sm font-bold text-brand-900">Tips Administrator:</h4>
        <p class="text-xs text-brand-700 leading-relaxed mt-1">Angka statistik pengunjung akan mulai bergerak naik begitu <b>Halaman Publik</b> terintegrasi dengan sistem perekam ini. Anda bisa mengklik kartu ringkasan di atas untuk menuju langsung ke pengelolaannya.</p>
    </div>
</div>