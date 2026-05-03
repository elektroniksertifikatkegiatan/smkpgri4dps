<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/bk.php
 * FUNGSI: CRUD Profil Konselor (BK) dengan Fitur Direct WhatsApp & Smart Preview Cloud.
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
        $stmt = $pdo->prepare("DELETE FROM bk WHERE id = ?");
        $stmt->execute([$id_hapus]);
        echo "<script>alert('Data konselor berhasil dihapus!'); window.location.href = '?modul=bk';</script>";
        exit;
    } catch(PDOException $e) {
        echo "<script>alert('Gagal menghapus: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_bk'])) {
    $nip          = htmlspecialchars($_POST['nip']);
    $nama_guru    = htmlspecialchars($_POST['nama_guru']);
    $jabatan      = htmlspecialchars($_POST['jabatan']);
    $spesialisasi = htmlspecialchars($_POST['spesialisasi']); 
    $foto         = $_POST['foto']; 
    $id_edit      = isset($_POST['id_bk']) ? (int)$_POST['id_bk'] : 0;
    
    // FORMATTING NOMOR WHATSAPP (Auto ubah 08 jadi 628 dan hapus karakter non-angka)
    $wa_raw = preg_replace('/[^0-9]/', '', $_POST['whatsapp']);
    if (substr($wa_raw, 0, 1) == '0') {
        $whatsapp = '62' . substr($wa_raw, 1);
    } elseif (substr($wa_raw, 0, 2) == '62') {
        $whatsapp = $wa_raw;
    } else {
        $whatsapp = $wa_raw; // Fallback jika format asing
    }
    
    try {
        if ($id_edit == 0) {
            $stmt = $pdo->prepare("INSERT INTO bk (nip, nama_guru, jabatan, spesialisasi, whatsapp, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nip, $nama_guru, $jabatan, $spesialisasi, $whatsapp, $foto]);
            echo "<script>alert('Konselor baru berhasil ditambahkan!'); window.location.href='?modul=bk';</script>";
        } else {
            $stmt = $pdo->prepare("UPDATE bk SET nip=?, nama_guru=?, jabatan=?, spesialisasi=?, whatsapp=?, foto=? WHERE id=?");
            $stmt->execute([$nip, $nama_guru, $jabatan, $spesialisasi, $whatsapp, $foto, $id_edit]);
            echo "<script>alert('Perubahan data konselor disimpan!'); window.location.href='?modul=bk';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Kesalahan: Pastikan Anda sudah menjalankan query ALTER TABLE whatsapp. Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-emerald-500">Konselor BK (Cloud)</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola data profil guru BK lengkap dengan integrasi tombol Direct Chat WhatsApp.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=bk&act=tambah" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Konselor Baru
        </a>
    <?php else: ?>
        <a href="?modul=bk" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR KONSELOR BK
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Profil Konselor</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Jabatan & Spesialisasi</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">Kontak WA</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM bk ORDER BY id DESC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        // Eksekusi Mesin Pintar untuk link gambar
                        $img_preview = getMediaThumbnail($row['foto']);
                        if (empty($img_preview)) {
                            $img_preview = 'https://ui-avatars.com/api/?name=' . urlencode($row['nama_guru']) . '&background=10b981&color=fff';
                        }
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center align-middle"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden border border-emerald-200 shadow-sm">
                                        <img src="<?= $img_preview ?>" class="w-full h-full object-cover object-top" alt="Foto" onerror="this.src='https://ui-avatars.com/api/?name=Error&background=10b981&color=fff'">
                                    </div>
                                    <div>
                                        <p class="font-bold text-dark group-hover:text-emerald-500 transition-colors"><?= htmlspecialchars($row['nama_guru']) ?></p>
                                        <p class="text-xs text-gray-400 mt-0.5"><?= !empty($row['nip']) ? 'NIP. '.htmlspecialchars($row['nip']) : 'NIP. -' ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-2 py-1 bg-emerald-50 text-emerald-600 text-[11px] font-bold rounded mb-1"><?= htmlspecialchars($row['jabatan']) ?></span>
                                <p class="text-xs text-gray-600"><?= htmlspecialchars($row['spesialisasi']) ?></p>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <?php if(!empty($row['whatsapp'])): ?>
                                    <a href="https://wa.me/<?= htmlspecialchars($row['whatsapp']) ?>" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white rounded-lg text-xs font-bold transition-all border border-[#25D366]/20">
                                        <i class="fa-brands fa-whatsapp text-sm"></i> wa.me
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-gray-400 italic">Belum diisi</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=bk&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-500 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-colors" title="Edit Data">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=bk&hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data konselor ini?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus Data">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
} 
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT KONSELOR
// ==========================================
elseif ($act == 'tambah' || $act == 'edit') {
    $judul_form = ($act == 'tambah') ? "Tambah Konselor Baru" : "Edit Data Konselor";
    
    $id_bk = ''; $nip = ''; $nama_guru = ''; $jabatan = 'Guru BK'; $spesialisasi = ''; $whatsapp = ''; $foto = '';
    
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_bk = (int)$_GET['id'];
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM bk WHERE id = ?");
            $stmt->execute([$id_bk]);
            $data = $stmt->fetch();
            if ($data) {
                $nip = $data['nip']; 
                $nama_guru = $data['nama_guru']; 
                $jabatan = $data['jabatan']; 
                $spesialisasi = $data['spesialisasi']; 
                $foto = $data['foto'];
                $whatsapp = isset($data['whatsapp']) ? $data['whatsapp'] : '';
            }
        } catch(PDOException $e) {
            die("Error membaca data: " . $e->getMessage());
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=bk" method="POST" class="space-y-6">
            <input type="hidden" name="id_bk" value="<?= $id_bk ?>">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">NIP / NUPTK</label>
                            <input type="text" name="nip" value="<?= htmlspecialchars($nip) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-emerald-500 focus:bg-white outline-none" placeholder="Kosongkan jika tidak ada">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_guru" value="<?= htmlspecialchars($nama_guru) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-emerald-500 focus:bg-white outline-none" placeholder="Contoh: I Made Contoh, S.Psi">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan <span class="text-red-500">*</span></label>
                            <select name="jabatan" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl outline-none focus:border-emerald-500 focus:bg-white">
                                <option value="Guru BK" <?= $jabatan=='Guru BK'?'selected':'' ?>>Guru BK</option>
                                <option value="Koordinator BK" <?= $jabatan=='Koordinator BK'?'selected':'' ?>>Koordinator BK</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Spesialisasi Konseling <span class="text-red-500">*</span></label>
                            <input type="text" name="spesialisasi" value="<?= htmlspecialchars($spesialisasi) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-emerald-500 focus:bg-white outline-none" placeholder="Contoh: Konseling Kelas XII">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor WhatsApp (Direct Chat) <span class="text-emerald-500 text-xs font-normal ml-1">BARU</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-[#25D366]"><i class="fa-brands fa-whatsapp text-lg"></i></span>
                            <input type="text" name="whatsapp" value="<?= htmlspecialchars($whatsapp) ?>" class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-emerald-500 focus:bg-white outline-none" placeholder="Contoh: 081234567890">
                        </div>
                        <p class="text-xs text-gray-500 mt-2"><i class="fa-solid fa-circle-info text-blue-500"></i> Sistem akan otomatis menyesuaikan format nomor agar link <b>wa.me</b> berfungsi dengan benar.</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="bg-emerald-50/50 p-6 rounded-xl border border-emerald-100 h-full">
                        <label class="block text-sm font-bold text-emerald-900 mb-3"><i class="fa-solid fa-link mr-1"></i> Link Pasfoto (Google Drive)</label>
                        <input type="url" name="foto" value="<?= htmlspecialchars($foto) ?>" class="w-full px-4 py-3 bg-white border border-emerald-200 rounded-xl focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors outline-none mb-4" placeholder="https://...">
                        
                        <?php if(!empty($foto)): ?>
                        <?php $img_preview_form = getMediaThumbnail($foto); ?>
                        <div class="w-full h-48 bg-gray-200 rounded-lg overflow-hidden border border-gray-300 shadow-inner mb-4 relative">
                            <img src="<?= $img_preview_form ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/400x300?text=Preview+Error'">
                        </div>
                        <?php endif; ?>

                        <div class="space-y-3 text-xs text-emerald-700">
                            <p class="font-bold border-b border-emerald-200 pb-1">Panduan Pengisian:</p>
                            <ul class="list-disc pl-4 space-y-2">
                                <li>Upload pasfoto ke Google Drive, atur hak akses "Siapa saja yang memiliki link", lalu tempel link tersebut di sini.</li>
                                <li><b>Biarkan kosong</b> jika konselor belum memiliki foto.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-6">
                <a href="?modul=bk" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50">Batal</a>
                <button type="submit" name="simpan_bk" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl font-bold shadow-md transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data Konselor
                </button>
            </div>
        </form>
    </div>
<?php } ?>