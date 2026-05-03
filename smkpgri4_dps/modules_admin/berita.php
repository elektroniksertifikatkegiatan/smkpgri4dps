<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/berita.php
 * FUNGSI: CRUD Berita & Pengumuman via Link (Google Drive / Cloud) dengan Filter Kategori & Smart Preview.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// DAFTAR KATEGORI GLOBAL
// ==========================================
$list_kat = [
    "Pengumuman", "Kurikulum", "Kesiswaan", "Sarpras", "Humas", 
    "Multimedia", "Perhotelan", "Kuliner", "Lainnya"
];

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';
$kat = isset($_GET['kat']) ? $_GET['kat'] : ''; 
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; 

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR (SMART THUMBNAIL)
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/400x250?text=Tanpa+Gambar';
        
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
        $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
        $stmt->execute([$id_hapus]);
        echo "<script>alert('Berita berhasil dihapus permanen!'); window.location.href = '?modul=berita';</script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus berita: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_berita'])) {
    $judul          = htmlspecialchars($_POST['judul']);
    $kategori       = htmlspecialchars($_POST['kategori']);
    $tanggal        = $_POST['tanggal'];
    $isi            = $_POST['isi']; 
    $gambar         = $_POST['gambar']; 
    $caption_gambar = htmlspecialchars($_POST['caption_gambar'] ?? ''); 
    $id_edit        = isset($_POST['id_berita']) ? (int)$_POST['id_berita'] : 0;
    
    // Fallback aman untuk admin_id
    $id_user        = $_SESSION['admin_id'] ?? 1; 

    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO berita (judul, kategori, isi, gambar, caption_gambar, tanggal, id_user) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$judul, $kategori, $isi, $gambar, $caption_gambar, $tanggal, $id_user]);
            echo "<script>alert('Berita baru berhasil dipublikasikan!'); window.location.href='?modul=berita';</script>";
        } else {
            $stmt = $pdo->prepare("UPDATE berita SET judul=?, kategori=?, isi=?, tanggal=?, gambar=?, caption_gambar=? WHERE id=?");
            $stmt->execute([$judul, $kategori, $isi, $tanggal, $gambar, $caption_gambar, $id_edit]);
            echo "<script>alert('Perubahan berita berhasil disimpan!'); window.location.href='?modul=berita';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-brand-500">Berita (Cloud)</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola artikel dan pengumuman sekolah.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=berita&act=tambah" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tulis Berita Baru
        </a>
    <?php else: ?>
        <a href="?modul=berita" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR BERITA
// ==========================================
if ($act == 'tampil'): 
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="p-6 bg-white border-b border-gray-100">
            <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
                <input type="hidden" name="modul" value="berita">
                
                <div class="flex-1 relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="fa-solid fa-search"></i></span>
                    <input type="text" name="search" value="<?= $search ?>" placeholder="Cari judul berita..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none text-sm">
                </div>
                
                <div class="md:w-64">
                    <select name="kat" onchange="this.form.submit()" class="w-full px-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none text-sm font-semibold text-gray-700 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <?php 
                        foreach($list_kat as $lk) {
                            $sel = ($kat == $lk) ? 'selected' : '';
                            echo "<option value='$lk' $sel>$lk</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition-colors">
                    Filter
                </button>
                <?php if(!empty($search) || !empty($kat)): ?>
                    <a href="?modul=berita" class="bg-red-50 hover:bg-red-100 text-red-500 px-4 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Judul Berita</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Kategori</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Tanggal</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    // Logika Filter SQL
                    $sql = "SELECT * FROM berita";
                    $params = [];
                    $conditions = [];
                    
                    if (!empty($kat)) {
                        $conditions[] = "kategori = :kat";
                        $params[':kat'] = $kat;
                    }
                    if (!empty($search)) {
                        $conditions[] = "judul LIKE :search";
                        $params[':search'] = "%$search%";
                    }
                    
                    if (count($conditions) > 0) {
                        $sql .= " WHERE " . implode(" AND ", $conditions);
                    }
                    $sql .= " ORDER BY id DESC";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $no = 1;
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // MENGGUNAKAN SMART PREVIEW
                            $img_src = getMediaThumbnail($row['gambar']);
                            
                            $views = isset($row['views']) ? $row['views'] : 0;
                            
                            // Warna label kategori
                            $kat_color = 'bg-blue-50 text-blue-500 border-blue-100';
                            if($row['kategori'] == 'Pengumuman') $kat_color = 'bg-red-50 text-red-600 border-red-200';
                            elseif(in_array($row['kategori'], ['Multimedia', 'Perhotelan', 'Kuliner'])) $kat_color = 'bg-brand-50 text-brand-600 border-brand-200';
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center align-middle"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-12 rounded-lg bg-gray-200 flex-shrink-0 overflow-hidden border border-gray-200 shadow-sm">
                                        <img src="<?= $img_src ?>" class="w-full h-full object-cover" alt="Thumb" onerror="this.src='https://via.placeholder.com/150?text=Error'">
                                    </div>
                                    <div>
                                        <p class="font-bold text-dark group-hover:text-brand-500 transition-colors line-clamp-1"><?= htmlspecialchars($row['judul']) ?></p>
                                        <p class="text-xs text-gray-400 mt-0.5"><i class="fa-solid fa-eye"></i> Dibaca: <?= $views ?> kali</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <span class="px-3 py-1 <?= $kat_color ?> text-[11px] font-bold rounded-full border uppercase"><?= htmlspecialchars($row['kategori']) ?></span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 align-middle"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=berita&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=berita&hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus berita ini permanen?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-12 text-center text-gray-500"><div class="text-4xl mb-3 text-gray-300"><i class="fa-regular fa-newspaper"></i></div>Belum ada berita ditemukan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT BERITA
// ==========================================
elseif ($act == 'tambah' || $act == 'edit'): 
    $judul_form = ($act == 'tambah') ? "Tulis Berita Baru" : "Edit Berita";
    
    // Default Variabel
    $id_berita = ''; 
    $judul = ''; 
    $kategori = ''; 
    $tanggal = date('Y-m-d'); 
    $isi = ''; 
    $gambar = '';
    $caption_gambar = ''; 
    
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_berita = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
        $stmt->execute([$id_berita]);
        $data = $stmt->fetch();
        if ($data) {
            $judul          = $data['judul']; 
            $kategori       = $data['kategori']; 
            $tanggal        = $data['tanggal']; 
            $isi            = $data['isi']; 
            $gambar         = $data['gambar'];
            $caption_gambar = isset($data['caption_gambar']) ? $data['caption_gambar'] : ''; 
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=berita" method="POST" class="space-y-6">
            <input type="hidden" name="id_berita" value="<?= $id_berita ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Artikel / Pengumuman <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" value="<?= htmlspecialchars($judul) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 outline-none" placeholder="Masukkan judul berita">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none">
                                <option value="">-- Pilih Kategori --</option>
                                <?php 
                                foreach($list_kat as $lk) {
                                    $sel = ($kategori == $lk) ? 'selected' : '';
                                    echo "<option value='$lk' $sel>$lk</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Publikasi</label>
                            <input type="date" name="tanggal" value="<?= $tanggal ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Isi Konten Artikel <span class="text-red-500">*</span></label>
                        <textarea name="isi" rows="10" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none resize-y" placeholder="Tuliskan isi artikel..."><?= htmlspecialchars($isi) ?></textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-brand-50/50 p-6 rounded-xl border border-brand-100 h-full">
                        <label class="block text-sm font-bold text-brand-900 mb-3"><i class="fa-solid fa-link mr-1"></i> Tautan Gambar Sampul <span class="text-red-500">*</span></label>
                        
                        <input type="url" name="gambar" value="<?= htmlspecialchars($gambar) ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none mb-4" placeholder="Link Google Drive / Image URL">
                        
                        <?php if(!empty($gambar)): ?>
                        <?php $img_preview_form = getMediaThumbnail($gambar); ?>
                        <div class="w-full h-40 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                        </div>
                        <?php endif; ?>
                        
                        <label class="block text-sm font-bold text-brand-900 mb-2"><i class="fa-solid fa-closed-captioning mr-1"></i> Keterangan / Deskripsi Foto</label>
                        <textarea name="caption_gambar" rows="3" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 outline-none resize-none mb-4" placeholder="Tulis deskripsi untuk foto di atas (Maks. 2 kalimat)..."><?= htmlspecialchars($caption_gambar) ?></textarea>
                        
                        <div class="space-y-3 text-xs text-brand-700 mt-4">
                            <p class="font-bold border-b border-brand-200 pb-1">Panduan Gambar:</p>
                            <ul class="list-disc pl-4 space-y-2">
                                <li>Upload foto ke <b>Google Drive</b>.</li>
                                <li>Ubah hak akses menjadi <b>"Siapa saja yang memiliki link"</b>.</li>
                                <li>Salin dan tempel link tersebut.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-8">
                <a href="?modul=berita" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_berita" class="px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Publikasi
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>