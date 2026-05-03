<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/spmb.php
 * FUNGSI: Mengelola Informasi, Flyer, Syarat, dan Link Pendaftaran (2 Tombol) SPMB.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// AUTO-BUILDER SUPER PINTAR: PASTIKAN TABEL & KOLOM SPMB TERSEDIA
// ==========================================
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS spmb (id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY)");
    
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN judul_spmb VARCHAR(255)"); } catch(PDOException $e){}
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN syarat TEXT"); } catch(PDOException $e){}
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN link_daftar VARCHAR(255)"); } catch(PDOException $e){}
    // KOLOM BARU: UNTUK PENDAFTARAN KEMBALI
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN link_daftar_kembali VARCHAR(255)"); } catch(PDOException $e){}
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN status_pendaftaran ENUM('buka', 'tutup') DEFAULT 'tutup'"); } catch(PDOException $e){}
    try { $pdo->exec("ALTER TABLE spmb ADD COLUMN flyer VARCHAR(500)"); } catch(PDOException $e){}

    $cek = $pdo->query("SELECT id FROM spmb WHERE id=1")->fetch();
    if(!$cek) {
        $pdo->exec("INSERT INTO spmb (id, judul_spmb, syarat, link_daftar, link_daftar_kembali, status_pendaftaran, flyer) VALUES (1, 'Bergabung Bersama Generasi Juara', '', '', '', 'tutup', '')");
    }
} catch (PDOException $e) {}

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR PREVIEW
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/600x800?text=Belum+Ada+Flyer';
        $id = '';
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];

        if (!empty($id)) return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
        return htmlspecialchars($url);
    }
}

// ==========================================
// 1. PROSES UPDATE DATA
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_spmb'])) {
    $judul_spmb          = htmlspecialchars($_POST['judul_spmb']);
    $syarat              = htmlspecialchars($_POST['syarat']);
    $link_daftar         = htmlspecialchars($_POST['link_daftar']);
    $link_daftar_kembali = htmlspecialchars($_POST['link_daftar_kembali']);
    $status_pendaftaran  = htmlspecialchars($_POST['status_pendaftaran']);
    $flyer               = $_POST['flyer']; 
    
    try {
        $stmt = $pdo->prepare("UPDATE spmb SET judul_spmb=?, syarat=?, link_daftar=?, link_daftar_kembali=?, status_pendaftaran=?, flyer=? WHERE id=1");
        $stmt->execute([$judul_spmb, $syarat, $link_daftar, $link_daftar_kembali, $status_pendaftaran, $flyer]);

        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: 'Informasi Penerimaan Siswa Baru berhasil diperbarui.', confirmButtonColor: '#f97316' });
                });
              </script>";
    } catch(PDOException $e) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'error', title: 'Gagal Menyimpan!', text: 'Error: " . addslashes($e->getMessage()) . "', confirmButtonColor: '#dc2626' });
                });
              </script>";
    }
}

// ==========================================
// 2. MENGAMBIL DATA DARI DATABASE (READ)
// ==========================================
try {
    $stmt = $pdo->query("SELECT * FROM spmb WHERE id = 1");
    $data_spmb = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$data_spmb) {
        $data_spmb = ['judul_spmb'=>'Bergabung Bersama Generasi Juara', 'syarat'=>'', 'link_daftar'=>'', 'link_daftar_kembali'=>'', 'status_pendaftaran'=>'tutup', 'flyer'=>''];
    }
} catch(PDOException $e) {
    die("Error mengambil data SPMB: " . $e->getMessage());
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Info Penerimaan <span class="text-brand-500">(SPMB)</span></h2>
    <p class="text-gray-500 text-sm mt-1">Kelola judul, brosur/flyer, persyaratan, dan link formulir pendaftaran siswa baru.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <form action="" method="POST" class="space-y-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="p-5 rounded-xl border <?= ($data_spmb['status_pendaftaran'] == 'buka') ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' ?> transition-colors">
                    <label class="block text-sm font-bold <?= ($data_spmb['status_pendaftaran'] == 'buka') ? 'text-emerald-800' : 'text-red-800' ?> mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-door-open"></i> Status Gelombang Pendaftaran
                    </label>
                    <select name="status_pendaftaran" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:border-brand-500 outline-none font-bold">
                        <option value="buka" <?= ($data_spmb['status_pendaftaran'] == 'buka') ? 'selected' : '' ?>>BUKA (Tombol Daftar Aktif)</option>
                        <option value="tutup" <?= ($data_spmb['status_pendaftaran'] == 'tutup') ? 'selected' : '' ?>>TUTUP (Tombol Daftar Dinonaktifkan)</option>
                    </select>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-heading text-brand-500"></i> Judul Utama SPMB
                    </h3>
                    <input type="text" name="judul_spmb" value="<?= htmlspecialchars($data_spmb['judul_spmb'] ?? 'Bergabung Bersama Generasi Juara') ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none font-bold text-lg text-dark">
                </div>

                <div>
                    <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-list-check text-brand-500"></i> Syarat & Ketentuan
                    </h3>
                    <textarea name="syarat" rows="6" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none leading-relaxed" placeholder="1. Fotokopi KK..."><?= htmlspecialchars($data_spmb['syarat']) ?></textarea>
                </div>

                <div class="bg-slate-50 p-5 rounded-xl border border-gray-200">
                    <h3 class="text-lg font-bold text-dark border-b border-gray-200 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-link text-brand-500"></i> Integrasi Google Form SPMB
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tautan "Pendaftar Baru" (Warna Oranye)</label>
                            <input type="url" name="link_daftar" value="<?= htmlspecialchars($data_spmb['link_daftar']) ?>" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="Paste link Google Form Pendaftar Baru...">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tautan "Pendaftaran Kembali" (Warna Biru)</label>
                            <input type="url" name="link_daftar_kembali" value="<?= htmlspecialchars($data_spmb['link_daftar_kembali'] ?? '') ?>" class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl focus:border-blue-500 outline-none" placeholder="Paste link Google Form Pendaftaran Kembali...">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-4"><i class="fa-solid fa-circle-info text-blue-500"></i> Form akan otomatis ter-embed di dalam website. Cukup tempelkan link Google Form Anda (baik link panjang maupun pendek).</p>
                </div>

            </div>

            <div class="lg:col-span-1 space-y-8">
                <div class="bg-brand-50/50 border border-brand-100 p-6 rounded-xl h-full">
                    <h3 class="text-md font-bold text-brand-900 border-b border-brand-200 pb-2 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-image text-brand-500"></i> Flyer / Brosur (Google Drive)
                    </h3>
                    <input type="url" name="flyer" value="<?= htmlspecialchars($data_spmb['flyer']) ?>" class="w-full px-4 py-3 text-sm bg-white border border-brand-200 rounded-xl focus:border-brand-500 outline-none mb-4" placeholder="https://...">
                    
                    <?php $img_src = getMediaThumbnail($data_spmb['flyer']); ?>
                    <div class="w-full aspect-[3/4] rounded-lg bg-gray-200 overflow-hidden border border-gray-300 shadow-sm relative group">
                        <img src="<?= $img_src ?>" class="w-full h-full object-cover object-top" alt="Preview Flyer" onerror="this.src='https://via.placeholder.com/600x800?text=Tanpa+Flyer'">
                    </div>
                </div>
            </div>

        </div>

        <div class="pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" name="simpan_spmb" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Info SPMB
            </button>
        </div>

    </form>
</div>