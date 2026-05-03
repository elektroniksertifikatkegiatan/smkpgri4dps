<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/slider.php
 * FUNGSI: CRUD Hero Banner (Slider) Halaman Utama dengan Database PDO.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

$act = isset($_GET['act']) ? $_GET['act'] : 'tampil';
$upload_dir = '../uploads/slider/'; // Folder penyimpanan gambar slider

// ==========================================
// 1. PROSES HAPUS DATA
// ==========================================
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    
    // Cek dan hapus file gambar fisik sebelum menghapus data di database
    $stmt = $pdo->prepare("SELECT gambar FROM slider WHERE id = ?");
    $stmt->execute([$id_hapus]);
    $row = $stmt->fetch();
    
    if ($row && !empty($row['gambar']) && file_exists($upload_dir . $row['gambar'])) {
        unlink($upload_dir . $row['gambar']);
    }
    
    // Hapus data dari tabel slider
    $stmt = $pdo->prepare("DELETE FROM slider WHERE id = ?");
    $stmt->execute([$id_hapus]);
    
    echo "<script>
            alert('Banner berhasil dihapus!');
            window.location.href = '?modul=slider';
          </script>";
    exit;
}

// ==========================================
// 2. PROSES SIMPAN (TAMBAH / EDIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_slider'])) {
    $label       = htmlspecialchars($_POST['label']);
    $judul       = htmlspecialchars($_POST['judul']);
    $deskripsi   = htmlspecialchars($_POST['deskripsi']);
    $teks_tombol = htmlspecialchars($_POST['teks_tombol']);
    $link_tombol = htmlspecialchars($_POST['link_tombol']);
    $status      = htmlspecialchars($_POST['status']);
    $id_edit     = isset($_POST['id_slider']) ? (int)$_POST['id_slider'] : 0;
    
    $nama_gambar = ""; 
    
    // Logika Upload Gambar Jika Ada File yang Dipilih
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        // Buat folder jika belum ada
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($ext, $allowed_ext)) {
            $nama_gambar = 'banner_' . time() . '_' . rand(10, 99) . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_gambar);
        } else {
            echo "<script>alert('Format gambar tidak diizinkan! Hanya JPG/PNG/WEBP.');</script>";
        }
    }

    try {
        if ($id_edit == 0) {
            // PROSES INSERT (TAMBAH DATA BARU)
            // Cek apakah gambar diupload karena untuk banner baru gambar itu wajib
            if($nama_gambar == "") {
                echo "<script>alert('Gambar banner wajib diupload!'); window.history.back();</script>";
                exit;
            }
            $stmt = $pdo->prepare("INSERT INTO slider (label, judul, deskripsi, teks_tombol, link_tombol, gambar, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$label, $judul, $deskripsi, $teks_tombol, $link_tombol, $nama_gambar, $status]);
            echo "<script>alert('Banner baru berhasil ditambahkan!'); window.location.href='?modul=slider';</script>";
        } else {
            // PROSES UPDATE (EDIT DATA)
            if ($nama_gambar != "") {
                // Jika upload gambar baru, hapus gambar lama
                $stmt = $pdo->prepare("SELECT gambar FROM slider WHERE id = ?");
                $stmt->execute([$id_edit]);
                $old = $stmt->fetch();
                if ($old && !empty($old['gambar']) && file_exists($upload_dir . $old['gambar'])) {
                    unlink($upload_dir . $old['gambar']);
                }
                
                $stmt = $pdo->prepare("UPDATE slider SET label=?, judul=?, deskripsi=?, teks_tombol=?, link_tombol=?, status=?, gambar=? WHERE id=?");
                $stmt->execute([$label, $judul, $deskripsi, $teks_tombol, $link_tombol, $status, $nama_gambar, $id_edit]);
            } else {
                // Jika tidak ganti gambar
                $stmt = $pdo->prepare("UPDATE slider SET label=?, judul=?, deskripsi=?, teks_tombol=?, link_tombol=?, status=? WHERE id=?");
                $stmt->execute([$label, $judul, $deskripsi, $teks_tombol, $link_tombol, $status, $id_edit]);
            }
            echo "<script>alert('Perubahan banner berhasil disimpan!'); window.location.href='?modul=slider';</script>";
        }
    } catch(PDOException $e) {
        echo "<script>alert('Terjadi kesalahan: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl md:text-3xl font-bold text-dark">Manajemen <span class="text-brand-500">Hero Banner</span></h2>
        <p class="text-gray-500 text-sm mt-1">Kelola gambar slide, teks sambutan, dan tombol pada halaman beranda.</p>
    </div>
    
    <?php if ($act == 'tampil'): ?>
        <a href="?modul=slider&act=tambah" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-0.5">
            <i class="fa-solid fa-plus"></i> Tambah Banner Baru
        </a>
    <?php else: ?>
        <a href="?modul=slider" class="inline-flex items-center gap-2 bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-2.5 rounded-xl font-bold shadow-sm transition-all">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    <?php endif; ?>
</div>

<?php
// ==========================================
// TAMPILAN 1: TABEL DAFTAR BANNER
// ==========================================
if ($act == 'tampil') {
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 w-64">Gambar Banner</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100">Teks & Link Tombol</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center">Status</th>
                        <th class="px-6 py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM slider ORDER BY id DESC");
                    
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            // Cek gambar
                            $img_src = (!empty($row['gambar']) && file_exists($upload_dir . $row['gambar'])) ? $upload_dir . $row['gambar'] : 'https://via.placeholder.com/400x200?text=No+Image';
                            
                            // Visual Status
                            if ($row['status'] == 'aktif') {
                                $status_badge = '<span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-full border border-emerald-100"><i class="fa-solid fa-circle-check mr-1"></i> Aktif</span>';
                                $img_class = 'opacity-100';
                            } else {
                                $status_badge = '<span class="px-3 py-1 bg-gray-100 text-gray-500 text-xs font-bold rounded-full border border-gray-200"><i class="fa-solid fa-eye-slash mr-1"></i> Draft</span>';
                                $img_class = 'opacity-50 grayscale';
                            }
                    ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4 text-center align-middle"><?= $no++ ?></td>
                            <td class="px-6 py-4">
                                <div class="w-48 h-24 rounded-lg bg-gray-200 overflow-hidden border border-gray-300 shadow-sm relative group-hover:shadow-md transition-all <?= $img_class ?>">
                                    <img src="<?= $img_src ?>" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" alt="Banner">
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <p class="font-bold text-dark group-hover:text-brand-500 transition-colors line-clamp-1 mb-1"><?= htmlspecialchars($row['judul']) ?></p>
                                <p class="text-xs text-gray-500 line-clamp-1 mb-2"><?= htmlspecialchars($row['deskripsi']) ?></p>
                                <?php if(!empty($row['link_tombol'])): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 text-slate-600 border border-slate-200 rounded text-xs">
                                    <i class="fa-solid fa-link"></i> <?= htmlspecialchars($row['link_tombol']) ?> (<?= htmlspecialchars($row['teks_tombol']) ?>)
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <?= $status_badge ?>
                            </td>
                            <td class="px-6 py-4 text-center align-middle">
                                <div class="flex justify-center gap-2">
                                    <a href="?modul=slider&act=edit&id=<?= $row['id'] ?>" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="?modul=slider&hapus=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus banner ini?');" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada banner slider. Silakan tambah data baru.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <div class="p-4 bg-blue-50 border-t border-blue-100 text-sm text-blue-700 flex items-center gap-2">
            <i class="fa-solid fa-circle-info"></i> Banner dengan status <b>Aktif</b> akan bergantian muncul (slide) di halaman utama website.
        </div>
    </div>
<?php
}
// ==========================================
// TAMPILAN 2: FORM TAMBAH / EDIT BANNER
// ==========================================
elseif ($act == 'tambah' || $act == 'edit') {
    $judul_form = ($act == 'tambah') ? "Tambah Banner Baru" : "Edit Banner";
    
    // Inisialisasi variabel kosong
    $id_slider = '';
    $label = '';
    $judul = '';
    $deskripsi = '';
    $teks_tombol = '';
    $link_tombol = '';
    $status = 'aktif';
    
    // Jika Edit, ambil data dari database
    if ($act == 'edit' && isset($_GET['id'])) {
        $id_slider = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM slider WHERE id = ?");
        $stmt->execute([$id_slider]);
        $data = $stmt->fetch();
        
        if ($data) {
            $label = $data['label'];
            $judul = $data['judul'];
            $deskripsi = $data['deskripsi'];
            $teks_tombol = $data['teks_tombol'];
            $link_tombol = $data['link_tombol'];
            $status = $data['status'];
        }
    }
?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <h3 class="text-xl font-bold text-dark mb-6 pb-4 border-b border-gray-100"><?= $judul_form ?></h3>
        
        <form action="?modul=slider" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="id_slider" value="<?= $id_slider ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Label Kecil (Di atas Judul)</label>
                        <input type="text" name="label" value="<?= htmlspecialchars($label) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: Welcome to SMK PGRI 4 Denpasar">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Utama Banner <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" value="<?= htmlspecialchars($judul) ?>" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Contoh: Wujudkan Masa Depan Profesional Anda">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi / Sub-judul</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none resize-none" placeholder="Tuliskan deskripsi singkat..."><?= htmlspecialchars($deskripsi) ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 bg-slate-50 rounded-xl border border-gray-200">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Teks Tombol</label>
                            <input type="text" name="teks_tombol" value="<?= htmlspecialchars($teks_tombol) ?>" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:border-brand-500 outline-none text-sm" placeholder="Contoh: Daftar Sekarang">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Link Tombol (URL)</label>
                            <input type="text" name="link_tombol" value="<?= htmlspecialchars($link_tombol) ?>" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:border-brand-500 outline-none text-sm" placeholder="Contoh: ?page=spmb">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status Publikasi</label>
                        <select name="status" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none">
                            <option value="aktif" <?= ($status == 'aktif') ? 'selected' : '' ?>>Aktif (Tampilkan di Beranda)</option>
                            <option value="draft" <?= ($status == 'draft') ? 'selected' : '' ?>>Draft (Sembunyikan Sementara)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Gambar Background <span class="text-red-500">*</span></label>
                        
                        <div class="border-2 border-dashed border-gray-300 bg-gray-50 rounded-xl p-8 text-center hover:bg-slate-100 transition-colors cursor-pointer flex flex-col items-center justify-center relative h-full min-h-[250px]" onclick="document.getElementById('gambar_upload').click()">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 border border-gray-200 shadow-sm text-gray-500">
                                <i class="fa-solid fa-image text-2xl"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-700">Klik untuk mencari gambar banner</p>
                            <p class="text-xs text-gray-500 mt-2">Format wajib: JPG, PNG. Maksimal ukuran 3MB.</p>
                            <p class="text-xs text-red-500 mt-1 font-semibold">Resolusi yang disarankan: 1920 x 1080 pixel (Landscape)</p>
                            <?php if($act == 'edit') echo '<p class="text-xs text-brand-500 mt-3 border-t pt-2 border-gray-200">Biarkan kosong jika tidak ingin mengubah gambar lama.</p>'; ?>
                            
                            <input type="file" id="gambar_upload" name="gambar" accept="image/jpeg, image/png, image/webp" class="hidden" <?= ($act == 'tambah') ? 'required' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end gap-3 mt-8">
                <a href="?modul=slider" class="px-6 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" name="simpan_slider" class="px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Banner
                </button>
            </div>
            
        </form>
    </div>
<?php
}
?>