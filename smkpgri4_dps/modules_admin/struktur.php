<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/struktur.php
 * FUNGSI: Mengelola 2 Bagan Organisasi (Guru & Administrasi) via Link Google Drive.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR (SMART THUMBNAIL)
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/1200x800?text=Belum+Ada+Bagan+Struktur';
        
        $id = '';
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        }

        if (!empty($id)) {
            // Menggunakan API Thumbnail Resmi dari Google beresolusi tinggi
            return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
        }
        
        return htmlspecialchars($url);
    }
}

// ==========================================
// 1. AUTO-BUILDER: PASTIKAN ADA 2 BARIS DI DATABASE
// ==========================================
try {
    $cek1 = $pdo->query("SELECT id FROM struktur WHERE id=1")->fetch();
    if(!$cek1) $pdo->exec("INSERT INTO struktur (id, periode, keterangan, gambar_bagan) VALUES (1, 'Struktur Organisasi Guru', '', '')");
    
    $cek2 = $pdo->query("SELECT id FROM struktur WHERE id=2")->fetch();
    if(!$cek2) $pdo->exec("INSERT INTO struktur (id, periode, keterangan, gambar_bagan) VALUES (2, 'Struktur Tenaga Administrasi', '', '')");
} catch (PDOException $e) {
    // Abaikan jika terjadi error saat pengecekan awal
}

// ==========================================
// 2. PROSES UPDATE DATA (JIKA FORM DISUBMIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_struktur'])) {
    
    // Data Struktur 1 (Guru)
    $periode_1      = htmlspecialchars($_POST['periode_1']);
    $keterangan_1   = htmlspecialchars($_POST['keterangan_1']);
    $gambar_bagan_1 = $_POST['gambar_bagan_1'];
    
    // Data Struktur 2 (Administrasi)
    $periode_2      = htmlspecialchars($_POST['periode_2']);
    $keterangan_2   = htmlspecialchars($_POST['keterangan_2']);
    $gambar_bagan_2 = $_POST['gambar_bagan_2'];
    
    try {
        // Simpan Data Guru (ID=1)
        $stmt1 = $pdo->prepare("UPDATE struktur SET periode=?, keterangan=?, gambar_bagan=? WHERE id=1");
        $stmt1->execute([$periode_1, $keterangan_1, $gambar_bagan_1]);

        // Simpan Data Administrasi (ID=2)
        $stmt2 = $pdo->prepare("UPDATE struktur SET periode=?, keterangan=?, gambar_bagan=? WHERE id=2");
        $stmt2->execute([$periode_2, $keterangan_2, $gambar_bagan_2]);

        // Notifikasi Sukses
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: 'Kedua Bagan Struktur Organisasi berhasil diperbarui.',
                        confirmButtonColor: '#f97316'
                    });
                });
              </script>";

    } catch(PDOException $e) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan sistem: " . addslashes($e->getMessage()) . "',
                        confirmButtonColor: '#dc2626'
                    });
                });
              </script>";
    }
}

// ==========================================
// 3. MENGAMBIL DATA DARI DATABASE (READ)
// ==========================================
$data_guru = ['periode'=>'Struktur Organisasi Guru', 'keterangan'=>'', 'gambar_bagan'=>''];
$data_admin = ['periode'=>'Struktur Tenaga Administrasi', 'keterangan'=>'', 'gambar_bagan'=>''];

try {
    $stmt1 = $pdo->query("SELECT * FROM struktur WHERE id = 1");
    if($row1 = $stmt1->fetch(PDO::FETCH_ASSOC)) $data_guru = $row1;
    
    $stmt2 = $pdo->query("SELECT * FROM struktur WHERE id = 2");
    if($row2 = $stmt2->fetch(PDO::FETCH_ASSOC)) $data_admin = $row2;
} catch(PDOException $e) {
    die("Error mengambil data struktur: " . $e->getMessage());
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Struktur <span class="text-brand-500">Organisasi (Cloud)</span></h2>
    <p class="text-gray-500 text-sm mt-1">Perbarui bagan hierarki Guru dan Tenaga Administrasi menggunakan link Google Drive.</p>
</div>

<form action="" method="POST" class="space-y-8">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
            <div class="w-10 h-10 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 text-lg">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <h3 class="text-xl font-bold text-dark">Bagan 1: Struktur Organisasi Guru</h3>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-1 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Bagan <span class="text-red-500">*</span></label>
                    <input type="text" name="periode_1" value="<?= htmlspecialchars($data_guru['periode']) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none font-bold">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Singkat</label>
                    <textarea name="keterangan_1" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none resize-none leading-relaxed" placeholder="Deskripsi mengenai struktur guru..."><?= htmlspecialchars($data_guru['keterangan']) ?></textarea>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Gambar Struktur (Google Drive)</label>
                <input type="url" name="gambar_bagan_1" value="<?= htmlspecialchars($data_guru['gambar_bagan']) ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 outline-none mb-2" placeholder="Masukkan URL Link Google Drive">
                
                <?php $img_src1 = getMediaThumbnail($data_guru['gambar_bagan']); ?>
                <div class="rounded-xl overflow-hidden border-2 border-gray-200 shadow-sm bg-slate-100 flex items-center justify-center h-[250px] relative">
                    <img src="<?= $img_src1 ?>" class="max-w-full max-h-full object-contain" onerror="this.src='https://via.placeholder.com/1200x800?text=Preview+Bagan+Guru'">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6 border-b border-gray-100 pb-4">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-lg">
                <i class="fa-solid fa-users-gear"></i>
            </div>
            <h3 class="text-xl font-bold text-dark">Bagan 2: Struktur Tenaga Administrasi Sekolah</h3>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-1 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Bagan <span class="text-red-500">*</span></label>
                    <input type="text" name="periode_2" value="<?= htmlspecialchars($data_admin['periode']) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none font-bold">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Singkat</label>
                    <textarea name="keterangan_2" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none resize-none leading-relaxed" placeholder="Deskripsi mengenai tenaga administrasi..."><?= htmlspecialchars($data_admin['keterangan']) ?></textarea>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Gambar Struktur (Google Drive)</label>
                <input type="url" name="gambar_bagan_2" value="<?= htmlspecialchars($data_admin['gambar_bagan']) ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 outline-none mb-2" placeholder="Masukkan URL Link Google Drive">
                
                <?php $img_src2 = getMediaThumbnail($data_admin['gambar_bagan']); ?>
                <div class="rounded-xl overflow-hidden border-2 border-gray-200 shadow-sm bg-slate-100 flex items-center justify-center h-[250px] relative">
                    <img src="<?= $img_src2 ?>" class="max-w-full max-h-full object-contain" onerror="this.src='https://via.placeholder.com/1200x800?text=Preview+Bagan+Administrasi'">
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end sticky bottom-6 z-50">
        <button type="submit" name="simpan_struktur" class="px-10 py-4 bg-brand-500 hover:bg-brand-600 text-white rounded-full font-extrabold shadow-xl shadow-brand-500/40 transition-transform transform hover:-translate-y-1 flex items-center gap-3">
            <i class="fa-solid fa-floppy-disk text-xl"></i> Simpan Kedua Struktur
        </button>
    </div>

</form>