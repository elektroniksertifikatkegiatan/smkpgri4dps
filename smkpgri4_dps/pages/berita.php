<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/berita.php
 * FUNGSI: Menampilkan Daftar Berita, Artikel, dan Pengumuman Sekolah.
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Berita & <span class="text-brand-500">Pengumuman</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Dapatkan informasi terbaru seputar kegiatan, prestasi, dan pengumuman resmi dari SMK PGRI 4 Denpasar.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col lg:flex-row justify-between items-center gap-6 mb-12">
            <div class="flex flex-wrap gap-2 w-full lg:w-auto overflow-x-auto no-scrollbar pb-2 lg:pb-0">
                <button class="px-5 py-2 bg-brand-500 text-white text-sm font-semibold rounded-full shadow-sm whitespace-nowrap">Semua Berita</button>
                <button class="px-5 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all whitespace-nowrap">Akademik</button>
                <button class="px-5 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all whitespace-nowrap">Prestasi</button>
                <button class="px-5 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all whitespace-nowrap">Kegiatan Siswa</button>
                <button class="px-5 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all whitespace-nowrap">Pengumuman</button>
            </div>

            <div class="w-full lg:w-80 relative flex-shrink-0">
                <input type="text" class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-full text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition-all shadow-sm" placeholder="Cari artikel...">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <article class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group flex flex-col h-full hover:-translate-y-2">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1555244406-9b50b59b3af3?auto=format&fit=crop&q=80&w=800" alt="Thumbnail" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-brand-500 text-white text-xs font-bold rounded-full shadow-md">Prestasi</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>12 Maret 2026</span>
                        <span class="mx-1">&bull;</span>
                        <span>Oleh Admin</span>
                    </div>
                    <a href="<?= base_url('?page=detail-berita&id=1') ?>" class="block group-hover:text-brand-500 transition-colors">
                        <h3 class="text-xl font-bold text-dark mb-3 line-clamp-2 leading-tight">Siswa Jurusan Kuliner Raih Juara 1 Lomba Memasak Tingkat Provinsi Bali</h3>
                    </a>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3 flex-grow">
                        Tim perwakilan jurusan Kuliner SMK PGRI 4 Denpasar berhasil mengharumkan nama sekolah dengan menyabet gelar juara pertama pada ajang...
                    </p>
                    <a href="<?= base_url('?page=detail-berita&id=1') ?>" class="inline-flex items-center text-brand-500 text-sm font-bold hover:gap-2 transition-all mt-auto">
                        Baca Selengkapnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </article>

            <article class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group flex flex-col h-full hover:-translate-y-2">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&q=80&w=800" alt="Thumbnail" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-blue-500 text-white text-xs font-bold rounded-full shadow-md">Pengumuman</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>08 Maret 2026</span>
                        <span class="mx-1">&bull;</span>
                        <span>Oleh Panitia SPMB</span>
                    </div>
                    <a href="<?= base_url('?page=detail-berita&id=2') ?>" class="block group-hover:text-blue-500 transition-colors">
                        <h3 class="text-xl font-bold text-dark mb-3 line-clamp-2 leading-tight">Jadwal Ujian Masuk Gelombang Pertama Tahun Ajaran Baru</h3>
                    </a>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3 flex-grow">
                        Bagi calon siswa baru yang telah melakukan pendaftaran online, diharap hadir pada tanggal yang telah ditentukan dengan membawa kelengkapan...
                    </p>
                    <a href="<?= base_url('?page=detail-berita&id=2') ?>" class="inline-flex items-center text-blue-500 text-sm font-bold hover:gap-2 transition-all mt-auto">
                        Baca Selengkapnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </article>

            <article class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group flex flex-col h-full hover:-translate-y-2">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=800" alt="Thumbnail" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-purple-500 text-white text-xs font-bold rounded-full shadow-md">Kegiatan Siswa</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                        <span>01 Maret 2026</span>
                        <span class="mx-1">&bull;</span>
                        <span>Oleh OSIS</span>
                    </div>
                    <a href="<?= base_url('?page=detail-berita&id=3') ?>" class="block group-hover:text-purple-500 transition-colors">
                        <h3 class="text-xl font-bold text-dark mb-3 line-clamp-2 leading-tight">Pameran Karya Kreatif Jurusan DKV: Menggabungkan Seni dan Teknologi</h3>
                    </a>
                    <p class="text-gray-500 text-sm mb-6 line-clamp-3 flex-grow">
                        OSIS bersama program keahlian Desain Komunikasi Visual sukses menyelenggarakan pameran karya akhir semester yang mengundang antusiasme...
                    </p>
                    <a href="<?= base_url('?page=detail-berita&id=3') ?>" class="inline-flex items-center text-purple-500 text-sm font-bold hover:gap-2 transition-all mt-auto">
                        Baca Selengkapnya 
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </article>

        </div>

        <div class="mt-16 flex justify-center">
            <nav class="flex items-center gap-2">
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-500 hover:bg-brand-50 hover:text-brand-500 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-brand-500 text-white font-bold shadow-md">1</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-brand-50 hover:text-brand-500 transition-colors shadow-sm font-semibold">2</a>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-600 hover:bg-brand-50 hover:text-brand-500 transition-colors shadow-sm font-semibold">3</a>
                <span class="px-2 text-gray-400">...</span>
                <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-white border border-gray-200 text-gray-500 hover:bg-brand-50 hover:text-brand-500 transition-colors shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </nav>
        </div>

    </div>
</section>