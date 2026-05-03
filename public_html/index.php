<?php
/**
 * LOKASI FILE: public_html/index.php
 * FUNGSI: Halaman Utama Publik (+ FITUR SMART POPUP PENGUMUMAN).
 */

require_once '../smkpgri4_dps/config/database.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

try { $pdo->exec("ALTER TABLE berita ADD COLUMN views INT DEFAULT 0"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN map_sekolah TEXT"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN nomor_wa VARCHAR(50)"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN foto_sejarah TEXT"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE galeri ADD COLUMN thumbnail TEXT AFTER gambar"); } catch(Exception $e){}

// Auto-Builder Popup
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_aktif ENUM('0','1') DEFAULT '0'"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_foto TEXT"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_link TEXT"); } catch(Exception $e){}
try { $pdo->exec("ALTER TABLE pengaturan ADD COLUMN popup_teks_tombol VARCHAR(100)"); } catch(Exception $e){}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS pesan (
        id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(150),
        email VARCHAR(150),
        subjek VARCHAR(200),
        isi_pesan TEXT,
        status_baca ENUM('0', '1') DEFAULT '0',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch(Exception $e){}

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'track_view' && isset($_POST['id'])) {
        $id_berita = (int)$_POST['id'];
        try { $pdo->prepare("UPDATE berita SET views = COALESCE(views, 0) + 1 WHERE id = ?")->execute([$id_berita]); echo "success"; } 
        catch (Exception $e) { echo "error"; } exit;
    }
    
    if ($_POST['action'] == 'kirim_pesan') {
        $nama   = htmlspecialchars($_POST['nama']);
        $email  = htmlspecialchars($_POST['email']);
        $subjek = htmlspecialchars($_POST['subjek']);
        $pesan  = htmlspecialchars($_POST['pesan']);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO pesan (nama, email, subjek, isi_pesan, status_baca) VALUES (?, ?, ?, ?, '0')");
            $stmt->execute([$nama, $email, $subjek, $pesan]);
            echo "success";
        } catch (Exception $e) {
            echo "Gagal menyimpan ke database: " . $e->getMessage();
        }
        exit;
    }
}

function getSafeData($pdo, $sql) { try { $stmt = $pdo->query($sql); if ($stmt) return $stmt->fetchAll(PDO::FETCH_ASSOC); return []; } catch (Exception $e) { return []; } }
function getSafeRow($pdo, $sql) { try { $stmt = $pdo->query($sql); if ($stmt) return $stmt->fetch(PDO::FETCH_ASSOC) ?: []; return []; } catch (Exception $e) { return []; } }

function getDirectImg($url) {
    if (empty($url)) return ''; 
    $id = '';
    if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
    elseif (preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
    elseif (preg_match('/drive\.google\.com\/uc\?id=([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/uc\?export=view&id=([a-zA-Z0-9_-]+)/', $url, $match)) $id = $match[1];
    if (!empty($id)) return "https://drive.google.com/thumbnail?id=" . $id . "&sz=w1000";
    
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $match)) return "https://img.youtube.com/vi/" . $match[1] . "/maxresdefault.jpg";
    
    if (stripos($url, 'tiktok.com') !== false) return 'https://ui-avatars.com/api/?name=TikTok&background=000000&color=fff&size=512';
    if (stripos($url, 'instagram.com') !== false) return 'https://ui-avatars.com/api/?name=Instagram&background=E1306C&color=fff&size=512';
    if (stripos($url, 'facebook.com') !== false || stripos($url, 'fb.watch') !== false) return 'https://ui-avatars.com/api/?name=Facebook&background=1877F2&color=fff&size=512';
    
    return htmlspecialchars($url);
}

function getEmbedUrl($url) {
    if (empty($url)) return '';
    
    if (preg_match('/tiktok\.com\/.*video\/(\d+)/i', $url, $match)) return "https://www.tiktok.com/embed/v2/" . $match[1];
    if (preg_match('/instagram\.com\/(?:p|reel|tv)\/([a-zA-Z0-9_-]+)/i', $url, $match)) return "https://www.instagram.com/p/" . $match[1] . "/embed";
    if (stripos($url, 'facebook.com') !== false || stripos($url, 'fb.watch') !== false) return "https://www.facebook.com/plugins/video.php?href=" . urlencode($url) . "&show_text=0";
    if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match) || preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $url, $match)) return "https://drive.google.com/file/d/" . $match[1] . "/preview";
    
    return htmlspecialchars($url); 
}

$ip_address = $_SERVER['REMOTE_ADDR'];
$tanggal = date('Y-m-d');
try {
    $cek_ip = $pdo->prepare("SELECT id FROM statistik WHERE ip_address = ? AND tanggal = ?");
    if ($cek_ip && $cek_ip->execute([$ip_address, $tanggal])) {
        if($cek_ip->rowCount() > 0) $pdo->prepare("UPDATE statistik SET hits = hits + 1 WHERE ip_address = ? AND tanggal = ?")->execute([$ip_address, $tanggal]);
        else $pdo->prepare("INSERT INTO statistik (ip_address, tanggal, hits) VALUES (?, ?, 1)")->execute([$ip_address, $tanggal]);
    }
} catch(Exception $e) {}

$pengaturan = getSafeRow($pdo, "SELECT * FROM pengaturan WHERE id = 1");
$program    = getSafeRow($pdo, "SELECT * FROM program_sekolah WHERE id = 1");
$spmb       = getSafeRow($pdo, "SELECT * FROM spmb WHERE id = 1");

$logo_raw = getDirectImg($pengaturan['logo'] ?? '');
$logo_sekolah = empty($logo_raw) ? 'https://ui-avatars.com/api/?name=SMK&background=f97316&color=fff' : $logo_raw;
$nama_sekolah = htmlspecialchars($pengaturan['nama_sekolah'] ?? 'SMK PGRI 4 Denpasar');

$foto_sej_raw = getDirectImg($pengaturan['foto_sejarah'] ?? '');
$is_sejarah_logo = empty($foto_sej_raw); 
$foto_sejarah_tampil = !$is_sejarah_logo ? $foto_sej_raw : $logo_sekolah; 

