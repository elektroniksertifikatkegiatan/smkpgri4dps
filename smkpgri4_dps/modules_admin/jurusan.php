<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/jurusan.php
 * FUNGSI: CRUD Data Program Keahlian (Jurusan) via Link (Google Drive / Cloud) dengan Smart Preview.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR (SMART THUMBNAIL)
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/600x400?text=Tanpa+Gambar'; 
        
        $id = '';
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        }

        if (!empty($id)) {
            // Menggunakan API Thumbnail Resmi dari Google agar tidak diblokir
            return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w500";
        }
        
        return htmlspecialchars($url);
    }
}

// ==========================================
// 1. PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM jurusan WHERE id = ?");
        $stmt->execute([$id_hapus]);
        
        echo "<script>
                alert('Program Keahlian berhasil dihapus!');
                window.location.href = '?modul=jurusan';
              </script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_jurusan'])) {
    $nama_jurusan      = htmlspecialchars($_POST['nama_jurusan']);
    $ikon              = htmlspecialchars($_POST['ikon']);
    $deskripsi_singkat = htmlspecialchars($_POST['deskripsi_singkat']);
    $deskripsi_lengkap = htmlspecialchars($_POST['deskripsi_lengkap']);
    $peluang_karir     = htmlspecialchars($_POST['peluang_karir']);
    $gambar            = $_POST['gambar']; // Link URL gambar (tidak di-htmlspecialchars agar format utuh)
    $id_edit           = isset($_POST['id_jurusan']) ? (int)$_POST['id_jurusan'] : 0;
    
    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO jurusan (nama_jurusan, ikon, deskripsi_singkat, deskripsi_lengkap, peluang_karir, gambar) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_jurusan, $ikon, $deskripsi_singkat, $deskripsi_lengkap, $peluang_karir, $gambar]);
            echo "<script>alert('Program Keahlian baru berhasil ditambahkan!'); window.location.href='?modul=jurusan';</script>";
        } else {
            $stmt = $pdo->prepare("UPDATE jurusan SET nama_jurusan=?, ikon=?, deskripsi_singkat=?, deskripsi_lengkap=?, peluang_karir=?, gambar=? WHERE id=?");
            $stmt->execute([$nama_jurusan, $ikon, $deskripsi_singkat, $deskripsi_lengkap, $peluang_karir, $gambar, $id_edit]);
            echo "<script>alert('Perubahan data jurusan berhasil disimpan!'); window.location.href='?modul=jurusan';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-brand-500">Program Keahlian (Cloud)</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola informasi detail jurusan dengan foto kegiatan dari link Google Drive.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=jurusan&act=tambah" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Jurusan
        </a>
    <?php else: ?>
        <a href="?modul=jurusan" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR JURUSAN
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Nama Program Keahlian</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-32 text-center">Foto</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Deskripsi Singkat</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM jurusan ORDER BY id ASC");
                    
                    // Array warna untuk mempercantik ikon
                    $colors = [
                        ['bg' => 'bg-orange-100', 'text' => 'text-brand-500', 'border' => 'border-orange-200'],
                        ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'border' => 'border-blue-200'],
                        ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'border' => 'border-purple-200'],
                        ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-600', 'border' => 'border-emerald-200']
                    ];
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $jml_karir = empty(trim($row['peluang_karir'])) ? 0 : count(explode(',', $row['peluang_karir']));
                            $color = $colors[($no - 1) % count($colors)];
                            
                            // Eksekusi Mesin Pintar untuk link gambar
                            $img_preview = getMediaThumbnail($row['gambar']);
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center align-middle"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl <?= $color['bg'] ?> <?= $color['text'] ?> flex items-center justify-center text-xl shadow-sm border <?= $color['border'] ?>">
                                        <i class="<?= empty($row['ikon']) ? 'fa-solid fa-star' : htmlspecialchars($row['ikon']) ?>"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-dark group-hover:<?= $color['text'] ?> transition-colors text-base"><?= htmlspecialchars($row['nama_jurusan']) ?></p>
                                        <p class="text-xs text-gray-400 mt-0.5"><?= $jml_karir ?> Peluang Karir</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="w-20 h-12 rounded bg-gray-200 overflow-hidden inline-block border border-gray-300 shadow-sm relative">
                                    <img src="<?= $img_preview ?>" class="w-full h-full object-cover object-top" alt="Foto Jurusan" onerror="this.src='https://via.placeholder.com/150x100?text=No+Image'">
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle text-gray-500">
                                <p class="line-clamp-2 text-sm"><?= htmlspecialchars($row['deskripsi_singkat']) ?></p>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=jurusan&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit Data">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=jurusan&hapus=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus jurusan ini?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data jurusan. Silakan tambah data baru.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT JURUSAN
