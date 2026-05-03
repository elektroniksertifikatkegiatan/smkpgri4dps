<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/detail-berita.php
 * FUNGSI: Menampilkan isi lengkap dari satu artikel/berita secara detail.
 */

// Simulasi mengambil ID berita dari URL (contoh: ?page=detail-berita&id=1)
// Nanti di tahap Back-End, ID ini digunakan untuk Query ke database.
$id_berita = isset($_GET['id']) ? $_GET['id'] : 0;
?>

<section class="pt-28 pb-10 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <nav class="flex text-sm text-gray-500 mb-6 gap-2">
            <a href="<?= base_url('?page=home') ?>" class="hover:text-brand-500 transition-colors">Beranda</a>
            <span>/</span>
            <a href="<?= base_url('?page=berita') ?>" class="hover:text-brand-500 transition-colors">Berita</a>
            <span>/</span>
            <span class="text-brand-500 font-semibold">Prestasi</span>
        </nav>

        <div class="mb-8">
            <div class="inline-block px-3 py-1 bg-brand-50 text-brand-500 font-bold text-xs rounded-full border border-brand-100 mb-4">
                Prestasi
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-dark leading-tight mb-6">
                Siswa Jurusan Kuliner Raih Juara 1 Lomba Memasak Tingkat Provinsi Bali
            </h1>
            <div class="flex flex-wrap items-center gap-4 md:gap-6 text-sm text-gray-500 border-b border-gray-100 pb-6">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                    <span>12 Maret 2026</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Oleh Admin Humas</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <span>1,204 kali dibaca</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="w-full h-[300px] md:h-[500px] rounded-3xl overflow-hidden mb-10 shadow-lg relative group">
            <img src="https://images.unsplash.com/photo-1555244406-9b50b59b3af3?auto=format&fit=crop&q=80&w=1200" alt="Juara Memasak" class="w-full h-full object-cover">
        </div>

        <article class="prose max-w-none text-gray-600 text-lg leading-loose space-y-6">
            <p>
                <span class="text-4xl font-bold float-left text-brand-500 mr-2 mt-1 leading-none">D</span>enpasar — Prestasi membanggakan kembali ditorehkan oleh siswa-siswi SMK PGRI 4 Denpasar. Tim perwakilan dari program keahlian Kuliner berhasil menyabet gelar Juara 1 dalam ajang "Bali Culinary Challenge 2026" yang diselenggarakan pada tanggal 10 Maret 2026 lalu.
            </p>
            <p>
                Lomba memasak bergengsi tingkat provinsi ini diikuti oleh lebih dari 30 SMK dan sekolah kejuruan lainnya dari seluruh kabupaten/kota se-Bali. Tim SMK PGRI 4 Denpasar yang terdiri dari I Wayan Putu (Kelas XII Kuliner 1), Ni Kadek Ayu (Kelas XI Kuliner 2), dan Komang Budi (Kelas XI Kuliner 1) berhasil memukau para juri dengan hidangan bertema "Fusion Balinese Cuisine".
            </p>
            <h3 class="text-2xl font-bold text-dark mt-8 mb-4">Inovasi Menu yang Memukau Juri</h3>
            <p>
                Kepala Program Keahlian Kuliner, menyampaikan rasa bangganya atas pencapaian anak didiknya. "Mereka berlatih sangat keras selama satu bulan terakhir, bahkan sering pulang malam untuk menyempurnakan resep. Kemenangan ini adalah buah dari kedisiplinan dan kreativitas mereka," ujarnya.
            </p>
            <p>
                Dalam kompetisi tersebut, tim menyajikan hidangan pembuka berupa <em>Srombotan Roll with Sambal Matah Emulsion</em>, hidangan utama <em>Pan-seared Duck Breast with Basa Genep Reduction</em>, dan hidangan penutup berupa <em>Deconstructed Dadar Gulung</em>. Kombinasi rasa autentik Bali dengan teknik memasak modern (molecular gastronomy) menjadi kunci utama kemenangan mereka.
            </p>
            <blockquote class="pl-6 border-l-4 border-brand-500 italic text-xl text-gray-700 my-8 bg-slate-50 py-4 pr-4 rounded-r-lg">
                "Kemenangan ini kami persembahkan untuk sekolah dan para guru yang tak lelah membimbing kami. Ini memotivasi kami untuk terus belajar dan siap menghadapi dunia industri profesional." – I Wayan Putu, Ketua Tim.
            </blockquote>
            <p>
                Dengan prestasi ini, SMK PGRI 4 Denpasar semakin mengukuhkan posisinya sebagai salah satu sekolah vokasi pariwisata terbaik di Bali. Kepala Sekolah turut memberikan apresiasi tinggi dan berharap prestasi ini dapat memicu semangat siswa dari jurusan lain untuk ikut berprestasi di bidangnya masing-masing.
            </p>
        </article>

        <div class="mt-12 pt-6 border-t border-gray-100 flex items-center justify-between">
            <span class="font-bold text-dark text-sm">Bagikan Artikel:</span>
            <div class="flex gap-2">
                <button class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors shadow-sm"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></button>
                <button class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition-colors shadow-sm"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></button>
            </div>
        </div>

    </div>
</section>

<section class="py-16 bg-slate-50 border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h3 class="text-2xl font-bold text-dark mb-8">Baca Berita <span class="text-brand-500">Lainnya</span></h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="#" class="group flex items-center gap-4 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&q=80&w=200" alt="Thumb" class="w-24 h-24 object-cover rounded-xl flex-shrink-0">
                <div>
                    <span class="text-xs text-blue-500 font-bold mb-1 block">Pengumuman</span>
                    <h4 class="font-bold text-dark text-sm leading-snug group-hover:text-brand-500 transition-colors line-clamp-2">Jadwal Ujian Masuk Gelombang Pertama Tahun Ajaran Baru</h4>
                </div>
            </a>
            <a href="#" class="group flex items-center gap-4 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all">
                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=200" alt="Thumb" class="w-24 h-24 object-cover rounded-xl flex-shrink-0">
                <div>
                    <span class="text-xs text-purple-500 font-bold mb-1 block">Kegiatan Siswa</span>
                    <h4 class="font-bold text-dark text-sm leading-snug group-hover:text-brand-500 transition-colors line-clamp-2">Pameran Karya Kreatif Jurusan DKV: Menggabungkan Seni dan Teknologi</h4>
                </div>
            </a>
        </div>
        
    </div>
</section>