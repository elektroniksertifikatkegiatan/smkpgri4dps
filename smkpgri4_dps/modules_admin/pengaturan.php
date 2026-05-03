<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/pengaturan.php
 * FUNGSI: Mengelola Identitas, Kontak, Sosial Media, Peta, Sejarah, & POPUP PENGUMUMAN.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// FUNGSI PINTAR: PREVIEW THUMBNAIL G-DRIVE
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/400x300?text=Preview+Gambar'; 
        $id = '';
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
        if (!empty($id)) return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w500";
        return htmlspecialchars($url);
    }
}

// ==========================================
// AUTO-BUILDER: PASTIKAN KOLOM BARU TERSEDIA DI DB
// ==========================================
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN map_sekolah TEXT"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN nomor_wa VARCHAR(50)"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN foto_sejarah TEXT"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_aktif ENUM('0','1') DEFAULT '0'"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_foto TEXT"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_link TEXT"); } catch (Exception $e) {}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_teks_tombol VARCHAR(100)"); } catch (Exception $e) {}

// ==========================================
// PROSES SIMPAN DATA PENGATURAN
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_pengaturan'])) {
    $nama_sekolah      = htmlspecialchars($_POST['nama_sekolah']);
    $tagline           = htmlspecialchars($_POST['tagline']);
    $deskripsi_singkat = htmlspecialchars($_POST['deskripsi_singkat']);
    $sejarah           = $_POST['sejarah'];
    $foto_sejarah      = trim($_POST['foto_sejarah']); 
    $logo              = $_POST['logo'];
    $alamat            = htmlspecialchars($_POST['alamat']);
    $telepon           = htmlspecialchars($_POST['telepon']);
    $nomor_wa          = htmlspecialchars($_POST['nomor_wa']);
    $email             = htmlspecialchars($_POST['email']);
    $jam_kerja         = htmlspecialchars($_POST['jam_kerja']);
    $facebook          = htmlspecialchars($_POST['facebook']);
    $instagram         = htmlspecialchars($_POST['instagram']);
    $youtube           = htmlspecialchars($_POST['youtube']);
    $map_sekolah       = $_POST['map_sekolah'];
    
    // Fitur Popup
    $popup_aktif       = isset($_POST['popup_aktif']) ? '1' : '0';
    $popup_foto        = trim($_POST['popup_foto']);
    $popup_link        = trim($_POST['popup_link']);
    $popup_teks_tombol = htmlspecialchars($_POST['popup_teks_tombol']);

    try {
        $stmt = $pdo->prepare("UPDATE pengaturan SET nama_sekolah=?, tagline=?, deskripsi_singkat=?, sejarah=?, foto_sejarah=?, logo=?, alamat=?, telepon=?, nomor_wa=?, email=?, jam_kerja=?, facebook=?, instagram=?, youtube=?, map_sekolah=?, popup_aktif=?, popup_foto=?, popup_link=?, popup_teks_tombol=? WHERE id=1");
        $stmt->execute([$nama_sekolah, $tagline, $deskripsi_singkat, $sejarah, $foto_sejarah, $logo, $alamat, $telepon, $nomor_wa, $email, $jam_kerja, $facebook, $instagram, $youtube, $map_sekolah, $popup_aktif, $popup_foto, $popup_link, $popup_teks_tombol]);
        
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: 'Pengaturan Website berhasil diperbarui.', confirmButtonColor: '#f97316' })
                    .then(() => { window.location.href='?modul=pengaturan'; });
                });
              </script>";
    } catch(PDOException $e) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'error', title: 'Gagal Menyimpan!', text: 'Error: " . addslashes($e->getMessage()) . "', confirmButtonColor: '#dc2626' });
                });
              </script>";
    }
}

