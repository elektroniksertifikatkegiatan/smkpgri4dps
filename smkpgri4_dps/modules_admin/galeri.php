<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/galeri.php
 * FUNGSI: CRUD Galeri dengan Kategori Lengkap & Fitur Custom Thumbnail (Anti-Blokir Sosmed).
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// AUTO-BUILDER: PASTIKAN KOLOM THUMBNAIL TERSEDIA DI DB
// ==========================================
try { $pdo->exec("ALTER TABLE galeri ADD COLUMN thumbnail TEXT AFTER gambar"); } catch (Exception $e) {}

// ==========================================
// DAFTAR KATEGORI GLOBAL
// ==========================================
$list_kat = [
    "Kurikulum", "Kesiswaan", "Sarpras", "Humas", 
    "Multimedia", "Perhotelan", "Kuliner", "Lainnya"
];

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'foto'; 
$kat = isset($_GET['kat']) ? $_GET['kat'] : ''; 
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; 

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK MENJADI GAMBAR THUMBNAIL
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/300x200?text=Tanpa+Media'; 

        $id = '';
        // Cek apakah ini link Google Drive
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        }

        if (!empty($id)) {
            return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w500";
        }

        // Cek apakah ini link YouTube
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match)) {
            return "https://img.youtube.com/vi/" . $match[1] . "/mqdefault.jpg";
        }
        
        // Ikon cadangan untuk Sosmed jika tidak ada custom thumbnail
        if (stripos($url, 'tiktok.com') !== false) return 'https://ui-avatars.com/api/?name=TikTok&background=000000&color=fff&size=512';
        if (stripos($url, 'instagram.com') !== false) return 'https://ui-avatars.com/api/?name=Instagram&background=E1306C&color=fff&size=512';
        if (stripos($url, 'facebook.com') !== false || stripos($url, 'fb.watch') !== false) return 'https://ui-avatars.com/api/?name=Facebook&background=1877F2&color=fff&size=512';

        return htmlspecialchars($url);
    }
}

