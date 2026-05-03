<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/guru.php
 * FUNGSI: Menampilkan Direktori Profil Tenaga Pendidik (Guru).
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#f97316 1px, transparent 1px); background-size: 30px 30px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Direktori <span class="text-brand-500">Guru</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Mengenal lebih dekat para tenaga pendidik profesional yang berdedikasi membimbing dan mencetak generasi unggul di SMK PGRI 4 Denpasar.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-12 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="w-full md:w-1/2 relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm focus:border-brand-500 focus:bg-white focus:ring-0 transition-all" placeholder="Cari nama guru atau mata pelajaran...">
            </div>
            <div class="w-full md:w-auto flex gap-2">
                <select class="block w-full md:w-56 py-3 px-4 bg-slate-50 border-transparent rounded-xl text-sm focus:border-brand-500 focus:bg-white focus:ring-0 transition-all cursor-pointer">
                    <option value="">Semua Mata Pelajaran</option>
                    <option value="umum">Mata Pelajaran Umum</option>
                    <option value="kuliner">Produktif Kuliner</option>
                    <option value="perhotelan">Produktif Perhotelan</option>
                    <option value="dkv">Produktif DKV</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-brand-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300" alt="Guru" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-brand-500 transition-colors">Dra. Ni Wayan Contoh</h3>
                <p class="text-brand-500 text-sm font-medium mb-3">Matematika</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1980xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-blue-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=300" alt="Guru" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-blue-500 transition-colors">I Putu Contoh, S.Pd.</h3>
                <p class="text-blue-500 text-sm font-medium mb-3">Bahasa Inggris</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1985xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-purple-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&q=80&w=300" alt="Guru" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-purple-500 transition-colors">Chef Made Contoh, S.Tr.Par</h3>
                <p class="text-purple-500 text-sm font-medium mb-3">Produktif Kuliner</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1990xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-brand-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1590650153855-d9e808231d41?auto=format&fit=crop&q=80&w=300" alt="Guru" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-brand-500 transition-colors">Ni Luh Contoh, S.Sn.</h3>
                <p class="text-brand-500 text-sm font-medium mb-3">Produktif DKV</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1992xxxx</span>
                </div>
            </div>

        </div>

        <div class="mt-12 text-center">
            <button class="px-8 py-3 bg-white border-2 border-brand-500 text-brand-500 hover:bg-brand-500 hover:text-white rounded-full font-bold transition-all shadow-sm">
                Muat Lebih Banyak
            </button>
        </div>

    </div>
</section>