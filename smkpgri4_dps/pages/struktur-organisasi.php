<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/struktur-organisasi.php
 * FUNGSI: Menampilkan Bagan/Daftar Struktur Kepemimpinan Sekolah.
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#f97316 1px, transparent 1px); background-size: 30px 30px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Struktur <span class="text-brand-500">Organisasi</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Mengenal lebih dekat jajaran pimpinan dan manajemen yang berdedikasi untuk kemajuan SMK PGRI 4 Denpasar.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-center mb-16 relative">
            <div class="bg-white rounded-3xl p-6 shadow-xl border-t-4 border-brand-500 w-full max-w-sm text-center relative z-10 transform hover:-translate-y-2 transition-transform duration-300">
                <div class="w-32 h-32 mx-auto rounded-full bg-slate-200 border-4 border-white shadow-lg mb-4 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=300" alt="Kepala Sekolah" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-bold text-dark">Nama Kepala Sekolah, S.Pd., M.Pd.</h3>
                <p class="text-brand-500 font-semibold text-sm mt-1 mb-3">Kepala Sekolah</p>
                <div class="w-12 h-1 bg-brand-100 mx-auto rounded-full"></div>
            </div>
            <div class="absolute w-0.5 h-16 bg-gray-300 left-1/2 transform -translate-x-1/2 -bottom-16 hidden md:block"></div>
        </div>

        <div class="relative w-full max-w-4xl mx-auto hidden md:block mb-8">
            <div class="absolute top-0 left-[15%] right-[15%] h-0.5 bg-gray-300"></div>
            <div class="absolute top-0 left-[15%] w-0.5 h-8 bg-gray-300"></div>
            <div class="absolute top-0 left-1/2 w-0.5 h-8 bg-gray-300 transform -translate-x-1/2"></div>
            <div class="absolute top-0 right-[15%] w-0.5 h-8 bg-gray-300"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto mb-20 relative z-10">
            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-200 shadow-sm mb-4 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300" alt="Waka Kurikulum" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-dark">Nama Waka, S.Pd.</h4>
                <p class="text-gray-500 text-sm mt-1">Wakasek Kurikulum</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-200 shadow-sm mb-4 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=300" alt="Waka Kesiswaan" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-dark">Nama Waka, S.Pd.</h4>
                <p class="text-gray-500 text-sm mt-1">Wakasek Kesiswaan</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 text-center hover:shadow-xl transition-shadow duration-300">
                <div class="w-24 h-24 mx-auto rounded-full bg-slate-200 shadow-sm mb-4 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&q=80&w=300" alt="Waka Sarpras" class="w-full h-full object-cover">
                </div>
                <h4 class="text-lg font-bold text-dark">Nama Waka, S.Pd.</h4>
                <p class="text-gray-500 text-sm mt-1">Wakasek Sarana Prasarana</p>
            </div>
        </div>

        <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-slate-800">Kepala Program Keahlian</h3>
            <div class="w-16 h-1 bg-brand-500 mx-auto rounded-full mt-2"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-orange-100 flex-shrink-0 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&q=80&w=200" alt="Kaprog Kuliner" class="w-full h-full object-cover">
                </div>
                <div class="text-left">
                    <h5 class="font-bold text-dark text-sm">Nama Kaprog, S.Tr.Par.</h5>
                    <p class="text-brand-500 text-xs font-semibold">Kaprog Kuliner</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-blue-100 flex-shrink-0 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1590650153855-d9e808231d41?auto=format&fit=crop&q=80&w=200" alt="Kaprog Perhotelan" class="w-full h-full object-cover">
                </div>
                <div class="text-left">
                    <h5 class="font-bold text-dark text-sm">Nama Kaprog, S.ST.Par.</h5>
                    <p class="text-blue-500 text-xs font-semibold">Kaprog Perhotelan</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-purple-100 flex-shrink-0 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200" alt="Kaprog DKV" class="w-full h-full object-cover">
                </div>
                <div class="text-left">
                    <h5 class="font-bold text-dark text-sm">Nama Kaprog, S.Sn.</h5>
                    <p class="text-purple-500 text-xs font-semibold">Kaprog DKV</p>
                </div>
            </div>
        </div>

    </div>
</section>