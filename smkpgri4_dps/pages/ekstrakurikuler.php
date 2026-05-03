<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/ekstrakurikuler.php
 * FUNGSI: Menampilkan Daftar Kegiatan Non-Akademik / Ekstrakurikuler Siswa.
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute -top-20 -right-20 w-72 h-72 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Kegiatan <span class="text-brand-500">Ekstrakurikuler</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Kembangkan bakat, minat, dan potensi kepemimpinanmu di luar jam pelajaran akademik melalui berbagai pilihan kegiatan yang inspiratif.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="px-6 py-2 bg-brand-500 text-white font-semibold rounded-full shadow-md transition-all">Semua</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 font-semibold rounded-full shadow-sm border border-gray-100 transition-all">Wajib</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 font-semibold rounded-full shadow-sm border border-gray-100 transition-all">Olahraga</button>
            <button class="px-6 py-2 bg-white text-gray-600 hover:text-brand-500 hover:bg-brand-50 font-semibold rounded-full shadow-sm border border-gray-100 transition-all">Seni & Budaya</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1533222481259-ce20eda1e20b?auto=format&fit=crop&q=80&w=800" alt="Pramuka" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-brand-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md z-10">
                        Wajib
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-dark/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-brand-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-brand-500 transition-colors">Praja Muda Karana (Pramuka)</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Membentuk karakter siswa yang mandiri, disiplin, tangguh, dan memiliki jiwa kepemimpinan yang kuat melalui berbagai kegiatan kepramukaan tingkat Penegak.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1604017011826-d3b4c23f8914?auto=format&fit=crop&q=80&w=800" alt="Tari Bali" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-pink-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-pink-500 transition-colors">Tari Tradisional Bali</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Melestarikan nilai-nilai seni dan budaya kearifan lokal Bali. Siswa dilatih keluwesan dan wirasa dalam membawakan berbagai tarian klasik maupun kreasi baru.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&q=80&w=800" alt="Fotografi" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-purple-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-purple-500 transition-colors">Multimedia & Jurnalistik</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Wadah bagi siswa yang menyukai dunia kreatif. Mengasah kemampuan jurnalistik, fotografi, videografi, dan mengelola media informasi sekolah.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&q=80&w=800" alt="Futsal" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-blue-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-blue-500 transition-colors">Klub Futsal</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Menjaga kebugaran jasmani, melatih kerjasama tim (teamwork), dan sportivitas melalui latihan rutin serta partisipasi dalam berbagai turnamen antar sekolah.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&q=80&w=800" alt="PMR" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-red-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-red-500 transition-colors">Palang Merah Remaja</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Membangun rasa kepedulian sosial, kemanusiaan, dan keterampilan pertolongan pertama pada kecelakaan (P3K) di lingkungan sekolah dan masyarakat.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-gray-100">
                <div class="relative h-56 overflow-hidden bg-slate-200">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&q=80&w=800" alt="English Club" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 relative">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-lg absolute -top-6 right-6 text-yellow-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-dark mb-2 group-hover:text-yellow-500 transition-colors">English Club</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Meningkatkan kemampuan berbahasa Inggris aktif (speaking) melalui metode diskusi, debat, dan story telling untuk bekal berkarir di industri pariwisata.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>