// ==========================================
elseif ($act == 'tambah' || $act == 'edit') {
    $judul_form = ($act == 'tambah') ? "Tambah Jurusan Baru" : "Edit Informasi Jurusan";
    
    // Inisialisasi variabel kosong
    $id_jurusan = '';
    $nama_jurusan = '';
    $ikon = 'fa-solid fa-star';
    $deskripsi_singkat = '';
    $deskripsi_lengkap = '';
    $peluang_karir = '';
    $gambar = '';
    
    // Jika Edit, ambil data dari database
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_jurusan = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM jurusan WHERE id = ?");
        $stmt->execute([$id_jurusan]);
        $data = $stmt->fetch();
        
        if ($data) {
            $nama_jurusan = $data['nama_jurusan'];
            $ikon = $data['ikon'];
            $deskripsi_singkat = $data['deskripsi_singkat'];
            $deskripsi_lengkap = $data['deskripsi_lengkap'];
            $peluang_karir = $data['peluang_karir'];
            $gambar = $data['gambar'];
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=jurusan" method="POST" class="space-y-6">
            <input type="hidden" name="id_jurusan" value="<?= $id_jurusan ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Program Keahlian <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_jurusan" value="<?= htmlspecialchars($nama_jurusan) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: Kuliner">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Ikon (FontAwesome)</label>
                            <div class="flex gap-2">
                                <div class="w-12 h-12 bg-slate-100 border border-gray-200 rounded-xl flex items-center justify-center text-gray-500 text-xl flex-shrink-0">
                                    <i class="fa-solid fa-icons"></i>
                                </div>
                                <input type="text" name="ikon" value="<?= htmlspecialchars($ikon) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="fa-solid fa-utensils">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Singkat (Muncul di Beranda) <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi_singkat" rows="2" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none resize-none" placeholder="Maksimal 150 karakter..."><?= htmlspecialchars($deskripsi_singkat) ?></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penjelasan Lengkap Jurusan</label>
                        <textarea name="deskripsi_lengkap" rows="6" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Jelaskan secara detail mengenai apa yang dipelajari di jurusan ini..."><?= htmlspecialchars($deskripsi_lengkap) ?></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Peluang Karir / Lulusan (Pisahkan dengan koma)</label>
                        <input type="text" name="peluang_karir" value="<?= htmlspecialchars($peluang_karir) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: Executive Chef, Baker, Wirausaha Kuliner">
                        <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-circle-info text-blue-500"></i> Ketikkan beberapa profesi, pisahkan menggunakan tanda koma (,).</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-brand-50/50 p-6 rounded-xl border border-brand-100 h-full">
                        <label class="block text-sm font-bold text-brand-900 mb-3"><i class="fa-solid fa-link mr-1"></i> Link Foto Jurusan (Google Drive)</label>
                        
                        <input type="url" name="gambar" value="<?= htmlspecialchars($gambar) ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-colors outline-none mb-4" placeholder="https://...">
                        
                        <?php if(!empty($gambar)): ?>
                        <?php $img_preview_form = getMediaThumbnail($gambar); ?>
                        <div class="w-full h-40 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                        </div>
                        <?php endif; ?>

                        <div class="space-y-3 text-xs text-brand-700">
                            <p class="font-bold border-b border-brand-200 pb-1">Panduan Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-2">
                                <li>Upload foto kegiatan siswa di bengkel/lab jurusan ke Google Drive.</li>
                                <li>Atur hak akses link menjadi <b>"Siapa saja yang memiliki link"</b>.</li>
                                <li>Tempel URL tersebut pada kolom di atas.</li>
                                <li>Biarkan kosong jika belum memiliki dokumentasi foto jurusan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-8">
                <a href="?modul=jurusan" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_jurusan" class="px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Jurusan
                </button>
            </div>
            
        </form>
    </div>
<?php
}
?>