<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/pegawai.php
 * FUNGSI: CRUD Data Tenaga Kependidikan (Pegawai/TU) via Link (Google Drive / Cloud) dengan Smart Preview.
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
        $stmt = $pdo->prepare("DELETE FROM pegawai WHERE id = ?");
        $stmt->execute([$id_hapus]);
        
        echo "<script>
                alert('Data pegawai berhasil dihapus!');
                window.location.href = '?modul=pegawai';
              </script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_pegawai'])) {
    $nip_nik      = htmlspecialchars($_POST['nip_nik']);
    $nama_pegawai = htmlspecialchars($_POST['nama_pegawai']);
    $jabatan      = htmlspecialchars($_POST['jabatan']);
    $divisi       = htmlspecialchars($_POST['divisi']); 
    $foto         = $_POST['foto']; // Link URL gambar
    $id_edit      = isset($_POST['id_pegawai']) ? (int)$_POST['id_pegawai'] : 0;
    
    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO pegawai (nip_nik, nama_pegawai, jabatan, divisi, foto) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nip_nik, $nama_pegawai, $jabatan, $divisi, $foto]);
            echo "<script>alert('Data pegawai baru berhasil ditambahkan!'); window.location.href='?modul=pegawai';</script>";
        } else {
            $stmt = $pdo->prepare("UPDATE pegawai SET nip_nik=?, nama_pegawai=?, jabatan=?, divisi=?, foto=? WHERE id=?");
            $stmt->execute([$nip_nik, $nama_pegawai, $jabatan, $divisi, $foto, $id_edit]);
            echo "<script>alert('Perubahan data pegawai berhasil disimpan!'); window.location.href='?modul=pegawai';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-blue-500">Pegawai (Cloud)</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola data profil staf dan tenaga kependidikan menggunakan link foto Google Drive.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=pegawai&act=tambah" class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Pegawai Baru
        </a>
    <?php else: ?>
        <a href="?modul=pegawai" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR PEGAWAI
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Profil Pegawai</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">NIP / NIK</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Jabatan & Divisi</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM pegawai ORDER BY id DESC");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // Eksekusi Mesin Pintar untuk link gambar
                            $img_preview = getMediaThumbnail($row['foto']);
                            // Jika link kosong, gunakan inisial nama
                            if (empty($img_preview)) {
                                $img_preview = 'https://ui-avatars.com/api/?name=' . urlencode($row['nama_pegawai']) . '&background=random&color=fff';
                            }
                            
                            // Tampilan Kategori Divisi
                            $divisi_label = '';
                            $badge_class = 'bg-blue-50 text-blue-600 border-blue-100'; // Default
                            
                            if($row['divisi'] == 'tu') { $divisi_label = 'Tata Usaha'; }
                            elseif($row['divisi'] == 'perpustakaan') { $divisi_label = 'Perpustakaan'; $badge_class = 'bg-purple-50 text-purple-600 border-purple-100'; }
                            elseif($row['divisi'] == 'laboran') { $divisi_label = 'Laboratorium'; $badge_class = 'bg-brand-50 text-brand-600 border-brand-100'; }
                            elseif($row['divisi'] == 'keamanan') { $divisi_label = 'Keamanan/Kebersihan'; $badge_class = 'bg-slate-100 text-slate-600 border-slate-200'; }
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden border-2 border-white shadow-sm">
                                        <img src="<?= $img_preview ?>" class="w-full h-full object-cover object-top" alt="Foto" onerror="this.src='https://ui-avatars.com/api/?name=Error'">
                                    </div>
                                    <div>
                                        <p class="font-bold text-dark group-hover:text-blue-500 transition-colors"><?= htmlspecialchars($row['nama_pegawai']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-gray-500"><?= !empty($row['nip_nik']) ? htmlspecialchars($row['nip_nik']) : '-' ?></td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800 mb-1"><?= htmlspecialchars($row['jabatan']) ?></p>
                                <span class="px-2 py-0.5 text-xs font-semibold rounded border <?= $badge_class ?>">
                                    <?= $divisi_label ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=pegawai&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=pegawai&hapus=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data pegawai ini?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada data pegawai. Silakan tambah data baru.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
}
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT PEGAWAI
// ==========================================
elseif ($act == 'tambah' || $act == 'edit') {
    $judul_form = ($act == 'tambah') ? "Tambah Data Pegawai Baru" : "Edit Data Pegawai";
    
    // Inisialisasi variabel kosong
    $id_pegawai = '';
    $nip_nik = '';
    $nama_pegawai = '';
    $jabatan = '';
    $divisi = '';
    $foto = '';
    
    // Jika Edit, ambil data dari database
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_pegawai = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM pegawai WHERE id = ?");
        $stmt->execute([$id_pegawai]);
        $data = $stmt->fetch();
        
        if ($data) {
            $nip_nik = $data['nip_nik'];
            $nama_pegawai = $data['nama_pegawai'];
            $jabatan = $data['jabatan'];
            $divisi = $data['divisi'];
            $foto = $data['foto'];
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=pegawai" method="POST" class="space-y-6">
            <input type="hidden" name="id_pegawai" value="<?= $id_pegawai ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIP / NIK</label>
                            <input type="text" name="nip_nik" value="<?= htmlspecialchars($nip_nik) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-colors outline-none" placeholder="Masukkan NIP atau NIK">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_pegawai" value="<?= htmlspecialchars($nama_pegawai) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-colors outline-none" placeholder="Contoh: Bpk. Wayan Contoh">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan / Tugas Spesifik <span class="text-red-500">*</span></label>
                        <input type="text" name="jabatan" value="<?= htmlspecialchars($jabatan) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-colors outline-none" placeholder="Contoh: Staf Administrasi, Keamanan, dll.">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Divisi <span class="text-red-500">*</span></label>
                        <select name="divisi" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-colors outline-none">
                            <option value="">-- Pilih Divisi --</option>
                            <option value="tu" <?= ($divisi == 'tu') ? 'selected' : '' ?>>Tata Usaha (TU)</option>
                            <option value="perpustakaan" <?= ($divisi == 'perpustakaan') ? 'selected' : '' ?>>Perpustakaan</option>
                            <option value="laboran" <?= ($divisi == 'laboran') ? 'selected' : '' ?>>Laboratorium / Teknisi</option>
                            <option value="keamanan" <?= ($divisi == 'keamanan') ? 'selected' : '' ?>>Keamanan & Kebersihan</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-blue-50/50 p-6 rounded-xl border border-blue-100 h-full">
                        <label class="block text-sm font-bold text-blue-900 mb-3"><i class="fa-solid fa-link mr-1"></i> Link Pasfoto (Google Drive)</label>
                        
                        <input type="url" name="foto" value="<?= htmlspecialchars($foto) ?>" class="w-full px-4 py-3 bg-white border border-blue-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors outline-none mb-4" placeholder="https://...">
                        
                        <?php if(!empty($foto)): ?>
                        <?php $img_preview_form = getMediaThumbnail($foto); ?>
                        <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                        </div>
                        <?php endif; ?>

                        <div class="space-y-3 text-xs text-blue-700">
                            <p class="font-bold border-b border-blue-200 pb-1">Panduan Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-2">
                                <li>Upload pasfoto ke Google Drive, atur hak akses "Siapa saja yang memiliki link".</li>
                                <li><b>Biarkan kosong</b> jika pegawai belum memiliki foto. Sistem otomatis membuat avatar inisial.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-6">
                <a href="?modul=pegawai" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_pegawai" class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white rounded-xl font-bold shadow-md shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Pegawai
                </button>
            </div>
            
        </form>
    </div>
<?php
}
?>