// AMBIL DATA SAAT INI
$stmt = $pdo->query("SELECT * FROM pengaturan WHERE id = 1");
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$data) {
    $data = ['nama_sekolah'=>'', 'tagline'=>'', 'deskripsi_singkat'=>'', 'sejarah'=>'', 'foto_sejarah'=>'', 'logo'=>'', 'alamat'=>'', 'telepon'=>'', 'nomor_wa'=>'', 'email'=>'', 'jam_kerja'=>'', 'facebook'=>'', 'instagram'=>'', 'youtube'=>'', 'map_sekolah'=>'', 'popup_aktif'=>'0', 'popup_foto'=>'', 'popup_link'=>'', 'popup_teks_tombol'=>''];
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Identitas & <span class="text-brand-500">Pengaturan Web</span></h2>
    <p class="text-gray-500 text-sm mt-1">Kelola nama sekolah, sejarah, logo, popup info, kontak, dan tautan sosial media.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <form action="" method="POST" class="space-y-8">
        
        <div>
            <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-6"><i class="fa-solid fa-window-restore text-brand-500 mr-2"></i> Popup Pengumuman / Brosur</h3>
            
            <div class="bg-indigo-50/50 p-6 rounded-2xl border border-indigo-100 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <div class="md:col-span-7 space-y-5">
                    <div class="flex items-center gap-3 bg-white p-4 rounded-xl border border-indigo-100 shadow-sm w-fit">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="popup_aktif" value="1" class="sr-only peer" <?= ($data['popup_aktif'] == '1') ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            <span class="ml-3 text-sm font-bold text-indigo-900">Aktifkan Popup di Halaman Utama</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-indigo-900 mb-1">Tautan Foto / Flyer (Google Drive) <span class="text-red-500">*</span></label>
                        <input type="url" name="popup_foto" value="<?= htmlspecialchars($data['popup_foto'] ?? '') ?>" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 outline-none text-sm" placeholder="https://drive.google.com/file/d/...">
                        <p class="text-[11px] text-indigo-600 mt-1">Upload brosur (format Potrait disarankan) ke G-Drive, set "Siapa saja yang memiliki link".</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-indigo-900 mb-1">Teks Tombol Aksi</label>
                            <input type="text" name="popup_teks_tombol" value="<?= htmlspecialchars($data['popup_teks_tombol'] ?? '') ?>" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 outline-none text-sm" placeholder="Contoh: Daftar Sekarang">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-indigo-900 mb-1">Link Tujuan Tombol</label>
                            <input type="url" name="popup_link" value="<?= htmlspecialchars($data['popup_link'] ?? '') ?>" class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:border-indigo-500 outline-none text-sm" placeholder="https://...">
                        </div>
                    </div>
                </div>

                <div class="md:col-span-5 flex flex-col items-center">
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-2">Preview Flyer Popup</p>
                    <div class="w-full max-w-[200px] aspect-[3/4] bg-white rounded-xl shadow-md border-4 border-white overflow-hidden flex items-center justify-center">
                        <img src="<?= getMediaThumbnail($data['popup_foto'] ?? '') ?>" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/400x500?text=Preview+Brosur'">
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-6"><i class="fa-solid fa-school text-brand-500 mr-2"></i> Identitas & Sejarah Utama</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Sekolah <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_sekolah" value="<?= htmlspecialchars($data['nama_sekolah']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Slogan / Tagline</label>
                    <input type="text" name="tagline" value="<?= htmlspecialchars($data['tagline']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="Cerdas, Berkarakter, Kompeten">
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat (Muncul di Footer Web)</label>
                <textarea name="deskripsi_singkat" rows="2" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none"><?= htmlspecialchars($data['deskripsi_singkat']) ?></textarea>
            </div>

            <div class="mb-6 bg-brand-50 p-5 rounded-xl border border-brand-100">
                <label class="block text-sm font-bold text-brand-900 mb-2"><i class="fa-solid fa-image text-brand-600 mr-1"></i> Foto / Gambar Sejarah (Link Google Drive)</label>
                <input type="url" name="foto_sejarah" value="<?= htmlspecialchars($data['foto_sejarah'] ?? '') ?>" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 outline-none" placeholder="https://drive.google.com/file/d/...">
                <p class="text-xs text-brand-700 mt-2 leading-relaxed">Gambar ini akan tampil khusus mendampingi teks Sejarah Singkat di halaman utama. Jika dibiarkan kosong, sistem akan otomatis menggunakan Logo Sekolah.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Sejarah Lengkap Sekolah (Muncul di Beranda)</label>
                <textarea name="sejarah" rows="6" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none leading-relaxed" placeholder="Ceritakan sejarah berdirinya sekolah di sini..."><?= htmlspecialchars($data['sejarah'] ?? '') ?></textarea>
            </div>
        </div>

        <div>
            <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-6"><i class="fa-solid fa-address-book text-brand-500 mr-2"></i> Kontak & Lokasi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-xs font-bold mb-1 text-gray-700">Alamat Lengkap</label><input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none"></div>
                <div><label class="block text-xs font-bold mb-1 text-gray-700">Jam Operasional</label><input type="text" name="jam_kerja" value="<?= htmlspecialchars($data['jam_kerja']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="Senin - Jumat, 07:00 - 15:00"></div>
                
                <div>
                    <label class="block text-xs font-bold mb-1 text-gray-700">Teks Nomor Telepon (Display)</label>
                    <input type="text" name="telepon" value="<?= htmlspecialchars($data['telepon']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="Contoh: (0361) 123456">
                </div>
                
                <div>
                    <label class="block text-xs font-bold mb-1 text-emerald-600"><i class="fa-brands fa-whatsapp"></i> Nomor WhatsApp Admin (Direct wa.me)</label>
                    <input type="text" name="nomor_wa" value="<?= htmlspecialchars($data['nomor_wa'] ?? '') ?>" class="w-full px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl focus:border-emerald-500 outline-none" placeholder="Contoh: 081234567890">
                    <p class="text-[10px] text-gray-500 mt-1">Akan memunculkan tombol 'Chat WhatsApp' berfitur Popup di halaman publik.</p>
                </div>

                <div><label class="block text-xs font-bold mb-1 text-gray-700">Email Resmi</label><input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none"></div>
                
                <div class="md:col-span-2 bg-brand-50/50 p-5 rounded-xl border border-brand-100 mt-2">
                    <label class="block text-sm font-bold text-brand-900 mb-2"><i class="fa-solid fa-map-location-dot mr-1"></i> Kode Sematkan Peta (Google Maps)</label>
                    <textarea name="map_sekolah" rows="3" class="w-full px-4 py-3 bg-white border border-brand-200 rounded-xl focus:border-brand-500 outline-none mb-3" placeholder='<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'><?= htmlspecialchars($data['map_sekolah'] ?? '') ?></textarea>
                    
                    <div class="text-xs text-brand-700 leading-relaxed">
                        <p class="font-bold mb-1">Cara agar Maps Muncul Bebas Error:</p>
                        <ol class="list-decimal pl-4 space-y-1">
                            <li>Buka <b>Google Maps</b> dan cari lokasi sekolah Anda.</li>
                            <li>Klik tombol <b>Bagikan (Share)</b> lalu pilih tab <b>Sematkan Peta (Embed a map)</b>.</li>
                            <li>Klik tulisan <b class="text-blue-600">SALIN HTML (COPY HTML)</b>.</li>
                            <li>Paste (tempel) KODE HTML utuh tersebut secara langsung ke kotak di atas! (Sistem akan membacanya secara otomatis).</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-6"><i class="fa-solid fa-hashtag text-brand-500 mr-2"></i> Sosial Media</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="block text-xs font-bold mb-1 text-gray-700">Link Facebook</label><input type="url" name="facebook" value="<?= htmlspecialchars($data['facebook']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="https://facebook.com/..."></div>
                <div><label class="block text-xs font-bold mb-1 text-gray-700">Link Instagram</label><input type="url" name="instagram" value="<?= htmlspecialchars($data['instagram']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="https://instagram.com/..."></div>
                <div class="md:col-span-2"><label class="block text-xs font-bold mb-1 text-gray-700">Link YouTube Channel</label><input type="url" name="youtube" value="<?= htmlspecialchars($data['youtube']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 outline-none" placeholder="https://youtube.com/..."></div>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" name="simpan_pengaturan" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>