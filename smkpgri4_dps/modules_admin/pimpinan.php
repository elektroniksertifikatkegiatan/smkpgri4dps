<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/pimpinan.php
 * FUNGSI: Mengelola Data Sambutan Pimpinan (Kepala Sekolah, Ketua Yayasan, dll).
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// AUTO-BUILDER: PASTIKAN TABEL PIMPINAN TERSEDIA DI DB
// ==========================================
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS pimpinan (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama_pimpinan VARCHAR(255) NOT NULL,
        jabatan VARCHAR(255) NOT NULL,
        pesan_sambutan TEXT,
        foto_pimpinan TEXT
    )");
} catch (Exception $e) {}

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR THUMBNAIL
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://ui-avatars.com/api/?name=Pimpinan&background=f97316&color=fff'; 
        $id = '';
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        
        if (!empty($id)) return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w500";
        return htmlspecialchars($url);
    }
}

// ==========================================
// PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    try {
        $pdo->prepare("DELETE FROM pimpinan WHERE id = ?")->execute([$id_hapus]);
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({icon: 'success', title: 'Terhapus!', text: 'Data pimpinan berhasil dihapus.', confirmButtonColor: '#f97316'})
                    .then(() => { window.location.href='?modul=pimpinan'; });
                });
              </script>";
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// PROSES SIMPAN (TAMBAH/EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_pimpinan'])) {
    $nama_pimpinan = htmlspecialchars($_POST['nama_pimpinan']);
    $jabatan = htmlspecialchars($_POST['jabatan']); 
    $pesan_sambutan = $_POST['pesan_sambutan']; 
    $foto_pimpinan = trim($_POST['foto_pimpinan']); 
    $id_edit = (int)$_POST['id_pimpinan'];
    
    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO pimpinan (nama_pimpinan, jabatan, pesan_sambutan, foto_pimpinan) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama_pimpinan, $jabatan, $pesan_sambutan, $foto_pimpinan]);
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({icon: 'success', title: 'Berhasil!', text: 'Data pimpinan baru berhasil ditambahkan.', confirmButtonColor: '#f97316'})
                        .then(() => { window.location.href='?modul=pimpinan'; });
                    });
                  </script>";
        } else {
            $stmt = $pdo->prepare("UPDATE pimpinan SET nama_pimpinan=?, jabatan=?, pesan_sambutan=?, foto_pimpinan=? WHERE id=?");
            $stmt->execute([$nama_pimpinan, $jabatan, $pesan_sambutan, $foto_pimpinan, $id_edit]);
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({icon: 'success', title: 'Tersimpan!', text: 'Perubahan data pimpinan berhasil disimpan.', confirmButtonColor: '#f97316'})
                        .then(() => { window.location.href='?modul=pimpinan'; });
                    });
                  </script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-brand-500">Sambutan Pimpinan</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola profil dan pesan sambutan dari Kepala Sekolah, Ketua Yayasan, atau tokoh penting lainnya.</p>
    </div>
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=pimpinan&act=tambah" class="bg-brand-500 text-white px-6 py-2.5 rounded-xl font-bold shadow-md shadow-brand-500/30 hover:bg-brand-600 transition-all transform hover:-translate-y-0.5 flex items-center">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Pimpinan
        </a>
    <?php endif; ?>
</div>

