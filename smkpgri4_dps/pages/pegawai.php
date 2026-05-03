<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/pegawai.php
 * FUNGSI: Menampilkan Direktori Profil Tenaga Kependidikan (Pegawai/Staf).
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#3b82f6 1px, transparent 1px); background-size: 30px 30px;"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Staf & <span class="text-blue-500">Pegawai</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Mengenal para tenaga kependidikan hebat yang memastikan operasional dan pelayanan administrasi SMK PGRI 4 Denpasar berjalan prima.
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
                <input type="text" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm focus:border-blue-500 focus:bg-white focus:ring-0 transition-all" placeholder="Cari nama pegawai atau bagian...">
            </div>
            <div class="w-full md:w-auto flex gap-2">
                <select class="block w-full md:w-56 py-3 px-4 bg-slate-50 border-transparent rounded-xl text-sm focus:border-blue-500 focus:bg-white focus:ring-0 transition-all cursor-pointer">
                    <option value="">Semua Divisi</option>
                    <option value="tu">Tata Usaha (TU)</option>
                    <option value="perpustakaan">Perpustakaan</option>
                    <option value="laboran">Laboran / Teknisi</option>
                    <option value="keamanan">Keamanan & Kebersihan</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-blue-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=300" alt="Pegawai" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-blue-500 transition-colors">Bpk. Wayan Contoh</h3>
                <p class="text-blue-500 text-sm font-medium mb-3">Kepala Tata Usaha (KTU)</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1975xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-brand-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&q=80&w=300" alt="Pegawai" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-brand-500 transition-colors">Ibu Ketut Contoh</h3>
                <p class="text-brand-500 text-sm font-medium mb-3">Staf Administrasi & Keuangan</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIP. 1982xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-purple-500 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=300" alt="Pegawai" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-purple-500 transition-colors">Kadek Contoh, S.I.Pust</h3>
                <p class="text-purple-500 text-sm font-medium mb-3">Pustakawan</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIK. 2015xxxx</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group text-center p-6 hover:-translate-y-2">
                <div class="relative w-32 h-32 mx-auto mb-4">
                    <div class="absolute inset-0 bg-slate-700 rounded-full transform scale-0 group-hover:scale-105 transition-transform duration-300"></div>
                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=300" alt="Pegawai" class="relative w-full h-full object-cover rounded-full border-4 border-white shadow-md z-10">
                </div>
                <h3 class="text-lg font-bold text-dark mb-1 group-hover:text-slate-700 transition-colors">Bpk. Nyoman Contoh</h3>
                <p class="text-slate-500 text-sm font-medium mb-3">Kepala Keamanan (Satpam)</p>
                <div class="flex justify-center gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-gray-500 text-xs rounded-full border border-gray-200">NIK. 2010xxxx</span>
                </div>
            </div>

        </div>

        <div class="mt-12 text-center">
            <button class="px-8 py-3 bg-white border-2 border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white rounded-full font-bold transition-all shadow-sm">
                Muat Lebih Banyak
            </button>
        </div>

    </div>
</section>