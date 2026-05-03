<?php
/**
 * LOKASI FILE: smkpgri4_dps/modules_admin/program.php
 * FUNGSI: Mengelola Teks Visi, Misi, Foto Profil, dan Video Profil Sekolah via Link.
 */

if (!isset($_SESSION['admin_logged_in'])) die("Akses ditolak!");

// ==========================================
// FUNGSI PINTAR: MENGUBAH LINK G-DRIVE & YOUTUBE MENJADI GAMBAR PREVIEW
// ==========================================
if (!function_exists('getMediaThumbnail')) {
    function getMediaThumbnail($url) {
        if (empty($url)) return 'https://via.placeholder.com/600x400?text=Belum+Ada+Media';
        
        $id = '';
        // 1. Cek Link Google Drive
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        } elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) {
            $id = $match[1];
        }

        if (!empty($id)) {
            // Gunakan API Thumbnail Resmi Google Drive
            return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w500";
        }
        
        // 2. Cek Link YouTube (Ambil Thumbnail HD)
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match)) {
            return "https://img.youtube.com/vi/" . $match[1] . "/maxresdefault.jpg";
        }
        
        return htmlspecialchars($url);
    }
}

// ==========================================
// 1. PROSES UPDATE DATA (JIKA FORM DISUBMIT)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_program'])) {
    $visi          = htmlspecialchars($_POST['visi']);
    $misi          = htmlspecialchars($_POST['misi']);
    $program_kerja = htmlspecialchars($_POST['program_kerja']);
    $foto_profil   = $_POST['foto_profil']; // Link Google Drive
    $link_video    = $_POST['link_video'];  // Link YouTube atau Google Drive
    
    try {
        $stmt = $pdo->prepare("UPDATE program_sekolah SET visi=:visi, misi=:misi, program_kerja=:program_kerja, foto_profil=:foto_profil, link_video=:link_video WHERE id=1");
        $stmt->execute([
            ':visi'          => $visi, 
            ':misi'          => $misi, 
            ':program_kerja' => $program_kerja, 
            ':foto_profil'   => $foto_profil,
            ':link_video'    => $link_video
        ]);

        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Profil Sekolah & Video berhasil diperbarui.', confirmButtonColor: '#f97316' });
                });
              </script>";
    } catch(PDOException $e) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Terjadi kesalahan sistem.', confirmButtonColor: '#dc2626' });
                });
              </script>";
    }
}

// ==========================================
// 2. MENGAMBIL DATA DARI DATABASE (READ)
// ==========================================
try {
    $stmt = $pdo->query("SELECT * FROM program_sekolah WHERE id = 1");
    $data_program = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$data_program) $data_program = ['visi'=>'', 'misi'=>'', 'program_kerja'=>'', 'foto_profil'=>'', 'link_video'=>''];
    if(!array_key_exists('link_video', $data_program)) $data_program['link_video'] = '';
} catch(PDOException $e) {
    die("Error mengambil data profil: " . $e->getMessage());
}
?>

<div class="mb-8">
    <h2 class="text-2xl md:text-3xl font-bold text-dark">Visi, Misi & <span class="text-brand-500">Profil (Cloud)</span></h2>
    <p class="text-gray-500 text-sm mt-1">Perbarui arah kebijakan dan pasang tautan Video Profil Sekolah serta Foto Gedung.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
    <form action="" method="POST" class="space-y-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-eye text-brand-500"></i> Visi Sekolah
                    </h3>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Teks Visi (Cita-cita Utama) <span class="text-red-500">*</span></label>
                    <textarea name="visi" rows="3" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none resize-none" placeholder="Tuliskan Visi sekolah..."><?= htmlspecialchars($data_program['visi']) ?></textarea>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-bullseye text-brand-500"></i> Misi Sekolah
                    </h3>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Misi (Langkah Pencapaian) <span class="text-red-500">*</span></label>
                    <textarea name="misi" rows="6" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none leading-relaxed" placeholder="1. Misi pertama...&#10;2. Misi kedua..."><?= htmlspecialchars($data_program['misi']) ?></textarea>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-dark border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-star text-brand-500"></i> Program Unggulan
                    </h3>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Program Kerja / Unggulan</label>
                    <textarea name="program_kerja" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none leading-relaxed" placeholder="- Program 1...&#10;- Program 2..."><?= htmlspecialchars($data_program['program_kerja']) ?></textarea>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-8">
                
                <div class="bg-slate-50 border border-gray-200 p-5 rounded-xl">
                    <h3 class="text-md font-bold text-dark border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-building text-brand-500"></i> Foto Gedung Sekolah
                    </h3>
                    <input type="url" name="foto_profil" value="<?= htmlspecialchars($data_program['foto_profil']) ?>" class="w-full px-4 py-2 text-sm bg-white border border-gray-200 rounded-lg focus:border-brand-500 outline-none mb-4" placeholder="Link Google Drive...">
                    
                    <?php $img_src = getMediaThumbnail($data_program['foto_profil']); ?>
                    <div class="rounded-lg overflow-hidden border border-gray-200 shadow-sm aspect-video">
                        <img src="<?= $img_src ?>" alt="Preview Sekolah" class="w-full h-full object-cover object-top" onerror="this.src='https://via.placeholder.com/600x400?text=Tanpa+Foto'">
                    </div>
                </div>

                <div class="bg-red-50 border border-red-100 p-5 rounded-xl">
                    <h3 class="text-md font-bold text-red-800 border-b border-red-200 pb-2 mb-4 flex items-center gap-2">
                        <i class="fa-brands fa-youtube text-red-600"></i> Video Profil (YouTube / Drive)
                    </h3>
                    <input type="url" name="link_video" value="<?= htmlspecialchars($data_program['link_video']) ?>" class="w-full px-4 py-2 text-sm bg-white border border-red-200 rounded-lg focus:border-red-500 outline-none mb-4" placeholder="URL YouTube atau Google Drive...">
                    
                    <?php 
                        $vid_src = getMediaThumbnail($data_program['link_video']); 
                        $has_video = !empty($data_program['link_video']);
                    ?>
                    <div class="rounded-lg overflow-hidden border border-red-200 shadow-sm aspect-video relative group bg-gray-200">
                        <img src="<?= $vid_src ?>" alt="Preview Video" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/600x400?text=Tanpa+Video'">
                        <?php if($has_video): ?>
                            <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                                <i class="fa-solid fa-play text-red-600 text-4xl drop-shadow-md"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-red-600 mt-3 leading-relaxed">
                        Copy-paste link URL video dari YouTube atau Google Drive. Video ini akan ditampilkan di halaman publik.
                    </p>
                </div>

            </div>

        </div>

        <div class="pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" name="simpan_program" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Profil & Media
            </button>
        </div>

    </form>
</div>