<?php 
// ==========================================
// TAMPILAN 1: DAFTAR PIMPINAN
// ==========================================
if ($act == 'tampil'): 
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-center w-16">No</th>
                        <th class="px-6 py-4 font-semibold w-24">Foto</th>
                        <th class="px-6 py-4 font-semibold">Nama Pimpinan</th>
                        <th class="px-6 py-4 font-semibold">Jabatan/Posisi</th>
                        <th class="px-6 py-4 font-semibold w-1/3">Kutipan Sambutan</th>
                        <th class="px-6 py-4 font-semibold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-50">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM pimpinan ORDER BY id ASC");
                    $no = 1;
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            $foto_thumb = getMediaThumbnail($row['foto_pimpinan']);
                    ?>
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 text-center align-middle font-medium"><?= $no++ ?></td>
                        <td class="px-6 py-4 align-middle">
                            <div class="w-12 h-12 rounded-full overflow-hidden bg-gray-100 border-2 border-white shadow-sm">
                                <img src="<?= $foto_thumb ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://ui-avatars.com/api/?name=User&background=f97316&color=fff'">
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-dark align-middle"><?= htmlspecialchars($row['nama_pimpinan']) ?></td>
                        <td class="px-6 py-4 align-middle">
                            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 font-bold text-[11px] rounded-full uppercase tracking-wider border border-blue-100">
                                <?= htmlspecialchars($row['jabatan']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 align-middle text-gray-500 italic">
                            <div class="line-clamp-2">"<?= htmlspecialchars(strip_tags($row['pesan_sambutan'])) ?>"</div>
                        </td>
                        <td class="px-6 py-4 text-center align-middle">
                            <div class="flex justify-center gap-2">
                                <a href="?modul=pimpinan&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit"><i class="fa-solid fa-pen text-xs"></i></a>
                                <a href="?modul=pimpinan&hapus=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" onclick="return confirm('Yakin ingin menghapus data sambutan ini?')" title="Hapus"><i class="fa-solid fa-trash text-xs"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else {
                        echo '<tr><td colspan="6" class="px-6 py-12 text-center text-gray-500"><div class="text-4xl mb-3 text-gray-200"><i class="fa-solid fa-user-tie"></i></div>Belum ada data Pimpinan. Silakan tambahkan baru.</td></tr>';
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
    $judul_form = ($act == 'tambah') ? "Tambah Data Pimpinan Baru" : "Edit Data Pimpinan";
    
    $id_pimpinan = 0; 
    $nama_pimpinan = ''; 
    $jabatan = ''; 
    $pesan_sambutan = ''; 
    $foto_pimpinan = '';
    
    if($act == 'edit' && isset($_GET['id'])){
        $d = $pdo->prepare("SELECT * FROM pimpinan WHERE id = ?");
        $d->execute([$_GET['id']]);
        $r = $d->fetch(PDO::FETCH_ASSOC);
        if($r) {
            $id_pimpinan = $r['id']; 
            $nama_pimpinan = $r['nama_pimpinan']; 
            $jabatan = $r['jabatan']; 
            $pesan_sambutan = $r['pesan_sambutan']; 
            $foto_pimpinan = $r['foto_pimpinan'];
        }
    }
?>
    <div class="bg-white rounded-2xl p-6 md:p-8 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
            <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-500 flex items-center justify-center text-lg"><i class="fa-solid fa-user-pen"></i></div>
            <h3 class="text-xl font-bold text-dark"><?= $judul_form ?></h3>
        </div>
        
        <form action="?modul=pimpinan" method="POST" class="space-y-6">
            <input type="hidden" name="id_pimpinan" value="<?= $id_pimpinan ?>">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_pimpinan" value="<?= htmlspecialchars($nama_pimpinan) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none transition-colors" placeholder="Contoh: Drs. I Wayan Budi, M.Pd">
                        </div>
                        <div>
                            <label class="block text-sm font-bold mb-2 text-gray-700">Titel / Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" name="jabatan" value="<?= htmlspecialchars($jabatan) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none transition-colors" placeholder="Contoh: Kepala Sekolah / Ketua Yayasan">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold mb-2 text-gray-700">Teks Pesan Sambutan <span class="text-red-500">*</span></label>
                        <textarea name="pesan_sambutan" rows="10" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none transition-colors resize-y leading-relaxed" placeholder="Tuliskan pesan sambutan di sini... Anda bisa menggunakan spasi/enter untuk membuat paragraf baru."><?= htmlspecialchars($pesan_sambutan) ?></textarea>
                    </div>
                </div>
                
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100">
                        <label class="block text-sm font-bold text-blue-900 mb-2"><i class="fa-solid fa-link mr-1 text-blue-500"></i> Tautan Foto Pimpinan</label>
                        <p class="text-xs text-blue-700 mb-4 leading-relaxed">Upload pas foto berformat portrait (tegak) ke Google Drive, atur akses link ke "Siapa saja", lalu tempel di bawah ini.</p>
                        
                        <input type="url" name="foto_pimpinan" id="input_foto" value="<?= htmlspecialchars($foto_pimpinan) ?>" class="w-full px-4 py-3 bg-white border border-blue-200 rounded-xl focus:border-blue-500 outline-none text-sm mb-4" placeholder="https://drive.google.com/file/d/...">
                        
                        <div class="w-full aspect-[3/4] bg-gray-200 rounded-xl overflow-hidden border-4 border-white shadow-md relative group">
                            <?php $preview_foto = getMediaThumbnail($foto_pimpinan); ?>
                            <img src="<?= $preview_foto ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://ui-avatars.com/api/?name=Foto&background=cbd5e1&color=fff'">
                            <div class="absolute inset-0 bg-dark/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="text-white text-xs font-bold px-3 py-1 bg-black/50 rounded-full">Preview Area</span>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="?modul=pimpinan" class="px-6 py-3 bg-white border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 hover:border-gray-300 transition-colors shadow-sm">Batal</a>
                <button type="submit" name="simpan_pimpinan" class="px-8 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>