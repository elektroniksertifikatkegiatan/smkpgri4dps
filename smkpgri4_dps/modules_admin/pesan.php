<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/pesan.php
 * FUNGSI: Mengelola Pesan Masuk dari form kontak website publik dengan Database PDO.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';

// ==========================================
// 1. PROSES HAPUS DATA PESAN
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM pesan WHERE id = ?");
        $stmt->execute([$id_hapus]);
        
        echo "<script>
                alert('Pesan berhasil dihapus permanen!');
                window.location.href = '?modul=pesan';
              </script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus pesan: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. LOGIKA UPDATE STATUS "SUDAH DIBACA"
// ==========================================
if ($act == 'baca' && isset($_GET['id'])) {
    $id_baca = (int)$_GET['id'];
    
    // Update status_baca menjadi '1' (Sudah dibaca)
    try {
        $stmt_update = $pdo->prepare("UPDATE pesan SET status_baca = '1' WHERE id = ? AND status_baca = '0'");
        $stmt_update->execute([$id_baca]);
    } catch(PDOException $e) {
        // Abaikan error update status jika ada
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Pesan <span class="text-brand-500">Masuk</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola dan baca pertanyaan dari calon siswa, orang tua, maupun masyarakat umum.</p>
    </div>
    
    <?php if ($act == 'baca'): ?>
        <a href="?modul=pesan" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kotak Masuk
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL KOTAK MASUK (INBOX)
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wider">Kotak Pesan Utama</h3>
            
            <?php 
            // Hitung total pesan belum dibaca
            $stmt_count = $pdo->query("SELECT COUNT(*) FROM pesan WHERE status_baca = '0'");
            $unread = $stmt_count->fetchColumn();
            if ($unread > 0) {
                echo "<span class='bg-brand-500 text-white text-xs font-bold px-3 py-1 rounded-full'>$unread Pesan Baru</span>";
            }
            ?>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white text-slate-400 text-xs uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-semibold w-16 text-center">Status</th>
                        <th class="px-6 py-4 font-semibold w-64">Pengirim & Email</th>
                        <th class="px-6 py-4 font-semibold">Subjek & Cuplikan Pesan</th>
                        <th class="px-6 py-4 font-semibold w-40 text-right">Tanggal Masuk</th>
                        <th class="px-6 py-4 font-semibold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM pesan ORDER BY id DESC");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $is_unread = ($row['status_baca'] == '0');
                            
                            // Visual Status (Belum dibaca = bold + background tipis)
                            $row_class = $is_unread ? 'bg-brand-50/30 hover:bg-brand-50' : 'bg-white hover:bg-slate-50';
                            $text_weight = $is_unread ? 'font-bold text-dark' : 'font-medium text-gray-700';
                            $icon_status = $is_unread 
                                ? '<span class="relative flex h-3 w-3 mx-auto"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-brand-500"></span></span>' 
                                : '<i class="fa-solid fa-check-double text-gray-300"></i>';
                    ?>
                        <tr class="<?= $row_class ?> transition-colors group cursor-pointer" onclick="window.location.href='?modul=pesan&act=baca&id=<?= $row['id'] ?>'">
                            <td class="px-6 py-4 text-center align-top pt-5">
                                <?= $icon_status ?>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <p class="<?= $text_weight ?> text-base line-clamp-1"><?= htmlspecialchars($row['nama']) ?></p>
                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1 line-clamp-1"><i class="fa-regular fa-envelope"></i> <?= htmlspecialchars($row['email']) ?></p>
                            </td>
                            <td class="px-6 py-4 align-top">
                                <p class="<?= $text_weight ?> mb-1 line-clamp-1"><?= htmlspecialchars($row['subjek']) ?></p>
                                <p class="text-gray-500 line-clamp-1 text-sm"><?= htmlspecialchars($row['isi_pesan']) ?></p>
                            </td>
                            <td class="px-6 py-4 text-right align-top">
                                <p class="text-xs text-gray-400 mt-1"><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></p>
                            </td>
                            <td class="px-6 py-4 text-center align-top" onclick="event.stopPropagation();">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=pesan&act=baca&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Baca Pesan">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="?modul=pesan&hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus pesan dari <?= addslashes($row['nama']) ?>?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-10 text-center text-gray-500"><i class="fa-regular fa-folder-open text-4xl mb-3 text-gray-300 block"></i> Kotak masuk Anda kosong.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}
// ==========================================
// TAMPILAN 2: BACA DETAIL PESAN
// ==========================================
elseif ($act == 'baca' && isset($_GET['id'])) {
    $id_pesan = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM pesan WHERE id = ?");
    $stmt->execute([$id_pesan]);
    $data = $stmt->fetch();
    
    if (!$data) {
        echo "<script>alert('Pesan tidak ditemukan!'); window.location.href='?modul=pesan';</script>";
        exit;
    }
    
    // Inisial huruf pertama dari nama pengirim
    $inisial = strtoupper(substr($data['nama'], 0, 1));
?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="w-16 h-16 bg-brand-100 text-brand-500 rounded-full flex items-center justify-center text-2xl font-bold mb-4">
                    <?= $inisial ?>
                </div>
                <h3 class="text-xl font-bold text-dark mb-1"><?= htmlspecialchars($data['nama']) ?></h3>
                <p class="text-sm text-gray-500 mb-6 flex items-center gap-2"><i class="fa-regular fa-envelope"></i> <?= htmlspecialchars($data['email']) ?></p>
                
                <div class="border-t border-gray-100 pt-6 space-y-4 text-sm">
                    <div>
                        <p class="text-gray-400 font-semibold mb-1 uppercase tracking-wider text-xs">Subjek</p>
                        <p class="text-dark font-medium"><?= htmlspecialchars($data['subjek']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-semibold mb-1 uppercase tracking-wider text-xs">Tanggal Masuk</p>
                        <p class="text-dark font-medium"><?= date('d F Y, H:i WITA', strtotime($data['created_at'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-400 font-semibold mb-1 uppercase tracking-wider text-xs">Status</p>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-md font-medium text-xs border border-emerald-100">
                            <i class="fa-solid fa-check-double"></i> Telah Dibaca
                        </span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <a href="mailto:<?= htmlspecialchars($data['email']) ?>?subject=Balasan:%20<?= urlencode($data['subjek']) ?>" class="w-full flex items-center justify-center gap-2 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl font-bold shadow-sm transition-colors">
                    <i class="fa-solid fa-reply"></i> Balas via Aplikasi Email
                </a>
                <a href="?modul=pesan&hapus=<?= $data['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');" class="w-full flex items-center justify-center gap-2 bg-white border border-red-200 hover:bg-red-50 text-red-500 py-3 rounded-xl font-bold transition-colors">
                    <i class="fa-solid fa-trash"></i> Hapus Pesan Ini
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 h-full">
                <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-4 mb-6">Isi Pesan:</h3>
                
                <div class="prose max-w-none text-gray-700 leading-relaxed text-base whitespace-pre-wrap font-sans">
<?= htmlspecialchars($data['isi_pesan']) ?>
                </div>
            </div>
        </div>
        
    </div>
<?php
}
?>