// SETUP DATA POPUP PENGUMUMAN
$popup_aktif = $pengaturan['popup_aktif'] ?? '0';
$popup_foto  = getDirectImg($pengaturan['popup_foto'] ?? '');
$popup_link  = htmlspecialchars($pengaturan['popup_link'] ?? '#');
$popup_teks  = htmlspecialchars($pengaturan['popup_teks_tombol'] ?? 'Lihat Detail');
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nama_sekolah ?></title>
    
    <link rel="icon" href="<?= $logo_sekolah ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= $logo_sekolah ?>">
    
    <meta name="google-site-verification" content="ZInQ4bK6iHl5Xf-N9xG7R5yXzZ5sM761KxGv_Wn7p3M" />

    <meta name="description" content="Website Resmi SMK PGRI 4 Denpasar. Dapatkan informasi pendaftaran (SPMB), program keahlian, profil guru, layanan BK, berita terbaru, dan galeri sekolah kami.">
    <meta name="keywords" content="smk pgri 4 denpasar, smk pgri 4 dps, smkpgri4dps, smkpgri4denpasar, sekolah menengah kejuruan denpasar, smk di denpasar, spmb smk pgri 4 denpasar">
    <meta name="author" content="SMK PGRI 4 Denpasar">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="<?= $nama_sekolah ?>">
    <meta property="og:description" content="Pendidikan Berkarakter dan Berbasis Digital. Kunjungi website resmi kami untuk informasi pendaftaran dan program sekolah.">
    <meta property="og:image" content="<?= $logo_sekolah ?>">
    <meta property="og:url" content="https://smkpgri4dps.sch.id/">
    <meta property="og:type" content="website">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "<?= $nama_sekolah ?>",
      "url": "https://smkpgri4dps.sch.id/",
      "logo": "<?= $logo_sekolah ?>"
    }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />

    <script>tailwind.config = { theme: { extend: { colors: { brand: { 50: '#fff7ed', 500: '#f97316', 600: '#ea580c' }, dark: '#0f172a' } } } }</script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; overflow-x: hidden; width: 100%; max-width: 100vw; }
        .gradient-text { background: linear-gradient(90deg, #f97316, #ea580c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        #mobile-menu-panel::-webkit-scrollbar { width: 4px; }
        #mobile-menu-panel::-webkit-scrollbar-thumb { background-color: #ea580c; border-radius: 10px; }
        .break-inside-avoid { break-inside: avoid; page-break-inside: avoid; }
        .loader-pulse { border: 4px solid #f3f3f3; border-top: 4px solid #f97316; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .fancybox__iframe { border-radius: 12px; }
        
        @keyframes galeriFadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .galeri-show {
            display: block !important;
            animation: galeriFadeIn 0.5s ease-out forwards;
        }
    </style>
</head>
<body class="text-gray-800 antialiased relative overflow-x-hidden">

    <nav class="bg-white/95 backdrop-blur-md fixed top-0 left-0 w-full z-[100] border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20 w-full">
            
            <div class="flex items-center gap-2 sm:gap-3 z-50 relative flex-1 min-w-0">
                <img src="<?= $logo_sekolah ?>" alt="Logo" class="h-8 sm:h-10 md:h-12 w-auto object-contain flex-shrink-0">
                <div class="min-w-0 flex-1">
                    <h1 class="font-bold text-dark leading-tight text-[11px] sm:text-sm md:text-base truncate block"><?= $nama_sekolah ?></h1>
                    <p class="text-[8px] sm:text-[9px] md:text-[10px] text-brand-500 font-bold uppercase tracking-widest truncate block"><?= htmlspecialchars($pengaturan['tagline'] ?? 'Disiplin, Berbudaya, Berprestasi') ?></p>
                </div>
            </div>
            
            <div class="xl:hidden flex items-center justify-end z-50 relative flex-shrink-0 pl-2">
                <button id="mobile-menu-btn" class="text-gray-600 hover:text-brand-500 focus:outline-none p-2 transition-colors">
                    <i class="fa-solid fa-bars text-2xl" id="mobile-icon"></i>
                </button>
            </div>
            
            <div class="hidden xl:flex space-x-5 items-center text-[13px]">
                <a href="#" class="text-brand-500 font-bold hover:text-brand-600 transition-colors">Beranda</a>
                <a href="#profil" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Profil</a>
                <a href="#struktur" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Struktur</a>
                <a href="#jurusan" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Jurusan</a>
                <a href="#guru" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Guru</a>
                <a href="#staf" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Staf</a>
                <a href="#berita" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Berita</a>
                <a href="#bk" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Layanan BK</a>
                <div class="relative group">
                    <button class="text-gray-600 group-hover:text-brand-500 font-semibold transition-colors flex items-center gap-1">Galeri <i class="fa-solid fa-chevron-down text-[10px]"></i></button>
                    <div class="absolute top-full left-0 pt-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                        <div class="bg-white border border-gray-100 shadow-xl rounded-xl w-40 overflow-hidden py-2 flex flex-col">
                            <a href="#galeri" class="px-4 py-2 text-gray-600 hover:bg-brand-50 hover:text-brand-500 font-semibold transition-colors border-b border-gray-50"><i class="fa-solid fa-camera mr-2"></i> Foto</a>
                            <a href="#galeri" class="px-4 py-2 text-gray-600 hover:bg-brand-50 hover:text-brand-500 font-semibold transition-colors"><i class="fa-solid fa-video mr-2"></i> Video</a>
                        </div>
                    </div>
                </div>
                <a href="#contact" class="text-gray-600 hover:text-brand-500 font-semibold transition-colors">Contact</a>
                <a href="#spmb" class="px-5 py-2.5 bg-brand-500 text-white font-bold rounded-full hover:bg-brand-600 transition-all shadow-md ml-2">SPMB</a>
            </div>
        </div>

        <div id="mobile-menu-panel" class="xl:hidden bg-white border-t border-gray-100 absolute w-full left-0 top-20 shadow-2xl max-h-[85vh] overflow-y-auto hidden transform origin-top transition-all duration-300">
            <ul class="flex flex-col py-6 px-6 space-y-5 text-sm font-semibold text-gray-700">
                <li><a href="#" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-house w-6 text-brand-500"></i> Beranda</a></li>
                <li><a href="#profil" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-building w-6 text-brand-500"></i> Profil Sekolah</a></li>
                <li><a href="#struktur" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-sitemap w-6 text-brand-500"></i> Struktur Organisasi</a></li>
                <li><a href="#jurusan" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-laptop-code w-6 text-brand-500"></i> Program Keahlian</a></li>
                <li><a href="#guru" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-chalkboard-user w-6 text-brand-500"></i> Direktori Guru</a></li>
                <li><a href="#staf" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-user-tie w-6 text-brand-500"></i> Staf & Pegawai</a></li>
                <li><a href="#berita" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-newspaper w-6 text-brand-500"></i> Berita Terbaru</a></li>
                <li><a href="#bk" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-user-doctor w-6 text-brand-500"></i> Layanan Konseling (BK)</a></li>
                <li><a href="#galeri" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-images w-6 text-brand-500"></i> Galeri</a></li>
                <li><a href="#contact" class="mobile-link block hover:text-brand-500"><i class="fa-solid fa-address-book w-6 text-brand-500"></i> Contact Us</a></li>
                <li class="pt-4"><a href="#spmb" class="mobile-link block text-center py-3 bg-brand-500 text-white rounded-xl shadow-md">Pendaftaran SPMB</a></li>
            </ul>
        </div>
    </nav>

    <section class="relative pt-20 h-[70vh] md:h-[80vh] bg-dark">
        <div class="swiper mySwiper w-full h-full">
            <div class="swiper-wrapper">
                <?php
                $sliders = getSafeData($pdo, "SELECT * FROM slider ORDER BY id DESC");
                if (count($sliders) > 0):
                    foreach($sliders as $slider):
                        $foto_slider = getDirectImg($slider['gambar']);
                        if(empty($foto_slider)) $foto_slider = 'https://via.placeholder.com/1200x800?text=Hero+Banner';
                ?>
                <div class="swiper-slide relative">
                    <img src="<?= $foto_slider ?>" class="w-full h-full object-cover opacity-50">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/40 to-transparent"></div>
                    <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4">
                        <?php if(!empty($slider['label'])): ?>
                            <span class="px-5 py-2 bg-brand-500 text-white shadow-lg shadow-brand-500/50 rounded-full text-xs font-bold uppercase tracking-widest mb-6 block border border-brand-400"><?= htmlspecialchars($slider['label']) ?></span>
                        <?php endif; ?>
                        <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-white mb-4 drop-shadow-lg"><?= htmlspecialchars($slider['judul']) ?></h2>
                        <p class="text-sm md:text-lg text-gray-200 max-w-2xl drop-shadow-md <?= !empty($slider['teks_tombol']) ? 'mb-8' : '' ?>"><?= htmlspecialchars($slider['deskripsi']) ?></p>
                        <?php if(!empty($slider['teks_tombol'])): ?>
                            <a href="<?= htmlspecialchars($slider['link_tombol'] ?? '#') ?>" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-full font-bold text-sm shadow-lg shadow-brand-500/30 transition-transform transform hover:-translate-y-1"><?= htmlspecialchars($slider['teks_tombol']) ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <div class="swiper-slide relative flex items-center justify-center bg-slate-800">
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070')] bg-cover bg-center opacity-30"></div>
                    <div class="relative z-10 text-center px-4">
                        <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">Mencetak Generasi Digital & Pariwisata</h2>
                        <p class="text-gray-300 md:text-lg">Silakan tambahkan Hero Banner melalui Dashboard Admin.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <div id="profil">
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <div class="lg:col-span-5" data-aos="fade-right">
                        <div class="relative">
                            <div class="absolute inset-0 bg-brand-500 rounded-3xl transform translate-x-2 translate-y-2 md:translate-x-4 md:translate-y-4 z-0 opacity-20"></div>
                            <div class="relative z-10 w-full bg-white border border-gray-100 rounded-3xl shadow-xl <?= $is_sejarah_logo ? 'p-10' : 'p-3 md:p-4' ?> flex justify-center items-center aspect-square">
                                <img src="<?= $foto_sejarah_tampil ?>" class="<?= $is_sejarah_logo ? 'w-2/3 h-auto object-contain' : 'w-full h-full object-cover rounded-2xl' ?> drop-shadow-md transition-all" onerror="this.src='https://ui-avatars.com/api/?name=SMK&background=f97316&color=fff'">
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-7" data-aos="fade-left">
                        <span class="inline-block px-4 py-1.5 bg-brand-50 text-brand-600 font-bold text-xs rounded-full mb-4 uppercase tracking-widest"><i class="fa-solid fa-clock-rotate-left mr-1"></i> Tentang Kami</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-dark mb-6">Sejarah Singkat <br><span class="gradient-text"><?= $nama_sekolah ?></span></h2>
                        <div class="text-gray-600 text-sm md:text-base leading-relaxed space-y-4 text-justify">
                            <?php if(!empty($pengaturan['sejarah'])): ?>
                                <div class="prose prose-brand max-w-none"><?= nl2br(htmlspecialchars($pengaturan['sejarah'])) ?></div>
                            <?php else: ?>
                                <p class="font-semibold text-gray-700"><?= htmlspecialchars($pengaturan['deskripsi_singkat'] ?? 'Deskripsi belum diatur.') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-slate-50 border-y border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-32" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Sambutan <span class="gradient-text">Pimpinan</span></h2>
                    <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-24 md:gap-12 items-start">
                    <?php
                    $pimpinans = getSafeData($pdo, "SELECT * FROM pimpinan ORDER BY id ASC");
                    if (count($pimpinans) > 0):
                        foreach($pimpinans as $pimp):
                            $foto_pimp = getDirectImg($pimp['foto_pimpinan']);
                            if(empty($foto_pimp)) $foto_pimp = 'https://ui-avatars.com/api/?name=Pimpinan&background=f97316&color=fff';
                    ?>
                    <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm flex flex-col items-center text-center relative mt-8 md:mt-0" data-aos="fade-up">
                        <div class="w-48 h-48 rounded-full border-4 border-white shadow-xl overflow-hidden absolute -top-24 bg-white">
                            <img src="<?= $foto_pimp ?>" class="w-full h-full object-cover object-top">
                        </div>
                        <div class="pt-28">
                            <span class="inline-block px-4 py-1.5 bg-brand-100 text-brand-600 font-bold text-xs rounded-full mb-4 uppercase tracking-widest"><?= htmlspecialchars($pimp['jabatan']) ?></span>
                            <h3 class="text-xl md:text-2xl font-bold text-dark mb-5 drop-shadow-sm"><?= htmlspecialchars($pimp['nama_pimpinan']) ?></h3>
                            <p class="text-gray-600 text-sm leading-relaxed italic relative">
                                <i class="fa-solid fa-quote-left text-3xl text-gray-200 absolute -top-4 -left-3"></i>
                                <span class="relative z-10"><?= nl2br(htmlspecialchars($pimp['pesan_sambutan'])) ?></span>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; else: ?>
                        <div class="col-span-full text-center text-gray-400 py-10">Data Pimpinan belum ditambahkan.</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Visi, Misi & <span class="gradient-text">Program</span></h2>
                    <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div data-aos="fade-right">
                        <div class="rounded-3xl overflow-hidden shadow-2xl border-8 border-white bg-gray-100">
                            <?php 
                                $foto_gdg = getDirectImg($program['foto_profil'] ?? '');
                                if(empty($foto_gdg)) $foto_gdg = 'https://via.placeholder.com/600x400?text=Foto+Gedung+Sekolah';
                            ?>
                            <img src="<?= $foto_gdg ?>" class="w-full h-auto object-cover">
                        </div>
                    </div>
                    <div data-aos="fade-left" class="space-y-6">
                        <div class="bg-slate-50 p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition-shadow">
                            <div class="absolute top-0 right-0 w-16 h-16 bg-brand-50 rounded-bl-full flex items-start justify-end p-3"><i class="fa-solid fa-eye text-brand-500 text-xl group-hover:scale-110 transition-transform"></i></div>
                            <h3 class="text-xl font-bold text-dark mb-3">Visi Sekolah</h3>
                            <p class="text-gray-600 text-sm leading-relaxed font-bold italic text-brand-600">"<?= nl2br(htmlspecialchars($program['visi'] ?? 'Visi sekolah belum diatur.')) ?>"</p>
                        </div>

                        <div class="bg-slate-50 p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition-shadow">
                            <div class="absolute top-0 right-0 w-16 h-16 bg-blue-50 rounded-bl-full flex items-start justify-end p-3"><i class="fa-solid fa-bullseye text-blue-500 text-xl group-hover:scale-110 transition-transform"></i></div>
                            <h3 class="text-xl font-bold text-dark mb-3">Misi Sekolah</h3>
                            <div class="text-gray-600 text-sm leading-relaxed prose prose-sm max-w-none">
                                <?= nl2br(htmlspecialchars($program['misi'] ?? 'Misi sekolah belum diatur.')) ?>
                            </div>
                        </div>

                        <?php if(!empty($program['program_kerja'])): ?>
                        <div class="bg-slate-50 p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition-shadow">
                            <div class="absolute top-0 right-0 w-16 h-16 bg-emerald-50 rounded-bl-full flex items-start justify-end p-3"><i class="fa-solid fa-star text-emerald-500 text-xl group-hover:scale-110 transition-transform"></i></div>
                            <h3 class="text-xl font-bold text-dark mb-3">Program Unggulan</h3>
                            <div class="text-gray-600 text-sm leading-relaxed prose prose-sm max-w-none">
                                <?= nl2br(htmlspecialchars($program['program_kerja'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php 
        $video_link = $program['link_video'] ?? '';
        $embed_url = '';
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $video_link, $match)) {
            $embed_url = "https://www.youtube.com/embed/" . $match[1] . "?rel=0";
        } elseif (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $video_link, $match) || preg_match('/drive\.google\.com\/open\?id=([a-zA-Z0-9_-]+)/', $video_link, $match)) {
            $embed_url = "https://drive.google.com/file/d/" . $match[1] . "/preview";
        }
        if (!empty($embed_url)): 
        ?>
        <section class="py-20 bg-dark relative overflow-hidden">
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <h2 class="text-3xl font-bold text-white mb-8" data-aos="fade-up">Profil <span class="text-brand-500">Video Kami</span></h2>
                <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl border-4 border-slate-800" data-aos="zoom-in">
                    <iframe src="<?= $embed_url ?>" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </div>

    <section id="struktur" class="py-20 bg-slate-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Struktur <span class="gradient-text">Organisasi</span></h2>
                <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-10"></div>
                <p class="text-gray-500 mb-10">Klik pada gambar bagan untuk memperbesar tampilan.</p>
            </div>
            
            <?php
            $strukturs = getSafeData($pdo, "SELECT * FROM struktur ORDER BY id ASC");
            if(count($strukturs) > 0):
                foreach($strukturs as $struk):
                    $img_struktur = getDirectImg($struk['gambar_bagan'] ?? '');
                    if(empty($img_struktur)) $img_struktur = 'https://via.placeholder.com/1200x800?text=Belum+Ada+Bagan+Struktur';
            ?>
            <div class="bg-white rounded-3xl p-6 md:p-10 border border-gray-100 shadow-sm mb-12 last:mb-0" data-aos="fade-up">
                <h3 class="text-2xl font-bold text-dark mb-2"><?= htmlspecialchars($struk['periode'] ?? 'Bagan Struktur') ?></h3>
                <?php if(!empty($struk['keterangan'])): ?>
                    <p class="text-gray-600 mb-8 max-w-3xl mx-auto"><?= nl2br(htmlspecialchars($struk['keterangan'])) ?></p>
                <?php endif; ?>
                
                <a href="<?= $img_struktur ?>" data-fancybox="struktur" data-type="image" data-caption="<?= htmlspecialchars($struk['periode'] ?? 'Bagan Struktur') ?>" class="block rounded-xl overflow-hidden border-2 border-gray-100 shadow-inner bg-slate-50 p-2 relative group cursor-zoom-in">
                    <div class="absolute inset-0 bg-dark/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center z-10 rounded-xl">
                        <span class="bg-white text-dark font-bold py-2 px-6 rounded-full shadow-lg transform scale-95 group-hover:scale-100 transition-transform"><i class="fa-solid fa-magnifying-glass-plus mr-2 text-brand-500"></i> Klik untuk Perbesar</span>
                    </div>
                    <img src="<?= $img_struktur ?>" alt="Struktur Organisasi" class="w-full h-auto object-contain relative z-0">
                </a>
            </div>
            <?php 
                endforeach;
            else: 
            ?>
                <div class="bg-white rounded-3xl p-10 border border-gray-100 shadow-sm flex flex-col items-center justify-center min-h-[300px]">
                    <i class="fa-solid fa-sitemap text-6xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-400">Bagan Struktur Organisasi</h3>
                    <p class="text-sm text-gray-400 mt-2">Data sedang dalam pembaruan oleh Administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="jurusan" class="py-20 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-dark mb-4">Program <span class="gradient-text">Keahlian</span></h2>
            <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-16"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <?php
                $jurusans = getSafeData($pdo, "SELECT * FROM jurusan ORDER BY id ASC");
                if(count($jurusans) > 0):
                    foreach($jurusans as $jur):
                        $jur_id = $jur['id'] ?? rand(1000, 9999);
                        $foto_jur    = getDirectImg($jur['gambar'] ?? '');
                        if(empty($foto_jur)) $foto_jur = 'https://via.placeholder.com/400x300?text=Foto+Jurusan';
                        
                        $nama_jur    = $jur['nama_jurusan'] ?? 'Nama Jurusan';
                        $peluang_jur = $jur['peluang_karir'] ?? '';
                        $desk_jur    = !empty($jur['deskripsi_lengkap']) ? $jur['deskripsi_lengkap'] : ($jur['deskripsi_singkat'] ?? 'Belum ada deskripsi.');
                ?>
                <div class="bg-slate-50 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col" data-aos="zoom-in">
                    <img src="<?= $foto_jur ?>" class="w-full h-64 md:h-72 object-cover object-top border-b border-gray-200">
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-xl font-bold text-dark mb-4"><?= htmlspecialchars($nama_jur) ?></h3>
                        <div class="mb-6">
                            <p id="desc-jur-<?= $jur_id ?>" class="text-gray-500 text-sm line-clamp-3 transition-all duration-500 text-justify">
                                <?= nl2br(htmlspecialchars($desk_jur)) ?>
                            </p>
                            <button type="button" onclick="toggleJurusan(<?= $jur_id ?>)" id="btn-jur-<?= $jur_id ?>" class="mt-2 text-brand-500 hover:text-brand-600 font-bold text-xs inline-flex items-center gap-1 outline-none focus:outline-none">
                                <span>Baca Selengkapnya</span> <i class="fa-solid fa-chevron-down"></i>
                            </button>
                        </div>
                        <?php if(!empty($peluang_jur)): ?>
                        <div class="mt-auto pt-4 border-t border-gray-200">
                            <p class="text-xs font-bold text-dark mb-2"><i class="fa-solid fa-briefcase text-brand-500 mr-1"></i> Peluang Karir:</p>
                            <p class="text-gray-500 text-xs leading-relaxed font-medium"><?= htmlspecialchars($peluang_jur) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <div class="col-span-full text-gray-400 py-10 text-center">Data Jurusan belum ditambahkan melalui Admin.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="spmb" class="py-20 bg-brand-50 border-y border-brand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="flex justify-center" data-aos="fade-right">
                <?php
                    $foto_flyer = getDirectImg($spmb['flyer'] ?? '');
                    if(empty($foto_flyer)) $foto_flyer = 'https://via.placeholder.com/400x600?text=Flyer+Pendaftaran';
                ?>
                <img src="<?= $foto_flyer ?>" class="rounded-2xl shadow-2xl border-8 border-white w-full max-w-sm rotate-1 hover:rotate-0 transition-all">
            </div>
            <div data-aos="fade-left">
                <span class="inline-block px-4 py-2 bg-red-100 text-red-600 font-bold rounded-full mb-4 animate-pulse"><i class="fa-solid fa-bullhorn mr-2"></i>Penerimaan Siswa Baru!</span>
                
                <?php 
                    $judul_spmb = !empty($spmb['judul_spmb']) ? $spmb['judul_spmb'] : 'Bergabung Bersama Generasi Juara';
                    $kata_array = explode(' ', $judul_spmb);
                    if (count($kata_array) > 1) {
                        $kata_terakhir = array_pop($kata_array);
                        $kata_depan = implode(' ', $kata_array);
                        $judul_tampil = htmlspecialchars($kata_depan) . ' <span class="text-brand-500">' . htmlspecialchars($kata_terakhir) . '</span>';
                    } else {
                        $judul_tampil = '<span class="text-brand-500">' . htmlspecialchars($judul_spmb) . '</span>';
                    }
                ?>
                <h2 class="text-3xl md:text-5xl font-extrabold text-dark mb-6"><?= $judul_tampil ?></h2>
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
                    <h3 class="font-bold text-dark mb-3"><i class="fa-solid fa-list-check text-brand-500 mr-2"></i>Syarat Pendaftaran:</h3>
                    <div class="text-gray-600 text-sm prose"><?= nl2br(htmlspecialchars($spmb['syarat'] ?? 'Persyaratan belum diatur.')) ?></div>
                </div>
                
                <?php if (($spmb['status_pendaftaran'] ?? '') == 'buka'): ?>
                    <div class="flex flex-col sm:flex-row gap-4 mt-8">
                        <button onclick="bukaModalSPMB('<?= htmlspecialchars($spmb['link_daftar']) ?>', 'Formulir Pendaftar Baru')" class="flex-1 px-6 py-4 bg-brand-500 text-white rounded-xl font-bold text-sm hover:bg-brand-600 shadow-lg transition-transform hover:-translate-y-1 flex items-center justify-center">
                            <i class="fa-solid fa-user-plus mr-2"></i> Pendaftar Baru
                        </button>
                        <button onclick="bukaModalSPMB('<?= htmlspecialchars($spmb['link_daftar_kembali'] ?? '') ?>', 'Formulir Pendaftaran Kembali')" class="flex-1 px-6 py-4 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 shadow-lg transition-transform hover:-translate-y-1 flex items-center justify-center">
                            <i class="fa-solid fa-user-check mr-2"></i> Pendaftaran Kembali
                        </button>
                    </div>
                <?php else: ?>
                    <div class="px-8 py-4 bg-red-100 text-red-600 rounded-xl font-bold border border-red-200 text-center"><i class="fa-solid fa-lock mr-2"></i> Pendaftaran Gelombang Ini Ditutup.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="guru" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Tenaga <span class="gradient-text">Pendidik (Guru)</span></h2>
            <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-12"></div>
            
            <?php
            $gurus = getSafeData($pdo, "SELECT * FROM guru ORDER BY id ASC"); 
            if(count($gurus) > 0): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php foreach($gurus as $guru):
                        $foto_guru = getDirectImg($guru['foto']);
                        if(empty($foto_guru)) {
                            $foto_guru = 'https://ui-avatars.com/api/?name=' . urlencode($guru['nama_guru']) . '&background=random&color=fff&size=250';
                        }
                        $badge_class = ($guru['kategori'] == 'produktif') ? 'bg-orange-50 text-orange-600 border-orange-100' : 'bg-blue-50 text-blue-600 border-blue-100';
                    ?>
                    <div class="bg-slate-50 rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow text-center flex flex-col items-center" data-aos="zoom-in">
                        <div class="w-36 h-36 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-white shadow-md mb-5 bg-gray-200 flex-shrink-0">
                            <img src="<?= $foto_guru ?>" class="w-full h-full object-cover object-top" alt="Foto Guru">
                        </div>
                        <h4 class="font-bold text-dark text-base md:text-lg leading-tight mb-2 min-h-[3rem] flex items-center justify-center"><?= htmlspecialchars($guru['nama_guru']) ?></h4>
                        
                        <?php if(!empty($guru['nip']) && trim($guru['nip']) !== '-'): ?>
                            <p class="text-xs text-gray-500 font-mono mb-5">NIP: <?= htmlspecialchars($guru['nip']) ?></p>
                        <?php else: ?>
                            <div class="mb-5"></div>
                        <?php endif; ?>
                        
                        <div class="mt-auto pt-4 w-full border-t border-gray-200">
                            <span class="inline-block px-3 py-1.5 text-[11px] font-bold rounded-full border <?= $badge_class ?> w-full truncate" title="<?= htmlspecialchars($guru['mapel']) ?>">
                                <?= htmlspecialchars($guru['mapel']) ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-slate-50 rounded-3xl p-10 border border-gray-100 flex flex-col items-center justify-center min-h-[250px]">
                    <i class="fa-solid fa-chalkboard-user text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-sm">Direktori Tenaga Pendidik belum ditambahkan oleh Administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="staf" class="py-10 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Staf & <span class="gradient-text">Pegawai</span></h2>
            <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-12"></div>
            
            <?php
            $pegawais = getSafeData($pdo, "SELECT * FROM pegawai ORDER BY id ASC"); 
            if(count($pegawais) > 0): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <?php foreach($pegawais as $peg):
                        $foto_peg = getDirectImg($peg['foto']);
                        if(empty($foto_peg)) {
                            $foto_peg = 'https://ui-avatars.com/api/?name=' . urlencode($peg['nama_pegawai']) . '&background=random&color=fff&size=250';
                        }
                    ?>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow text-center flex flex-col items-center" data-aos="zoom-in">
                        <div class="w-36 h-36 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-slate-50 shadow-md mb-5 bg-gray-200 flex-shrink-0">
                            <img src="<?= $foto_peg ?>" class="w-full h-full object-cover object-top" alt="Foto Pegawai">
                        </div>
                        <h4 class="font-bold text-dark text-base md:text-lg leading-tight mb-2 min-h-[3rem] flex items-center justify-center"><?= htmlspecialchars($peg['nama_pegawai']) ?></h4>
                        
                        <?php if(!empty($peg['nip_nik']) && trim($peg['nip_nik']) !== '-'): ?>
                            <p class="text-[11px] text-gray-400 font-mono mb-5">NIP/NIK: <?= htmlspecialchars($peg['nip_nik']) ?></p>
                        <?php else: ?>
                            <div class="mb-5"></div>
                        <?php endif; ?>
                        
                        <div class="mt-auto w-full pt-4 border-t border-gray-100">
                            <p class="text-sm font-semibold text-gray-700 flex items-center justify-center"><?= htmlspecialchars($peg['jabatan']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-slate-50 rounded-3xl p-10 border border-gray-100 flex flex-col items-center justify-center min-h-[250px]">
                    <i class="fa-solid fa-users-gear text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-sm">Direktori Staf Kependidikan belum ditambahkan oleh Administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="berita" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-dark mb-4">Berita & <span class="gradient-text">Pengumuman</span></h2>
                <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $beritas = getSafeData($pdo, "SELECT * FROM berita ORDER BY id DESC LIMIT 3");
                if(count($beritas) > 0):
                    foreach($beritas as $berita):
                        $berita_id = $berita['id'] ?? rand(100,999);
                        $foto_brt = getDirectImg($berita['gambar']);
                        if(empty($foto_brt)) $foto_brt = 'https://via.placeholder.com/400x300?text=Berita';
                        
                        $caption = $berita['caption_gambar'] ?? '';
                ?>
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow border border-gray-100 flex flex-col" data-aos="fade-up">
                    <div class="w-full h-48 relative">
                        <img src="<?= $foto_brt ?>" class="w-full h-full object-cover">
                    </div>
                    <?php if(!empty($caption)): ?>
                    <div class="bg-slate-50 border-b border-gray-100 text-gray-500 text-[11px] italic px-5 py-2.5 text-center leading-relaxed">
                        <i class="fa-solid fa-camera mr-1 text-brand-500"></i> <?= htmlspecialchars($caption) ?>
                    </div>
                    <?php endif; ?>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center gap-3 mb-3 text-xs font-bold text-brand-500">
                            <span><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($berita['tanggal'])) ?></span>
                            <span class="px-2 py-1 bg-brand-50 rounded uppercase"><?= htmlspecialchars($berita['kategori']) ?></span>
                        </div>
                        <h3 class="text-lg font-bold text-dark mb-3"><?= htmlspecialchars($berita['judul']) ?></h3>
                        <div class="mb-4">
                            <div id="desc-berita-<?= $berita_id ?>" class="text-gray-500 text-sm line-clamp-3 transition-all duration-500 text-justify prose prose-sm max-w-none">
                                <?= nl2br(htmlspecialchars($berita['isi'])) ?>
                            </div>
                        </div>
                        <div class="mt-auto pt-2">
                            <button type="button" onclick="toggleBerita(<?= $berita_id ?>)" id="btn-berita-<?= $berita_id ?>" class="text-brand-500 hover:text-brand-600 font-bold text-sm inline-flex items-center gap-1 outline-none focus:outline-none">
                                <span>Baca Selengkapnya</span> <i class="fa-solid fa-arrow-right-long text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php 
                    endforeach; 
                else:
                ?>
                    <div class="col-span-full text-center text-gray-400">Belum ada Berita terbaru.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="bk" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-dark mb-4">Layanan <span class="gradient-text">Bimbingan Konseling</span></h2>
                <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-4"></div>
                <p class="text-gray-500 text-sm">Konsultasi online cepat dan aman dengan Guru BK kami.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 justify-center">
                <?php
                $bks = getSafeData($pdo, "SELECT * FROM bk ORDER BY id DESC");
                if(count($bks) > 0):
                    foreach($bks as $bk):
                        $no_wa = preg_replace('/[^0-9]/', '', $bk['whatsapp']);
                        $foto_bk = getDirectImg($bk['foto']);
                        if(empty($foto_bk)) $foto_bk = 'https://ui-avatars.com/api/?name=BK&background=10b981&color=fff';
                ?>
                <div class="bg-slate-50 p-6 rounded-2xl shadow-sm text-center border border-gray-100" data-aos="fade-up">
                    <img src="<?= $foto_bk ?>" class="w-24 h-24 mx-auto rounded-full object-cover object-top border-4 border-emerald-100 mb-4">
                    <h4 class="font-bold text-dark line-clamp-1"><?= htmlspecialchars($bk['nama_guru']) ?></h4>
                    <p class="text-xs text-gray-500 mb-4"><?= htmlspecialchars($bk['spesialisasi']) ?></p>
                    <?php if(!empty($no_wa)): ?>
                        <button onclick="bukaModalWA('<?= $no_wa ?>', '<?= addslashes($bk['nama_guru']) ?>')" class="w-full py-2 bg-[#25D366] hover:bg-emerald-600 text-white rounded-lg text-sm font-bold transition-colors">
                            <i class="fa-brands fa-whatsapp"></i> Chat Konseling
                        </button>
                    <?php endif; ?>
                </div>
                <?php 
                    endforeach; 
                else:
                ?>
                    <div class="col-span-full text-center text-gray-400">Belum ada data Guru BK.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="galeri" class="py-20 bg-slate-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-dark mb-4">Arsip <span class="gradient-text">Galeri Kami</span></h2>
            <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full mb-10"></div>
            
            <?php
            $galeris = getSafeData($pdo, "SELECT * FROM galeri ORDER BY id DESC");
            if(count($galeris) > 0):
            ?>
            
            <div class="flex flex-wrap justify-center gap-3 mb-10" data-aos="fade-up">
                <button class="galeri-filter-btn px-6 py-2.5 rounded-full font-bold text-sm transition-all shadow-md bg-brand-500 text-white" data-filter="all">Semua</button>
                <button class="galeri-filter-btn px-6 py-2.5 rounded-full font-bold text-sm transition-all shadow-sm bg-white text-gray-600 hover:bg-brand-50 hover:text-brand-500 border border-gray-100" data-filter="foto"><i class="fa-regular fa-images mr-1 text-blue-500"></i> Foto</button>
                <button class="galeri-filter-btn px-6 py-2.5 rounded-full font-bold text-sm transition-all shadow-sm bg-white text-gray-600 hover:bg-brand-50 hover:text-brand-500 border border-gray-100" data-filter="video"><i class="fa-brands fa-youtube mr-1 text-red-500"></i> Video</button>
            </div>

            <div class="columns-1 sm:columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4" id="galeri-wrapper">
                <?php
                    foreach($galeris as $gal):
                        $is_video = ($gal['jenis'] == 'video');
                        $raw_url = $gal['gambar'];
                        $custom_thumb = $gal['thumbnail'] ?? '';
                        
                        $thumb_source = !empty($custom_thumb) ? $custom_thumb : $raw_url;
                        $foto_thumbnail = getDirectImg($thumb_source);
                        if(empty($foto_thumbnail)) $foto_thumbnail = 'https://via.placeholder.com/300x300?text=Galeri';
                        
                        $embed_link = getEmbedUrl($raw_url);
                        
                        $foto_asli = getDirectImg($raw_url);
                        $href_link = $is_video ? $embed_link : (!empty($foto_asli) ? $foto_asli : $foto_thumbnail);
                        
                        $data_type = '';
                        $dimensi = ''; 
                        
                        if ($is_video) {
                            if (stripos($embed_link, 'tiktok.com') !== false || stripos($embed_link, 'instagram.com') !== false) {
                                $data_type = 'data-type="iframe"';
                                $dimensi = 'data-width="450" data-height="800"'; 
                            } elseif (stripos($embed_link, 'facebook.com') !== false || stripos($embed_link, 'youtube.com') !== false || stripos($embed_link, 'youtu.be') !== false) {
                                $data_type = 'data-type="iframe"';
                                $dimensi = 'data-width="960" data-height="540"'; 
                            } elseif (stripos($embed_link, 'drive.google.com') !== false) {
                                $data_type = 'data-type="iframe"';
                                $dimensi = 'data-width="960" data-height="540"'; 
                            }
                        } else {
                            $data_type = 'data-type="image"';
                        }

                        $icon_sosmed = 'fa-youtube text-red-500'; 
                        if(stripos($raw_url, 'tiktok.com') !== false) $icon_sosmed = 'fa-tiktok text-white';
                        elseif(stripos($raw_url, 'instagram.com') !== false) $icon_sosmed = 'fa-instagram text-pink-500';
                        elseif(stripos($raw_url, 'facebook.com') !== false || stripos($raw_url, 'fb.watch') !== false) $icon_sosmed = 'fa-facebook text-blue-500';
                        elseif(stripos($raw_url, 'drive.google.com') !== false) $icon_sosmed = 'fa-google-drive text-emerald-500';
                ?>
                <div class="galeri-item relative group rounded-xl overflow-hidden shadow-sm bg-slate-100 break-inside-avoid hidden" data-jenis="<?= $gal['jenis'] ?>">
                    <a href="<?= $href_link ?>" data-fancybox="gallery" <?= $data_type ?> <?= $dimensi ?> data-caption="<?= htmlspecialchars($gal['caption']) ?>" class="block w-full h-full relative cursor-zoom-in">
                        <img src="<?= $foto_thumbnail ?>" loading="lazy" class="w-full h-auto transform transition-transform duration-500 group-hover:scale-105" alt="Galeri">
                        
                        <div class="absolute inset-0 bg-dark/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end text-left p-5">
                            <?php if($is_video): ?>
                                <i class="fa-brands <?= $icon_sosmed ?> text-3xl mb-2 shadow-sm drop-shadow-lg"></i>
                            <?php endif; ?>
                            <span class="text-brand-400 text-xs font-bold uppercase mb-1"><?= htmlspecialchars($gal['kategori']) ?></span>
                            <span class="text-white font-semibold text-sm line-clamp-2 drop-shadow-md"><?= htmlspecialchars($gal['caption']) ?></span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12 hidden" id="galeri-load-more-container">
                <button id="btn-load-galeri" class="px-8 py-3.5 bg-slate-800 hover:bg-brand-500 text-white rounded-xl font-bold shadow-md transition-all transform hover:-translate-y-1 inline-flex items-center gap-2">
                    <i class="fa-solid fa-rotate-right"></i> Lihat Selengkapnya
                </button>
            </div>
            
            <?php else: ?>
                <div class="col-span-full text-gray-400 py-10">Belum ada dokumentasi Galeri.</div>
            <?php endif; ?>
        </div>
    </section>

    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold text-dark mb-4">Hubungi <span class="gradient-text">Kami</span></h2>
                <div class="w-20 h-1.5 bg-brand-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12" data-aos="fade-up">
                
                <div class="bg-slate-50 p-8 md:p-10 rounded-3xl border border-gray-100 shadow-sm space-y-8">
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 bg-brand-100 text-brand-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"><i class="fa-solid fa-location-dot"></i></div>
                        <div>
                            <h4 class="font-bold text-dark text-lg mb-1">Alamat Sekolah</h4>
                            <p class="text-gray-600 text-sm leading-relaxed"><?= htmlspecialchars($pengaturan['alamat'] ?? 'Alamat belum diatur') ?></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 bg-brand-100 text-brand-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <h4 class="font-bold text-dark text-lg mb-1">Telepon / WhatsApp</h4>
                            <p class="text-gray-600 text-sm leading-relaxed"><?= htmlspecialchars($pengaturan['telepon'] ?? '-') ?></p>
                            
                            <?php if(!empty($pengaturan['nomor_wa'])): ?>
                                <?php 
                                    $wa_raw = preg_replace('/[^0-9]/', '', $pengaturan['nomor_wa']);
                                    if(substr($wa_raw, 0, 1) == '0') $wa_raw = '62' . substr($wa_raw, 1);
                                ?>
                                <button type="button" onclick="bukaModalWAUmum('<?= $wa_raw ?>')" class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white border border-[#25D366]/20 rounded-lg text-sm font-bold transition-all outline-none">
                                    <i class="fa-brands fa-whatsapp text-lg"></i> Chat Admin Web
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 bg-brand-100 text-brand-500 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <h4 class="font-bold text-dark text-lg mb-1">Email Resmi</h4>
                            <p class="text-gray-600 text-sm leading-relaxed"><?= htmlspecialchars($pengaturan['email'] ?? '-') ?></p>
                        </div>
                    </div>
                    
                    <div class="pt-8 border-t border-gray-200 mt-4">
                        <h4 class="font-bold text-dark mb-5">Ikuti Media Sosial Kami:</h4>
                        <div class="flex gap-4">
                            <a href="<?= htmlspecialchars($pengaturan['facebook'] ?? '#') ?>" class="w-12 h-12 rounded-full bg-blue-600 flex justify-center items-center hover:bg-blue-700 text-white shadow-md transition-all hover:-translate-y-1"><i class="fa-brands fa-facebook-f text-xl"></i></a>
                            <a href="<?= htmlspecialchars($pengaturan['instagram'] ?? '#') ?>" class="w-12 h-12 rounded-full bg-gradient-to-tr from-yellow-500 via-pink-500 to-purple-600 flex justify-center items-center hover:opacity-90 text-white shadow-md transition-all hover:-translate-y-1"><i class="fa-brands fa-instagram text-xl"></i></a>
                            <a href="<?= htmlspecialchars($pengaturan['youtube'] ?? '#') ?>" class="w-12 h-12 rounded-full bg-red-600 flex justify-center items-center hover:bg-red-700 text-white shadow-md transition-all hover:-translate-y-1"><i class="fa-brands fa-youtube text-xl"></i></a>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 md:p-10 rounded-3xl border border-gray-100 shadow-sm relative overflow-hidden">
                    <h3 class="text-2xl font-bold text-dark mb-2">Kirim <span class="text-brand-500">Pesan</span></h3>
                    <p class="text-gray-500 text-sm mb-6">Punya pertanyaan seputar sekolah? Jangan ragu untuk menghubungi kami.</p>
                    
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-brand-50 rounded-full mix-blend-multiply -z-10"></div>
                    
                    <form id="formPesan" onsubmit="kirimPesanMasuk(event)" class="space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="pesan_nama" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none text-sm transition-colors" placeholder="Nama Anda">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                                <input type="email" id="pesan_email" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none text-sm transition-colors" placeholder="email@anda.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Subjek / Topik <span class="text-red-500">*</span></label>
                            <input type="text" id="pesan_subjek" required class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none text-sm transition-colors" placeholder="Topik pertanyaan Anda">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Isi Pesan <span class="text-red-500">*</span></label>
                            <textarea id="pesan_isi" required rows="4" class="w-full px-4 py-3 bg-slate-50 border border-gray-200 rounded-xl focus:border-brand-500 focus:bg-white outline-none text-sm resize-none transition-colors" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                        </div>
                        <button type="submit" id="btnKirimPesan" class="w-full py-4 bg-dark hover:bg-brand-500 text-white rounded-xl font-bold text-sm shadow-md transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-paper-plane mr-2"></i> Kirim Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-12 bg-gray-200 rounded-3xl overflow-hidden h-[400px] border border-gray-300 shadow-inner relative" data-aos="fade-up">
                <?php 
                    $map_input = !empty($pengaturan['map_sekolah']) ? $pengaturan['map_sekolah'] : "";
                    $link_map_sekolah = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126214.4536034177!2d115.13110292554743!3d-8.672673238128913!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2409b0e5e80db%3A0xe27334e8ccb9374a!2sDenpasar%2C%20Kota%20Denpasar%2C%20Bali!5e0!3m2!1sid!2sid!4v1710600000000!5m2!1sid!2sid"; 
                    
                    if (!empty($map_input)) {
                        if (preg_match('/src="([^"]+)"/', $map_input, $matches)) {
                            $link_map_sekolah = $matches[1];
                        } 
                        else {
                            $link_map_sekolah = $map_input;
                        }
                    }
                ?>
                <iframe src="<?= htmlspecialchars($link_map_sekolah) ?>" class="absolute top-0 left-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </div>
    </section>

    <footer class="bg-dark text-gray-300 py-12 border-t border-slate-800 text-sm">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <img src="<?= $logo_sekolah ?>" class="h-12 mb-6 mx-auto object-contain" alt="Logo">
            <p class="text-gray-400 max-w-md mx-auto mb-6"><?= htmlspecialchars($pengaturan['deskripsi_singkat'] ?? 'Pendidikan Berkarakter dan Berbasis Digital.') ?></p>
            <div class="border-t border-slate-800 pt-6 text-xs text-gray-500 flex flex-col md:flex-row justify-between items-center max-w-4xl mx-auto">
                <p>© <?= date('Y') ?> <?= $nama_sekolah ?>. All Rights Reserved.</p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <a href="#sejarah" class="hover:text-white">Tentang Kami</a>
                    <a href="#contact" class="hover:text-white">Kontak</a>
                    <a href="#spmb" class="hover:text-white">Pendaftaran</a>
                </div>
            </div>
        </div>
    </footer>

    <?php if($popup_aktif == '1' && !empty($popup_foto)): ?>
    <div id="promoPopup" class="fixed inset-0 z-[200] bg-dark/80 backdrop-blur-sm flex justify-center items-center p-4 opacity-0 pointer-events-none transition-opacity duration-300">
        <div id="promoPopupContent" class="bg-white rounded-2xl w-full max-w-md overflow-hidden shadow-2xl relative transform scale-95 transition-transform duration-300 border-4 border-white">
            <button onclick="tutupPopupPengumuman()" class="absolute top-3 right-3 w-8 h-8 bg-black/50 hover:bg-red-500 text-white rounded-full flex justify-center items-center z-10 transition-colors shadow-sm border border-white/20">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="w-full bg-slate-100 flex items-center justify-center relative min-h-[250px]">
                <img src="<?= $popup_foto ?>" class="w-full h-auto max-h-[70vh] object-contain" alt="Pengumuman Penting">
            </div>
            <?php if(!empty($pengaturan['popup_link'])): ?>
            <div class="p-5 bg-white text-center border-t border-gray-100">
                <a href="<?= $popup_link ?>" class="inline-block w-full py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-xl font-bold shadow-md shadow-brand-500/30 transition-transform transform hover:-translate-y-1 text-sm uppercase tracking-wider">
                    <?= $popup_teks ?>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cek Session Storage agar popup tidak muncul berkali-kali saat refresh
            if(!sessionStorage.getItem('popupPengumumanDitutup')) {
                setTimeout(() => {
                    const popup = document.getElementById('promoPopup');
                    const content = document.getElementById('promoPopupContent');
                    if(popup && content) {
                        popup.classList.remove('opacity-0', 'pointer-events-none');
                        content.classList.remove('scale-95');
                    }
                }, 1000); // Popup muncul setelah 1 detik halaman dimuat
            }
        });

        function tutupPopupPengumuman() {
            const popup = document.getElementById('promoPopup');
            const content = document.getElementById('promoPopupContent');
            if(popup && content) {
                popup.classList.add('opacity-0', 'pointer-events-none');
                content.classList.add('scale-95');
                // Simpan ke memori sesi browser
                sessionStorage.setItem('popupPengumumanDitutup', 'true');
            }
        }
    </script>
    <?php endif; ?>

    <div id="modalWA" class="fixed inset-0 z-[100] bg-dark/80 backdrop-blur-sm hidden flex justify-center items-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl relative p-8">
            <button onclick="document.getElementById('modalWA').classList.add('hidden')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 hover:bg-red-100 text-gray-500 hover:text-red-500 rounded-full flex justify-center items-center"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-xl font-bold text-dark text-center mb-6">Konseling <span class="text-[#25D366]">WhatsApp</span></h3>
            <form id="formWA" onsubmit="kirimWA(event)" class="space-y-4">
                <input type="hidden" id="wa_nomor">
                <input type="hidden" id="wa_guru">
                <div><label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label><input type="text" id="wa_nama" required class="w-full px-4 py-2.5 bg-slate-50 border rounded-xl outline-none text-sm"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs font-bold text-gray-700 mb-1">Kelas</label><input type="text" id="wa_kelas" required class="w-full px-4 py-2.5 bg-slate-50 border rounded-xl outline-none text-sm" placeholder="X / XI / XII"></div>
                    <div><label class="block text-xs font-bold text-gray-700 mb-1">Jurusan</label><input type="text" id="wa_jurusan" required class="w-full px-4 py-2.5 bg-slate-50 border rounded-xl outline-none text-sm" placeholder="MM/PH/KL"></div>
                </div>
                <div><label class="block text-xs font-bold text-gray-700 mb-1">Pesan Konsultasi</label><textarea id="wa_pesan" required rows="3" class="w-full px-4 py-2.5 bg-slate-50 border rounded-xl outline-none text-sm resize-none"></textarea></div>
                <button type="submit" class="w-full py-3 bg-[#25D366] hover:bg-emerald-600 text-white rounded-xl font-bold text-sm shadow-md transition-all"><i class="fa-solid fa-paper-plane mr-2"></i> Lanjutkan ke WhatsApp</button>
            </form>
        </div>
    </div>
    
    <div id="modalWAUmum" class="fixed inset-0 z-[100] bg-dark/80 backdrop-blur-sm hidden flex justify-center items-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl relative p-8">
            <button onclick="document.getElementById('modalWAUmum').classList.add('hidden')" class="absolute top-4 right-4 w-8 h-8 bg-gray-100 hover:bg-red-100 text-gray-500 hover:text-red-500 rounded-full flex justify-center items-center"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-xl font-bold text-dark text-center mb-6">Hubungi <span class="text-[#25D366]">WhatsApp</span></h3>
            <form id="formWAUmum" onsubmit="kirimWAUmum(event)" class="space-y-4">
                <input type="hidden" id="wa_umum_nomor">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Anda <span class="text-red-500">*</span></label>
                    <input type="text" id="wa_umum_nama" required class="w-full px-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl outline-none text-sm" placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Maksud / Pertanyaan <span class="text-red-500">*</span></label>
                    <textarea id="wa_umum_pesan" required rows="4" class="w-full px-4 py-2.5 bg-slate-50 border border-gray-200 rounded-xl outline-none text-sm resize-none" placeholder="Tuliskan maksud dan tujuan Anda..."></textarea>
                </div>
                <button type="submit" class="w-full py-3 bg-[#25D366] hover:bg-emerald-600 text-white rounded-xl font-bold text-sm shadow-md transition-all flex justify-center items-center">
                    <i class="fa-brands fa-whatsapp text-lg mr-2"></i> Lanjutkan ke WhatsApp
                </button>
            </form>
        </div>
    </div>

    <div id="modalSPMB" class="fixed inset-0 z-[100] bg-dark/90 backdrop-blur-sm hidden flex justify-center items-center p-4 md:p-10">
        <div class="bg-white rounded-3xl w-full max-w-4xl h-[85vh] md:h-[90vh] overflow-hidden shadow-2xl relative flex flex-col">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-slate-50 relative z-20 shadow-sm">
                <h3 id="judulModalSPMB" class="text-lg md:text-xl font-bold text-dark flex items-center gap-2"><i class="fa-solid fa-file-signature text-brand-500"></i> Formulir Pendaftaran</h3>
                <button onclick="tutupModalSPMB()" class="w-8 h-8 bg-gray-200 hover:bg-red-100 text-gray-600 hover:text-red-500 rounded-full flex justify-center items-center transition-colors"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div class="flex-1 w-full bg-gray-100 relative">
                <div id="loadingSPMB" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 bg-white z-0">
                    <div class="loader-pulse mb-3"></div>
                    <p class="text-sm font-semibold animate-pulse">Menghubungkan ke server...</p>
                </div>
                <iframe id="iframeSPMB" src="" class="absolute inset-0 w-full h-full border-0 z-10" onload="document.getElementById('loadingSPMB').style.display='none'"></iframe>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind('[data-fancybox="gallery"]', {});
        Fancybox.bind('[data-fancybox="struktur"]', {});

        const galeriItems = document.querySelectorAll('.galeri-item');
        const galeriBtns = document.querySelectorAll('.galeri-filter-btn');
        const btnLoadGaleri = document.getElementById('btn-load-galeri');
        const loadMoreContainer = document.getElementById('galeri-load-more-container');
        
        let currentGaleriFilter = 'all';
        let galeriItemsToShow = 8; 
        const galeriIncrement = 8; 

        function renderGaleri() {
            let matchCount = 0;
            let visibleCount = 0;

            galeriItems.forEach(item => {
                const type = item.getAttribute('data-jenis');
                const isMatch = (currentGaleriFilter === 'all' || currentGaleriFilter === type);

                if (isMatch) {
                    matchCount++;
                    if (visibleCount < galeriItemsToShow) {
                        item.classList.remove('hidden');
                        item.classList.add('galeri-show');
                        visibleCount++;
                    } else {
                        item.classList.add('hidden');
                        item.classList.remove('galeri-show');
                    }
                } else {
                    item.classList.add('hidden');
                    item.classList.remove('galeri-show');
                }
            });

            if (matchCount > galeriItemsToShow) {
                loadMoreContainer.classList.remove('hidden');
            } else {
                loadMoreContainer.classList.add('hidden');
            }
        }

        galeriBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                galeriBtns.forEach(b => {
                    b.classList.remove('bg-brand-500', 'text-white', 'shadow-md');
                    b.classList.add('bg-white', 'text-gray-600', 'shadow-sm');
                });
                
                const targetBtn = e.currentTarget;
                targetBtn.classList.remove('bg-white', 'text-gray-600', 'shadow-sm');
                targetBtn.classList.add('bg-brand-500', 'text-white', 'shadow-md');

                currentGaleriFilter = targetBtn.getAttribute('data-filter');
                galeriItemsToShow = 8; 
                renderGaleri();
            });
        });

        if (btnLoadGaleri) {
            btnLoadGaleri.addEventListener('click', () => {
                galeriItemsToShow += galeriIncrement;
                renderGaleri();
            });
        }

        if (galeriItems.length > 0) {
            renderGaleri();
        }

        const btnMenu = document.getElementById('mobile-menu-btn');
        const panelMenu = document.getElementById('mobile-menu-panel');
        const iconMenu = document.getElementById('mobile-icon');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        btnMenu.addEventListener('click', () => {
            panelMenu.classList.toggle('hidden');
            if(panelMenu.classList.contains('hidden')) {
                iconMenu.classList.replace('fa-xmark', 'fa-bars');
                iconMenu.classList.remove('text-brand-500');
            } else {
                iconMenu.classList.replace('fa-bars', 'fa-xmark');
                iconMenu.classList.add('text-brand-500');
            }
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                panelMenu.classList.add('hidden');
                iconMenu.classList.replace('fa-xmark', 'fa-bars');
                iconMenu.classList.remove('text-brand-500');
            });
        });

        function toggleJurusan(id) {
            const desc = document.getElementById('desc-jur-' + id);
            const btn = document.getElementById('btn-jur-' + id);
            const btnText = btn.querySelector('span');
            const btnIcon = btn.querySelector('i');

            if (desc.classList.contains('line-clamp-3')) {
                desc.classList.remove('line-clamp-3');
                btnText.textContent = 'Tutup Deskripsi';
                btnIcon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            } else {
                desc.classList.add('line-clamp-3');
                btnText.textContent = 'Baca Selengkapnya';
                btnIcon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            }
        }
        
        function toggleBerita(id) {
            const desc = document.getElementById('desc-berita-' + id);
            const btn = document.getElementById('btn-berita-' + id);
            const btnText = btn.querySelector('span');
            const btnIcon = btn.querySelector('i');

            if (desc.classList.contains('line-clamp-3')) {
                desc.classList.remove('line-clamp-3');
                btnText.textContent = 'Tutup Berita';
                btnIcon.classList.replace('fa-arrow-right-long', 'fa-arrow-up-long');

                let formData = new FormData();
                formData.append('action', 'track_view');
                formData.append('id', id);
                fetch(window.location.href, { method: 'POST', body: formData }).catch(error => console.error(error));
            } else {
                desc.classList.add('line-clamp-3');
                btnText.textContent = 'Baca Selengkapnya';
                btnIcon.classList.replace('fa-arrow-up-long', 'fa-arrow-right-long');
            }
        }

        function bukaModalWA(nomor, guru) {
            document.getElementById('wa_nomor').value = nomor; document.getElementById('wa_guru').value = guru; document.getElementById('modalWA').classList.remove('hidden');
        }
        function kirimWA(e) {
            e.preventDefault();
            let text = `Om Swastyastu Bapak/Ibu ${document.getElementById('wa_guru').value}.\n\nPerkenalkan, saya *${document.getElementById('wa_nama').value}* dari kelas *${document.getElementById('wa_kelas').value}* jurusan *${document.getElementById('wa_jurusan').value}*.\n\nSaya ingin berkonsultasi mengenai:\n_${document.getElementById('wa_pesan').value}_`;
            window.open(`https://wa.me/${document.getElementById('wa_nomor').value}?text=${encodeURIComponent(text)}`, '_blank');
            document.getElementById('modalWA').classList.add('hidden');
        }

        function bukaModalWAUmum(nomor) {
            document.getElementById('wa_umum_nomor').value = nomor;
            document.getElementById('modalWAUmum').classList.remove('hidden');
        }
        function kirimWAUmum(e) {
            e.preventDefault();
            const btn = document.querySelector('#formWAUmum button[type="submit"]');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengirim & Membuka WA...';
            btn.disabled = true;

            let nomor = document.getElementById('wa_umum_nomor').value;
            let nama = document.getElementById('wa_umum_nama').value;
            let pesan = document.getElementById('wa_umum_pesan').value;
            
            let text = `Om Swastyastu Admin.\n\nPerkenalkan, nama saya *${nama}*.\nSaya ingin menyampaikan pesan/pertanyaan:\n_${pesan}_`;
            
            let formData = new FormData();
            formData.append('action', 'kirim_pesan');
            formData.append('nama', nama);
            formData.append('email', 'whatsapp@' + nama.replace(/\s+/g, '').toLowerCase() + '.com');
            formData.append('subjek', 'Pesan via WhatsApp Popup');
            formData.append('pesan', pesan);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                document.getElementById('modalWAUmum').classList.add('hidden');
                document.getElementById('formWAUmum').reset();
                
                window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(text)}`, '_blank');
                
                Swal.fire({
                    icon: 'success', 
                    title: 'Dialihkan ke WhatsApp!', 
                    text: 'Pesan Anda juga otomatis tersimpan di sistem notifikasi kami.', 
                    confirmButtonColor: '#f97316'
                });
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                document.getElementById('modalWAUmum').classList.add('hidden');
                window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(text)}`, '_blank');
            });
        }

        function bukaModalSPMB(url, title) {
            if(!url || url.trim() === '') {
                Swal.fire({ icon: 'info', title: 'Tautan Kosong', text: 'Admin belum menyematkan link formulir untuk pilihan ini.', confirmButtonColor: '#f97316' });
                return;
            }
            document.getElementById('judulModalSPMB').innerHTML = '<i class="fa-solid fa-file-signature text-brand-500 mr-2"></i>' + title;
            document.getElementById('loadingSPMB').style.display = 'flex';
            document.getElementById('iframeSPMB').src = url;
            document.getElementById('modalSPMB').classList.remove('hidden');
        }

        function tutupModalSPMB() {
            document.getElementById('modalSPMB').classList.add('hidden');
            document.getElementById('iframeSPMB').src = '';
        }

        function kirimPesanMasuk(e) {
            e.preventDefault();
            
            const btn = document.getElementById('btnKirimPesan');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Mengirim Pesan...';
            btn.disabled = true;

            let formData = new FormData();
            formData.append('action', 'kirim_pesan');
            formData.append('nama', document.getElementById('pesan_nama').value);
            formData.append('email', document.getElementById('pesan_email').value);
            formData.append('subjek', document.getElementById('pesan_subjek').value);
            formData.append('pesan', document.getElementById('pesan_isi').value);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                if(data.trim() === 'success') {
                    Swal.fire({
                        icon: 'success', 
                        title: 'Terkirim!', 
                        text: 'Terima kasih, pesan Anda telah berhasil dikirimkan.', 
                        confirmButtonColor: '#f97316'
                    });
                    document.getElementById('formPesan').reset(); 
                } else {
                    Swal.fire({icon: 'error', title: 'Gagal!', text: data.trim(), confirmButtonColor: '#dc2626'});
                }
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                Swal.fire({icon: 'error', title: 'Gagal!', text: 'Koneksi jaringan terputus.', confirmButtonColor: '#dc2626'});
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, offset: 50 });
        var swiper = new Swiper(".mySwiper", { loop: true, autoplay: { delay: 4000 }, pagination: { el: ".swiper-pagination", clickable: true } });
    </script>
</body>
</html>