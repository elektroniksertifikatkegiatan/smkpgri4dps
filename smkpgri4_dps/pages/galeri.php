<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/galeri.php
 * FUNGSI: Menampilkan Dokumentasi Foto dan Video Kegiatan Sekolah.
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 transform translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 transform -translate-x-1/2 translate-y-1/2"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Galeri <span class="text-brand-500">Sekolah</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Rekam jejak, momen berharga, dan fasilitas unggulan yang ada di lingkungan SMK PGRI 4 Denpasar.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button class="px-6 py-2 bg-brand-500 text-white text-sm font-semibold rounded-full shadow-md transition-all">Semua</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all">Fasilitas Praktek</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all">Kegiatan Siswa</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 text-sm font-semibold rounded-full border border-gray-200 shadow-sm transition-all">Prestasi & Lomba</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="relative group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 aspect-square md:aspect-auto md:h-80">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745a872f?auto=format&fit=crop&q=80&w=800" alt="Dapur Kuliner" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="inline-block px-3 py-1 bg-brand-500 text-white text-xs font-bold rounded-full mb-2 w-max shadow-sm">Fasilitas Praktek</span>
                    <h3 class="text-white font-bold text-lg leading-tight">Dapur Standar Industri Perhotelan Bintang 5</h3>
                </div>
            </div>

            <div class="relative group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 aspect-square md:aspect-auto md:h-80">
                <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&q=80&w=800" alt="Seminar" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="inline-block px-3 py-1 bg-purple-500 text-white text-xs font-bold rounded-full mb-2 w-max shadow-sm">Kegiatan Siswa</span>
                    <h3 class="text-white font-bold text-lg leading-tight">Seminar Digital Marketing bersama DUDI</h3>
                </div>
            </div>

            <div class="relative group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 aspect-square md:aspect-auto md:h-80">
                <img src="https://images.unsplash.com/photo-1555244406-9b50b59b3af3?auto=format&fit=crop&q=80&w=800" alt="Juara" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="inline-block px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full mb-2 w-max shadow-sm">Prestasi & Lomba</span>
                    <h3 class="text-white font-bold text-lg leading-tight">Penyerahan Piala Lomba Memasak Tingkat Provinsi</h3>
                </div>
            </div>

            <div class="relative group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 aspect-square md:aspect-auto md:h-80 lg:col-span-2">
                <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&q=80&w=1200" alt="Lab DKV" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="inline-block px-3 py-1 bg-brand-500 text-white text-xs font-bold rounded-full mb-2 w-max shadow-sm">Fasilitas Praktek</span>
                    <h3 class="text-white font-bold text-xl leading-tight">Laboratorium Komputer DKV Apple iMac</h3>
                </div>
            </div>

            <div class="relative group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 aspect-square md:aspect-auto md:h-80">
                <img src="https://images.unsplash.com/photo-1562790351-d273a961e0e9?auto=format&fit=crop&q=80&w=800" alt="Kamar Hotel" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="inline-block px-3 py-1 bg-brand-500 text-white text-xs font-bold rounded-full mb-2 w-max shadow-sm">Fasilitas Praktek</span>
                    <h3 class="text-white font-bold text-lg leading-tight">Edohotel: Ruang Praktek Housekeeping</h3>
                </div>
            </div>

        </div>

        <div class="mt-14 text-center">
            <button class="inline-flex items-center gap-2 px-8 py-3 bg-white border-2 border-brand-500 text-brand-500 hover:bg-brand-500 hover:text-white rounded-full font-bold transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Muat Foto Lainnya
            </button>
        </div>

    </div>
</section>