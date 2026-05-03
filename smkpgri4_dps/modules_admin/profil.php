<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/profil.php
 * FUNGSI: Mengelola Akun Admin & Logo Web Utama via Link (Google Drive / Cloud).
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE MENJADI GAMBAR (ROBUST)
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://ui-avatars.com/api/?name=Logo&background=f97316&color=fff'; 
        
        $id = '';
        // Ekstrak ID dari berbagai jenis URL Google Drive
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        
        // Render menggunakan thumbnail API yang anti-error
        if (!empty($id)) return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
        
        return htmlspecialchars($url);
    }
}

// ==========================================
// AUTO-BUILDER: PASTIKAN KOLOM LOGO TERSEDIA DI DB
// ==========================================
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN logo TEXT"); } catch (Exception $e) {}

// ==========================================
// PENGECEKAN AMAN (ANTI LAYAR PUTIH)
// ==========================================
$current_username = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'admin';
$id_admin = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : 1; // Fallback darurat jika session id kosong

// Ambil logo dari database
$logo_saat_ini = '';
try {
    $stmt_logo = $pdo->query("SELECT * FROM pengaturan WHERE id = 1");
    if($stmt_logo) {
        $data_logo = $stmt_logo->fetch(PDO::FETCH_ASSOC);
        if(isset($data_logo['logo'])) {
            $logo_saat_ini = $data_logo['logo'];
        }
    }
} catch(PDOException $e) {}

// ==========================================
// PERBAIKAN: DETEKSI OTOMATIS NAMA TABEL (admin ATAU users)
// ==========================================
$db_username = $current_username;
$tabel_admin = 'admin'; // Default anggap nama tabelnya 'admin'

try {
    $stmt_admin = $pdo->prepare("SELECT username FROM admin WHERE id = ?");
    $stmt_admin->execute([$id_admin]);
    $data_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);
    if($data_admin) {
        $db_username = $data_admin['username'];
    }
} catch(PDOException $e) {
    // Jika tabel 'admin' tidak ditemukan, otomatis gunakan tabel 'users'
    $tabel_admin = 'users';
    try {
        $stmt_admin = $pdo->prepare("SELECT username FROM users WHERE id = ?");
        $stmt_admin->execute([$id_admin]);
        $data_admin = $stmt_admin->fetch(PDO::FETCH_ASSOC);
        if($data_admin) {
            $db_username = $data_admin['username'];
        }
    } catch(PDOException $e2) {}
}

// ==========================================
// 1. PROSES UPDATE AKUN ADMIN
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_akun'])) {
    $username_baru = htmlspecialchars($_POST['username']);
    $password_baru = $_POST['password']; 

    try {
        if (!empty($password_baru)) {
            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
            // Query diarahkan ke nama tabel yang benar ($tabel_admin)
            $stmt = $pdo->prepare("UPDATE {$tabel_admin} SET username=?, password=? WHERE id=?");
            $stmt->execute([$username_baru, $hashed_password, $id_admin]);
        } else {
            $stmt = $pdo->prepare("UPDATE {$tabel_admin} SET username=? WHERE id=?");
            $stmt->execute([$username_baru, $id_admin]);
        }
        
        $_SESSION['admin_username'] = $username_baru;
        echo "<script>alert('Profil akun admin berhasil diperbarui!'); window.location.href='?modul=profil';</script>";
    } catch(PDOException $e) {
        // Akan memberikan error spesifik jika masalah bukan karena nama tabel
        echo "<script>alert('Gagal update akun: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// ==========================================
// 2. PROSES UPDATE LOGO SEKOLAH
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_logo'])) {
    $logo_baru = trim($_POST['logo']); 
    
    try {
        $stmt = $pdo->prepare("UPDATE pengaturan SET logo=? WHERE id=1");
        $stmt->execute([$logo_baru]);
        echo "<script>alert('Logo Sekolah berhasil diperbarui di seluruh sistem!'); window.location.href='?modul=profil';</script>";
    } catch(PDOException $e) {
        echo "<script>alert('Gagal update logo: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Edit <span class="text-brand-500">Profil & Keamanan</span></h2>
    <p class="text-gray-500 text-sm mt-1">Kelola data login Anda dan ganti Logo Sekolah untuk seluruh halaman website.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 h-fit">
        <h3 class="text-xl font-bold text-dark border-b border-gray-100 pb-4 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-user-shield text-brand-500"></i> Kredensial Admin
        </h3>
        
        <form action="?modul=profil" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Username Login <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><i class="fa-solid fa-user"></i></span>
                    <input type="text" name="username" value="<?= htmlspecialchars($db_username) ?>" required class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none font-bold">
                </div>
            </div>

            <div class="bg-amber-50 p-5 rounded-xl border border-amber-100">
                <label class="block text-sm font-bold text-amber-900 mb-2">Password Baru (Opsional)</label>
                <div class="relative mb-2">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-amber-500"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" class="w-full pl-11 pr-4 py-3 bg-white border border-amber-200 rounded-xl focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-colors outline-none" placeholder="Masukkan password baru...">
                </div>
                <p class="text-xs text-amber-700 leading-relaxed"><i class="fa-solid fa-circle-info"></i> Biarkan kotak ini kosong jika Anda <b>tidak ingin</b> mengubah password lama Anda.</p>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" name="simpan_akun" class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                    <i class="fa-solid fa-key"></i> Simpan Keamanan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 h-fit">
        <h3 class="text-xl font-bold text-dark border-b border-gray-100 pb-4 mb-6 flex items-center gap-2">
            <i class="fa-solid fa-image text-brand-500"></i> Logo Sekolah (Global)
        </h3>
        
        <form action="?modul=profil" method="POST" class="space-y-6">
            
            <div class="flex flex-col items-center justify-center p-6 bg-slate-50 border border-gray-200 rounded-xl mb-4">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Preview Logo Saat Ini</p>
                <div class="w-40 h-40 rounded-xl bg-white shadow-md border-4 border-white overflow-hidden flex items-center justify-center p-2 relative">
                    <img src="<?= getMediaThumbnail($logo_saat_ini) ?>" alt="Logo Sekolah" class="max-w-full max-h-full object-contain">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tautan Logo (Google Drive)</label>
                <input type="url" name="logo" value="<?= htmlspecialchars($logo_saat_ini) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="https://...">
                
                <?php if(!empty($logo_saat_ini)): ?>
                <div class="mt-3 p-3 bg-blue-50 border border-blue-100 rounded-lg flex flex-col gap-1">
                    <p class="text-xs font-bold text-blue-800"><i class="fa-solid fa-link"></i> Link tersimpan saat ini:</p>
                    <a href="<?= htmlspecialchars($logo_saat_ini) ?>" target="_blank" class="text-xs text-blue-600 hover:text-blue-800 break-all underline"><?= htmlspecialchars($logo_saat_ini) ?></a>
                </div>
                <?php endif; ?>

                <p class="text-xs text-gray-500 mt-2">Upload Logo sekolah format PNG (Transparan) ke Google Drive, atur hak akses "Siapa saja yang memiliki link", lalu tempel link tersebut di sini.</p>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" name="simpan_logo" class="px-6 py-3 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Logo
                </button>
            </div>
        </form>
    </div>

</div>