// ==========================================
// PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $kembali_tab = isset($_GET['tab']) ? $_GET['tab'] : 'foto';
    try {
        $pdo->prepare("DELETE FROM galeri WHERE id = ?")->execute([$id_hapus]);
        echo "<script>window.location.href = '?modul=galeri&tab={$kembali_tab}';</script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// PROSES SIMPAN (TAMBAH/EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_galeri'])) {
    $jenis = $_POST['jenis']; 
    $caption = $_POST['caption']; 
    $kategori = $_POST['kategori']; 
    $link = trim($_POST['link_media']); 
    $thumbnail = trim($_POST['thumbnail']); // Tangkap input thumbnail baru
    $id_edit = (int)$_POST['id_galeri'];
    
    try {
        if ($id_edit == 0) {
            $pdo->prepare("INSERT INTO galeri (jenis, caption, kategori, gambar, thumbnail) VALUES (?, ?, ?, ?, ?)")->execute([$jenis, $caption, $kategori, $link, $thumbnail]);
            echo "<script>alert('Media berhasil ditambahkan!'); window.location.href='?modul=galeri&tab={$jenis}';</script>";
        } else {
            $pdo->prepare("UPDATE galeri SET jenis=?, caption=?, kategori=?, gambar=?, thumbnail=? WHERE id=?")->execute([$jenis, $caption, $kategori, $link, $thumbnail, $id_edit]);
            echo "<script>alert('Perubahan berhasil disimpan!'); window.location.href='?modul=galeri&tab={$jenis}';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Arsip <span class="text-indigo-500">Galeri SMK</span></h2>
        <p class="text-gray-500 text-sm mt-1">Organisir dokumentasi berdasarkan bidang dan kompetensi keahlian.</p>
    </div>
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=galeri&act=tambah&tab=<?= $tab ?>" class="bg-indigo-500 text-white px-6 py-2.5 rounded-xl font-bold shadow-md hover:bg-indigo-600 transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus mr-1"></i> Tambah Media
        </a>
    <?php endif; ?>
</div>

<?php 
// ==========================================
// TAMPILAN 1: DAFTAR GALERI
// ==========================================
if ($act == 'tampil'): 
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="flex border-b border-gray-100 bg-slate-50/50">
            <a href="?modul=galeri&tab=foto" class="flex-1 py-4 text-center font-bold text-sm transition-colors <?= ($tab == 'foto') ? 'text-indigo-600 border-b-2 border-indigo-600 bg-white' : 'text-gray-500 hover:text-indigo-500 hover:bg-white' ?>">
                <i class="fa-regular fa-images mr-2"></i> GALERI FOTO
            </a>
            <a href="?modul=galeri&tab=video" class="flex-1 py-4 text-center font-bold text-sm transition-colors <?= ($tab == 'video') ? 'text-indigo-600 border-b-2 border-indigo-600 bg-white' : 'text-gray-500 hover:text-indigo-500 hover:bg-white' ?>">
                <i class="fa-brands fa-youtube mr-2"></i> GALERI VIDEO
            </a>
        </div>

        <div class="p-6 bg-white border-b border-gray-100">
            <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
                <input type="hidden" name="modul" value="galeri">
                <input type="hidden" name="tab" value="<?= $tab ?>">
                
                <div class="flex-1 relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="fa-solid fa-search"></i></span>
                    <input type="text" name="search" value="<?= $search ?>" placeholder="Cari keterangan / caption..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl focus:border-indigo-500 outline-none text-sm">
                </div>
                
                <div class="md:w-64">
                    <select name="kat" onchange="this.form.submit()" class="w-full px-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl focus:border-indigo-500 outline-none text-sm font-semibold text-gray-700 cursor-pointer">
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
                    <a href="?modul=galeri&tab=<?= $tab ?>" class="bg-red-50 hover:bg-red-100 text-red-500 px-4 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center justify-center">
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
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-48">Media Preview</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Keterangan</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Kategori</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $sql = "SELECT * FROM galeri WHERE jenis = :jenis";
                    $params = [':jenis' => $tab];
                    
                    if (!empty($kat)) { $sql .= " AND kategori = :kat"; $params[':kat'] = $kat; }
                    if (!empty($search)) { $sql .= " AND caption LIKE :search"; $params[':search'] = "%$search%"; }
                    $sql .= " ORDER BY id DESC";
                    
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $no = 1;
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            // Logika Prioritas: Cek Custom Thumbnail dulu, jika kosong baru tarik otomatis dari Link Utama
                            $raw_thumb_url = !empty($row['thumbnail']) ? $row['thumbnail'] : $row['gambar'];
                            $thumb = getMediaThumbnail($raw_thumb_url);
                            $is_video = ($row['jenis'] == 'video');
                    ?>
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-4 text-center align-middle"><?= $no++ ?></td>
                        <td class="px-6 py-4">
                            <a href="<?= htmlspecialchars($row['gambar']) ?>" target="_blank" class="block w-32 h-20 rounded-lg bg-gray-200 overflow-hidden border border-gray-300 shadow-sm relative group-hover:shadow-md transition-all">
                                <img src="<?= $thumb ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://via.placeholder.com/300x200?text=Format+Error'">
                                <?php if($is_video): ?>
                                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                    <i class="fa-solid fa-play text-white text-2xl drop-shadow-md"></i>
                                </div>
                                <?php endif; ?>
                            </a>
                        </td>
                        <td class="px-6 py-4 font-bold text-dark group-hover:text-indigo-500 transition-colors align-middle"><?= htmlspecialchars($row['caption']) ?></td>
                        <td class="px-6 py-4 align-middle">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-[11px] font-bold rounded-full border border-indigo-100 uppercase"><?= htmlspecialchars($row['kategori']) ?></span>
                        </td>
                        <td class="px-6 py-4 text-center align-middle">
                            <div class="flex justify-center gap-2">
                                <a href="?modul=galeri&act=edit&id=<?= $row['id'] ?>&tab=<?= $tab ?>" class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-500 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-colors" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <a href="?modul=galeri&hapus=<?= $row['id'] ?>&tab=<?= $tab ?>" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" onclick="return confirm('Hapus media ini?')"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-12 text-center text-gray-500"><div class="text-4xl mb-3 text-gray-300"><i class="fa-regular fa-folder-open"></i></div>Belum ada data di kategori ini.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

<?php 
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT
// ==========================================
elseif ($act == 'tambah' || $act == 'edit'): 
    $judul_form = ($act == 'tambah') ? "Unggah Media Baru" : "Edit Keterangan Media";
    
    $id_galeri = 0; $caption = ''; $kategori = ''; $link_media = ''; $thumbnail_link = ''; $jenis = isset($_GET['tab']) ? $_GET['tab'] : 'foto';
    
    if($act == 'edit'){
        $d = $pdo->prepare("SELECT * FROM galeri WHERE id = ?");
        $d->execute([$_GET['id']]);
        $r = $d->fetch();
        if($r) {
            $id_galeri = $r['id']; $caption = $r['caption']; $kategori = $r['kategori']; $link_media = $r['gambar']; $thumbnail_link = $r['thumbnail'] ?? ''; $jenis = $r['jenis'];
        }
    }
?>
    <div class="bg-white rounded-2xl p-6 md:p-8 border border-gray-100 shadow-sm">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=galeri" method="POST" class="space-y-6">
            <input type="hidden" name="id_galeri" value="<?= $id_galeri ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Jenis Media <span class="text-red-500">*</span></label>
                            <select name="jenis" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl font-bold text-indigo-600 focus:border-indigo-500 outline-none">
                                <option value="foto" <?= ($jenis == 'foto')?'selected':'' ?>>🖼️ FOTO</option>
                                <option value="video" <?= ($jenis == 'video')?'selected':'' ?>>🎥 VIDEO</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Kategori <span class="text-red-500">*</span></label>
                            <select name="kategori" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-indigo-500 outline-none">
                                <option value="">-- Pilih --</option>
                                <?php 
                                foreach($list_kat as $lk) {
                                    $sel = ($kategori == $lk) ? 'selected' : '';
                                    echo "<option value='$lk' $sel>$lk</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2 text-gray-700">Keterangan / Caption <span class="text-red-500">*</span></label>
                        <textarea name="caption" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-indigo-500 outline-none resize-none" required placeholder="Tuliskan keterangan mengenai foto/video ini..."><?= htmlspecialchars($caption) ?></textarea>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-indigo-50/50 p-6 rounded-xl border border-indigo-100 h-full">
                        <label class="block text-sm font-bold text-indigo-900 mb-2"><i class="fa-solid fa-link mr-1"></i> Tautan Media Asli <span class="text-red-500">*</span></label>
                        <p class="text-xs text-indigo-700 mb-3">Link Instagram, TikTok, YouTube, atau Folder Google Drive.</p>
                        <input type="url" name="link_media" value="<?= htmlspecialchars($link_media) ?>" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 outline-none mb-6" required placeholder="https://...">
                        
                        <label class="block text-sm font-bold text-indigo-900 mb-2"><i class="fa-solid fa-image mr-1"></i> Link Foto Sampul / Thumbnail (Opsional)</label>
                        <p class="text-xs text-indigo-700 mb-3">Upload *Screenshot* video ke Google Drive dan paste linknya di sini untuk menghindari blokir gambar dari Sosmed.</p>
                        <input type="url" name="thumbnail" value="<?= htmlspecialchars($thumbnail_link) ?>" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 outline-none mb-4" placeholder="Link Google Drive Foto Sampul...">

                        <?php if(!empty($link_media) || !empty($thumbnail_link)): ?>
                        <?php 
                            $raw_preview_url = !empty($thumbnail_link) ? $thumbnail_link : $link_media;
                            $img_preview_form = getMediaThumbnail($raw_preview_url); 
                        ?>
                        <div class="w-full h-40 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative mt-4">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                            <?php if($jenis == 'video'): ?>
                                <div class="absolute inset-0 flex items-center justify-center bg-black/30"><i class="fa-solid fa-play text-white text-4xl"></i></div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100 mt-6">
                <a href="?modul=galeri&tab=<?= $jenis ?>" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_galeri" class="px-8 py-3 bg-indigo-500 hover:bg-indigo-600 text-white rounded-xl font-bold shadow-md shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5"><i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Media</button>
            </div>
        </form>
    </div>
<?php endif; ?>