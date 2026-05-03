<?php
/**
 * LOKASI FILE: public_html/portal-manajemen/login.php
 * FUNGSI: Halaman Login Otentikasi Admin & Logika Pengecekan Database (Fix Dim Screen).
 */

// Mulai sesi
session_start();

// Jika admin sudah login, langsung arahkan ke Dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

// Memanggil koneksi database dari folder inti yang aman (naik 2 tingkat folder)
require_once '../../smkpgri4_dps/config/database.php';

// Memastikan file helper dipanggil jika ada (Abaikan error jika tidak ada)
$helper_path = '../../smkpgri4_dps/config/helpers.php';
if(file_exists($helper_path)) { require_once $helper_path; }

$error_message = '';
$login_success = false;

// ==========================================
// MENGAMBIL LOGO & NAMA SEKOLAH DARI DATABASE
// ==========================================
$logo_admin_url = '';
$nama_sekolah = 'SMK PGRI 4 Denpasar';

try {
    $stmt_pengaturan = $pdo->query("SELECT logo, nama_sekolah FROM pengaturan WHERE id = 1");
    if ($stmt_pengaturan) {
        $data_pengaturan = $stmt_pengaturan->fetch(PDO::FETCH_ASSOC);
        
        if (!empty($data_pengaturan['nama_sekolah'])) {
            $nama_sekolah = $data_pengaturan['nama_sekolah'];
        }
        
        if (!empty($data_pengaturan['logo'])) {
            $url = $data_pengaturan['logo'];
            $id = '';
            
            // Ekstrak ID Google Drive (jika menggunakan Drive)
            if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
            
            if (!empty($id)) {
                $logo_admin_url = "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
            } else {
                $logo_admin_url = htmlspecialchars($url);
            }
        }
    }
} catch(Exception $e) {}

// Proses form jika ada data POST yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error_message = 'Username dan Password wajib diisi!';
    } else {
        try {
            // Kita prioritaskan ke tabel `admin` jika ada, kalau error gunakan `users`
            try {
                $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = :username LIMIT 1");
            } catch(Exception $e) {
                $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1");
            }

            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            
            $user = $stmt->fetch();

            // Jika user ditemukan dan password cocok
            if ($user && password_verify($password, $user['password'])) {
                // Set variabel sesi login
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                if(isset($user['role'])) { $_SESSION['admin_role'] = $user['role']; }
                
                // Memicu trigger SweetAlert sebelum redirect
                $login_success = true;
            } else {
                $error_message = 'Username atau Password salah!';
            }
        } catch (PDOException $e) {
            $error_message = 'Terjadi kesalahan sistem. Silakan coba lagi nanti.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?= htmlspecialchars($nama_sekolah) ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Poppins', 'sans-serif'], },
                    colors: {
                        brand: { 50: '#fff7ed', 500: '#f97316', 600: '#ea580c', },
                        dark: '#1e293b',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center relative overflow-hidden font-sans">

    <div class="absolute -top-40 -left-40 w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>

    <div class="w-full max-w-md px-6 relative z-10">
        <div class="text-center mb-8">
            
            <?php if(!empty($logo_admin_url)): ?>
                <div class="w-24 h-24 bg-white rounded-2xl mx-auto flex items-center justify-center shadow-lg transform hover:scale-105 transition-transform mb-6 overflow-hidden p-2">
                    <img src="<?= $logo_admin_url ?>" alt="Logo Sekolah" class="w-full h-full object-contain">
                </div>
            <?php else: ?>
                <div class="w-20 h-20 bg-brand-500 rounded-2xl mx-auto flex items-center justify-center shadow-lg transform rotate-3 hover:rotate-0 transition-transform mb-6">
                    <span class="text-white font-bold text-3xl">P4</span>
                </div>
            <?php endif; ?>

            <h1 class="text-3xl font-bold text-white tracking-tight">Portal <span class="text-brand-500">Manajemen</span></h1>
            <p class="text-gray-400 mt-2 text-sm">Masuk ke Dashboard Admin <?= htmlspecialchars($nama_sekolah) ?></p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-2xl border border-gray-100">
            
            <?php if (!empty($error_message) && !$login_success): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border-l-4 border-red-500 text-red-700 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?= htmlspecialchars($error_message) ?></span>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-6" id="formLogin">
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" id="username" name="username" required autocomplete="off" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-gray-200 rounded-xl text-dark focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Masukkan username">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" id="password" name="password" required class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-gray-200 rounded-xl text-dark focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-brand-500 hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all transform hover:-translate-y-0.5">
                    Masuk ke Sistem
                </button>
            </form>
        </div>
        
        <p class="text-center text-gray-500 text-xs mt-8">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($nama_sekolah) ?>.<br>Sistem Informasi & Manajemen Konten (CMS).
        </p>
    </div>

    <?php if($login_success): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sembunyikan form agar tidak bisa diklik dua kali
            document.getElementById('formLogin').style.opacity = '0.5';
            document.getElementById('formLogin').style.pointerEvents = 'none';

            Swal.fire({
                icon: 'success',
                title: 'Login Berhasil!',
                text: 'Mengalihkan ke Dashboard Admin...',
                showConfirmButton: false,
                timer: 1500, // Waktu tunda 1.5 detik agar Chrome sempat memproses popup password
                timerProgressBar: true,
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                // Memaksa browser merefresh total dan berpindah halaman
                window.location.replace('index.php');
            });
        });
    </script>
    <?php endif; ?>

</body>
</html>