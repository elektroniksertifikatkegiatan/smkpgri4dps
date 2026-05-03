<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/guru.php
 * FUNGSI: CRUD Data Tenaga Pendidik (Guru) via Link (Google Drive / Cloud) dengan Smart Preview.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR (SMART THUMBNAIL)
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return ''; // Jika kosong, kembalikan string kosong agar bisa pakai UI-Avatars
        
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
        $stmt = $pdo->prepare("DELETE FROM guru WHERE id = ?");
        $stmt->execute([$id_hapus]);
        
        echo "<script>
                alert('Data guru berhasil dihapus!');
                window.location.href = '?modul=guru';
              </script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_guru'])) {
    $nip        = htmlspecialchars($_POST['nip']);
    $nama_guru  = htmlspecialchars($_POST['nama_guru']);
    $mapel      = htmlspecialchars($_POST['mapel']);
    $kategori   = htmlspecialchars($_POST['kategori']); 
    $foto       = $_POST['foto']; // Link URL gambar
    $id_edit    = isset($_POST['id_guru']) ? (int)$_POST['id_guru'] : 0;
    
    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO guru (nip, nama_guru, mapel, kategori, foto) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nip, $nama_guru, $mapel, $kategori, $foto]);
            echo "<script>alert('Data guru baru berhasil ditambahkan!'); window.location.href='?modul=guru';</script>";
        } else {
            $stmt = $pdo->prepare("UPDATE guru SET nip=?, nama_guru=?, mapel=?, kategori=?, foto=? WHERE id=?");
            $stmt->execute([$nip, $nama_guru, $mapel, $kategori, $foto, $id_edit]);
            echo "<script>alert('Perubahan data guru berhasil disimpan!'); window.location.href='?modul=guru';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-brand-500">Guru (Cloud)</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola data profil dan mata pelajaran dengan pasfoto dari link Google Drive.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=guru&act=tambah" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Guru Baru
        </a>
    <?php else: ?>
        <a href="?modul=guru" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR GURU
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Profil Guru</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">NIP / NUPTK</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Mata Pelajaran</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM guru ORDER BY id DESC");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // Eksekusi Mesin Pintar untuk link gambar
                            $img_preview = getMediaThumbnail($row['foto']);
                            if (empty($img_preview)) {
                                $img_preview = 'https://ui-avatars.com/api/?name=' . urlencode($row['nama_guru']) . '&background=random&color=fff';
                            }
                            
                            // Tampilan Kategori Mapel
                            $badge_class = ($row['kategori'] == 'produktif') ? 'bg-orange-50 text-orange-600 border-orange-100' : 'bg-blue-50 text-blue-600 border-blue-100';
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden border-2 border-white shadow-sm">
                                        <img src="<?= $img_preview ?>" class="w-full h-full object-cover object-top" alt="Foto" onerror="this.src='https://ui-avatars.com/api/?name=Error'">
                                    </div>
                                    <div>
                                        <p class="font-bold text-dark group-hover:text-brand-500 transition-colors"><?= htmlspecialchars($row['nama_guru']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-gray-500"><?= !empty($row['nip']) ? htmlspecialchars($row['nip']) : '-' ?></td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full border <?= $badge_class ?>">
                                    <?= htmlspecialchars($row['mapel']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=guru&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=guru&hapus=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru ini?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data guru. Silakan tambah data baru.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT GURU
// ==========================================
elseif ($act == 'tambah' || $act == 'edit') {
    $judul_form = ($act == 'tambah') ? "Tambah Data Guru Baru" : "Edit Data Guru";
    
    // Inisialisasi variabel kosong
    $id_guru = '';
    $nip = '';
    $nama_guru = '';
    $mapel = '';
    $kategori = '';
    $foto = '';
    
    // Jika Edit, ambil data dari database
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_guru = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM guru WHERE id = ?");
        $stmt->execute([$id_guru]);
        $data = $stmt->fetch();
        
        if ($data) {
            $nip = $data['nip'];
            $nama_guru = $data['nama_guru'];
            $mapel = $data['mapel'];
            $kategori = $data['kategori'];
            $foto = $data['foto'];
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=guru" method="POST" class="space-y-6">
            <input type="hidden" name="id_guru" value="<?= $id_guru ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIP / NUPTK</label>
                            <input type="text" name="nip" value="<?= htmlspecialchars($nip) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Biarkan kosong jika tidak ada">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_guru" value="<?= htmlspecialchars($nama_guru) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: I Putu Contoh, S.Pd.">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Mata Pelajaran yang Diampu <span class="text-red-500">*</span></label>
                        <input type="text" name="mapel" value="<?= htmlspecialchars($mapel) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: Matematika, Produktif Perhotelan, dll.">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Guru <span class="text-red-500">*</span></label>
                        <select name="kategori" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="umum" <?= ($kategori == 'umum') ? 'selected' : '' ?>>Mata Pelajaran Umum (Normatif/Adaptif)</option>
                            <option value="produktif" <?= ($kategori == 'produktif') ? 'selected' : '' ?>>Mata Pelajaran Kejuruan (Produktif)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-brand-50/50 p-6 rounded-xl border border-brand-100 h-full">
                        <label class="block text-sm font-bold text-brand-900 mb-3"><i class="fa-solid fa-link mr-1"></i> Link Pasfoto (Google Drive)</label>
                        
                        <input type="url" name="foto" value="<?= htmlspecialchars($foto) ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-colors outline-none mb-4" placeholder="https://...">
                        
                        <?php if(!empty($foto)): ?>
                        <?php $img_preview_form = getMediaThumbnail($foto); ?>
                        <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                        </div>
                        <?php endif; ?>

                        <div class="space-y-3 text-xs text-brand-700">
                            <p class="font-bold border-b border-brand-200 pb-1">Panduan Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-2">
                                <li>Upload pasfoto ke Google Drive, atur hak akses "Siapa saja yang memiliki link".</li>
                                <li><b>Biarkan kosong</b> jika guru belum memiliki foto. Sistem otomatis membuat avatar inisial.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-6">
                <a href="?modul=guru" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_guru" class="px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Guru
                </button>
            </div>
            
        </form>
    </div>
<?php
}
?>