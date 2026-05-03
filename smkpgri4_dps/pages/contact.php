<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/contact.php
 * FUNGSI: Menampilkan Formulir Kontak, Informasi Sekolah, dan Google Maps secara dinamis dari Database.
 */

// ==========================================
// AUTO-BUILDER: PASTIKAN KOLOM PESAN TERSEDIA DI DATABASE LIVE
// Mencegah error 'Unknown column' jika tabel di hosting belum sempurna
// ==========================================
try { $pdo->exec("ALTER TABLE pesan ADD COLUMN isi_pesan TEXT AFTER subjek"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pesan ADD COLUMN status_baca ENUM('0','1') DEFAULT '0' AFTER isi_pesan"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pesan ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP"); } catch (Exception $e) {}

// 1. PROSES SIMPAN PESAN KE DATABASE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_pesan'])) {
    $nama      = htmlspecialchars(trim($_POST['nama']));
    $email     = htmlspecialchars(trim($_POST['email']));
    $subjek    = htmlspecialchars(trim($_POST['subjek']));
    $isi_pesan = htmlspecialchars(trim($_POST['pesan'])); // Ditangkap dari form textarea name="pesan"

    try {
        // Eksekusi insert data
        $stmt_insert = $pdo->prepare("INSERT INTO pesan (nama, email, subjek, isi_pesan, status_baca) VALUES (?, ?, ?, ?, '0')");
        $stmt_insert->execute([$nama, $email, $subjek, $isi_pesan]);
        
        // Memunculkan popup sukses menggunakan SweetAlert
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Terkirim!', text: 'Terima kasih, pesan Anda berhasil dikirim dan akan segera dibalas oleh Admin.', confirmButtonColor: '#f97316' });
                    } else {
                        alert('Terima kasih, pesan Anda berhasil dikirim ke Admin.');
                    }
                });
              </script>";
    } catch(PDOException $e) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'error', title: 'Gagal Mengirim!', text: 'Error database: " . addslashes($e->getMessage()) . "', confirmButtonColor: '#dc2626' });
                    } else {
                        alert('Gagal Mengirim! Error: " . addslashes($e->getMessage()) . "');
                    }
                });
              </script>";
    }
}

// 2. MENGAMBIL DATA PENGATURAN (Untuk Alamat & Peta)
$stmt = $pdo->query("SELECT * FROM pengaturan WHERE id = 1");
$pengaturan = $stmt->fetch(PDO::FETCH_ASSOC);

// Menyiapkan variabel fallback jika data kosong
$alamat    = !empty($pengaturan['alamat']) ? htmlspecialchars($pengaturan['alamat']) : 'Alamat belum diatur';
$telepon   = !empty($pengaturan['telepon']) ? htmlspecialchars($pengaturan['telepon']) : 'Belum diatur';
$jam_kerja = !empty($pengaturan['jam_kerja']) ? htmlspecialchars($pengaturan['jam_kerja']) : '';
$email_web = !empty($pengaturan['email']) ? htmlspecialchars($pengaturan['email']) : 'Belum diatur';
$facebook  = !empty($pengaturan['facebook']) ? htmlspecialchars($pengaturan['facebook']) : '#';
$instagram = !empty($pengaturan['instagram']) ? htmlspecialchars($pengaturan['instagram']) : '#';
$youtube   = !empty($pengaturan['youtube']) ? htmlspecialchars($pengaturan['youtube']) : '#';
$map_data  = !empty($pengaturan['map_sekolah']) ? $pengaturan['map_sekolah'] : '';
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#f97316 2px, transparent 2px); background-size: 40px 40px;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Hubungi <span class="text-brand-500">Kami</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Punya pertanyaan seputar program sekolah atau pendaftaran? Jangan ragu untuk mengirimkan pesan atau kunjungi langsung kampus kami.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            <div class="space-y-12">
                
                <div>
                    <h2 class="text-3xl font-bold text-dark mb-6">Informasi <span class="text-brand-500">Kontak</span></h2>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-brand-50 text-brand-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-brand-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-lg">Alamat Kampus</h4>
                                <p class="text-gray-600"><?= $alamat ?></p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-blue-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-lg">Telepon</h4>
                                <p class="text-gray-600"><?= $telepon ?> <span class="text-sm text-gray-400 block"><?= $jam_kerja ?></span></p>
                            </div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-purple-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-dark text-lg">Email</h4>
                                <p class="text-gray-600"><?= $email_web ?></p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="pt-8 border-t border-gray-200">
                    <h4 class="font-bold text-dark mb-4">Ikuti Media Sosial Kami:</h4>
                    <div class="flex gap-4">
                        <a href="<?= $facebook ?>" <?= $facebook !== '#' ? 'target="_blank"' : '' ?> class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:bg-brand-500 hover:text-white shadow-sm border border-gray-100 transition-all transform hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="<?= $instagram ?>" <?= $instagram !== '#' ? 'target="_blank"' : '' ?> class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:bg-brand-500 hover:text-white shadow-sm border border-gray-100 transition-all transform hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.20 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="<?= $youtube ?>" <?= $youtube !== '#' ? 'target="_blank"' : '' ?> class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-600 hover:bg-brand-500 hover:text-white shadow-sm border border-gray-100 transition-all transform hover:-translate-y-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

            </div>

            <div class="bg-white p-8 md:p-10 rounded-3xl shadow-xl border border-gray-100 relative">
                <div class="absolute -top-6 -right-6 w-24 h-24 bg-brand-50 rounded-full mix-blend-multiply -z-10"></div>
                <h3 class="text-2xl font-bold text-dark mb-6">Kirim Pesan</h3>
                
                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="Masukkan nama Anda">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none" placeholder="email@contoh.com">
                        </div>
                    </div>
                    
                    <div>
                        <label for="subjek" class="block text-sm font-medium text-gray-700 mb-2">Subjek Pesan</label>
                        <select id="subjek" name="subjek" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none">
                            <option value="Informasi Pendaftaran">Informasi Pendaftaran (SPMB)</option>
                            <option value="Kerjasama Industri">Kerjasama Industri / DUDI</option>
                            <option value="Alumni">Informasi Alumni</option>
                            <option value="Lainnya">Pertanyaan Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="pesan" class="block text-sm font-medium text-gray-700 mb-2">Pesan Anda</label>
                        <textarea id="pesan" name="pesan" rows="4" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white focus:ring-1 focus:ring-brand-500 transition-colors outline-none resize-none" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."></textarea>
                    </div>

                    <button type="submit" name="kirim_pesan" class="w-full flex items-center justify-center gap-2 px-8 py-4 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl shadow-lg hover:shadow-brand-500/40 transition-all transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Kirim Pesan Sekarang
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<section class="h-96 w-full bg-slate-200 relative">
    <?php 
    if (!empty($map_data)) {
        if (strpos($map_data, '<iframe') !== false) {
            $map_html = preg_replace('/width="[^"]*"/', 'width="100%"', $map_data);
            $map_html = preg_replace('/height="[^"]*"/', 'height="100%"', $map_html);
            echo $map_html;
        } else {
            echo '<iframe src="'.htmlspecialchars($map_data).'" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
        }
    } else {
        echo '<div class="w-full h-full flex items-center justify-center text-gray-500 font-medium">Lokasi peta belum diatur oleh Admin.</div>';
    }
    ?>
</section>