<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/home.php
 * FUNGSI: Menampilkan Konten Utama Halaman Beranda (Dinamis).
 */
?>

<section class="relative bg-slate-900 h-[500px] lg:h-[600px] overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&q=80&w=1920" 
             alt="SMK PGRI 4 Banner" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/50 to-transparent"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
        <div class="max-w-2xl text-white">
            <span class="inline-block px-3 py-1 rounded-full bg-brand-500 text-xs font-semibold tracking-wider uppercase mb-4 shadow-lg shadow-brand-500/20">
                Welcome to SMK PGRI 4 Denpasar
            </span>
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                Wujudkan Masa Depan <span class="text-brand-500">Profesional</span> Anda Bersama Kami.
            </h1>
            <p class="text-lg text-gray-300 mb-8 leading-relaxed">
                Pusat pendidikan kejuruan yang berfokus pada keahlian pariwisata dan teknologi kreatif, menghasilkan lulusan siap kerja dan berjiwa wirausaha.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="<?= base_url('?page=spmb') ?>" class="px-8 py-3.5 bg-brand-500 hover:bg-brand-600 text-white rounded-full font-semibold transition-all shadow-lg hover:shadow-brand-500/30 transform hover:-translate-y-1">
                    Daftar Sekarang
                </a>
                <a href="<?= base_url('?page=jurusan') ?>" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white backdrop-blur-md border border-white/30 rounded-full font-semibold transition-all">
                    Lihat Jurusan
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="absolute -top-4 -left-4 w-64 h-64 bg-brand-100 rounded-3xl -z-10"></div>
                <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=800" 
                     alt="Kepala Sekolah" class="rounded-3xl shadow-2xl w-full max-w-md mx-auto object-cover aspect-[4/5]">
                <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl hidden md:block">
                    <p class="text-brand-500 font-bold text-xl italic">"Disiplin, Berbudaya, Berprestasi."</p>
                </div>
            </div>

            <div class="space-y-6">
                <h2 class="text-3xl md:text-4xl font-bold text-dark leading-snug">
                    Mencetak Generasi Unggul di <br><span class="text-brand-500 underline decoration-brand-100 underline-offset-8">Era Digital & Pariwisata</span>
                </h2>
                <p class="text-gray-600 leading-relaxed italic">
                    "Selamat datang di website resmi SMK PGRI 4 Denpasar. Kami berkomitmen memberikan lingkungan belajar yang dinamis dan inovatif bagi para siswa agar mampu bersaing secara global..."
                </p>
                <div class="pt-4 border-t border-gray-100">
                    <h4 class="font-bold text-dark text-lg">Nama Kepala Sekolah, S.Pd., M.Pd.</h4>
                    <p class="text-gray-500">Kepala SMK PGRI 4 Denpasar</p>
                </div>
                <a href="<?= base_url('?page=program-sekolah') ?>" class="inline-flex items-center text-brand-500 font-semibold hover:gap-2 transition-all">
                    Baca Selengkapnya 
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-dark mb-4">Program Keahlian Unggulan</h2>
            <p class="text-gray-500">Kami fokus pada tiga bidang yang memiliki peluang kerja paling tinggi di industri saat ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:-translate-y-2">
                <div class="w-16 h-16 bg-orange-100 text-brand-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand-500 group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Kuliner</h3>
                <p class="text-gray-500 text-sm mb-6">Mempelajari teknik memasak profesional, manajemen dapur, dan seni penyajian makanan kelas dunia.</p>
                <a href="<?= base_url('?page=jurusan') ?>" class="text-brand-500 text-sm font-bold flex items-center gap-2 group-hover:underline">Detail Jurusan &rarr;</a>
            </div>

            <div class="group bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:-translate-y-2">
                <div class="w-16 h-16 bg-blue-100 text-blue-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 16h.01M15 16h.01M15 12h.01M15 8h.01"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Perhotelan</h3>
                <p class="text-gray-500 text-sm mb-6">Fokus pada layanan akomodasi, front office, housekeeping, dan tata hidang standar internasional.</p>
                <a href="<?= base_url('?page=jurusan') ?>" class="text-blue-500 text-sm font-bold flex items-center gap-2 group-hover:underline">Detail Jurusan &rarr;</a>
            </div>

            <div class="group bg-white rounded-3xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:-translate-y-2">
                <div class="w-16 h-16 bg-purple-100 text-purple-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">DKV</h3>
                <p class="text-gray-500 text-sm mb-6">Mengasah kreativitas dalam desain grafis, fotografi, videografi, dan komunikasi visual digital.</p>
                <a href="<?= base_url('?page=jurusan') ?>" class="text-purple-500 text-sm font-bold flex items-center gap-2 group-hover:underline">Detail Jurusan &rarr;</a>
            </div>
        </div>
    </div>
</section>