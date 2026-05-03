<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/spmb.php
 * FUNGSI: Menampilkan Informasi Penerimaan Murid Baru (Alur, Syarat, dan Link Daftar).
 */
?>

<section class="bg-brand-500 py-20 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full">
            <path d="M0,100 C30,0 70,100 100,0 L100,100 Z" fill="#ffffff" />
        </svg>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/20 text-white font-semibold tracking-wider uppercase mb-4 backdrop-blur-sm border border-white/30 text-sm">
            Tahun Ajaran <?= date('Y') ?>/<?= date('Y')+1 ?>
        </span>
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Penerimaan <span class="text-slate-900">Siswa Baru</span></h1>
        <p class="text-white/90 max-w-2xl mx-auto text-lg">
            Bergabunglah bersama SMK PGRI 4 Denpasar. Siapkan dirimu menjadi tenaga profesional yang kompeten, berbudaya, dan siap kerja.
        </p>
    </div>
</section>

<section class="py-10 bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-green-50 text-green-600 rounded-full font-bold text-sm mb-6 border border-green-200 shadow-sm">
            <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
            Pendaftaran Sedang Dibuka
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-2">
            <a href="#" class="px-8 py-4 bg-brand-500 hover:bg-brand-600 text-white font-bold rounded-xl shadow-lg hover:shadow-brand-500/40 transition-all transform hover:-translate-y-1 text-lg flex items-center justify-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Isi Formulir Pendaftaran
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="px-8 py-4 bg-white border-2 border-gray-200 hover:border-brand-500 text-dark font-bold rounded-xl shadow-sm hover:text-brand-500 transition-all flex items-center justify-center gap-2">
                <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Tanya Admin via WA
            </a>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-dark mb-4">Alur <span class="text-brand-500">Pendaftaran</span></h2>
            <p class="text-gray-500">Ikuti langkah-langkah mudah berikut untuk menjadi bagian dari SMK PGRI 4 Denpasar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative group hover:shadow-xl transition-all duration-300">
                <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:-translate-y-2 transition-transform">1</div>
                <h3 class="mt-4 text-xl font-bold text-dark mb-3">Isi Formulir</h3>
                <p class="text-gray-500 text-sm">Klik tombol daftar di atas, isi formulir secara online dengan data diri dan nilai yang valid.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative group hover:shadow-xl transition-all duration-300">
                <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:-translate-y-2 transition-transform">2</div>
                <h3 class="mt-4 text-xl font-bold text-dark mb-3">Upload Berkas</h3>
                <p class="text-gray-500 text-sm">Siapkan scan berkas persyaratan seperti Ijazah/SKL, KK, dan Pas Foto, lalu unggah ke sistem.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative group hover:shadow-xl transition-all duration-300">
                <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:-translate-y-2 transition-transform">3</div>
                <h3 class="mt-4 text-xl font-bold text-dark mb-3">Tes / Wawancara</h3>
                <p class="text-gray-500 text-sm">Mengikuti jadwal tes seleksi atau wawancara singkat (offline/online) sesuai jadwal yang ditentukan.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 relative group hover:shadow-xl transition-all duration-300">
                <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-500 text-white rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:-translate-y-2 transition-transform">4</div>
                <h3 class="mt-4 text-xl font-bold text-dark mb-3">Daftar Ulang</h3>
                <p class="text-gray-500 text-sm">Bagi yang dinyatakan lulus, wajib melakukan daftar ulang dan melengkapi administrasi sekolah.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-900 rounded-3xl p-8 md:p-12 shadow-2xl relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-brand-500/20 rounded-full blur-3xl"></div>
            
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-8 flex items-center gap-3">
                <svg class="w-8 h-8 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Persyaratan Pendaftaran
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 relative z-10">
                <ul class="space-y-4 text-gray-300">
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Lulusan SMP/MTs sederajat tahun berjalan atau tahun sebelumnya.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Fotokopi Surat Keterangan Lulus (SKL) / Ijazah SMP (2 Lembar).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Fotokopi Kartu Keluarga (KK) & Akta Kelahiran (2 Lembar).</span>
                    </li>
                </ul>
                <ul class="space-y-4 text-gray-300">
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Pas Foto berwarna ukuran 3x4 (4 lembar).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Fotokopi KTP Orang Tua / Wali.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Tidak buta warna (khusus pendaftar jurusan DKV).</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>