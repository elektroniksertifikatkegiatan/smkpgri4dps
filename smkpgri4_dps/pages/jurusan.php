<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/jurusan.php
 * FUNGSI: Menampilkan Detail 3 Program Keahlian (Kuliner, Perhotelan, DKV).
 */
?>

<section class="bg-slate-900 py-20 relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-brand-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Program <span class="text-brand-500">Keahlian</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Temukan minat dan bakatmu. Kami menyediakan 3 program keahlian unggulan yang siap mencetak lulusan kompeten dan siap bersaing di dunia kerja profesional.
        </p>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">

        <div class="flex flex-col lg:flex-row items-center gap-12 group">
            <div class="w-full lg:w-1/2 relative">
                <div class="absolute inset-0 bg-brand-500 rounded-3xl transform -rotate-3 group-hover:rotate-0 transition-transform duration-500"></div>
                <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&q=80&w=800" 
                     alt="Jurusan Kuliner" class="relative rounded-3xl shadow-xl w-full object-cover aspect-[4/3] z-10">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow-lg z-20 flex items-center gap-2 font-bold text-dark">
                    <span>👩‍🍳</span> Kuliner
                </div>
            </div>
            <div class="w-full lg:w-1/2 space-y-6">
                <h2 class="text-3xl md:text-4xl font-bold text-dark">Seni Tata Boga & <span class="text-brand-500">Kuliner</span></h2>
                <p class="text-gray-600 leading-relaxed">
                    Program keahlian Kuliner membekali siswa dengan keterampilan pengolahan makanan nusantara maupun kontinental, manajemen dapur profesional, hingga seni penyajian makanan (plating). Siswa dilatih langsung oleh instruktur berpengalaman dengan standar industri perhotelan bintang lima.
                </p>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-dark mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Peluang Karir
                    </h4>
                    <ul class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-500 rounded-full"></span> Executive Chef</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-500 rounded-full"></span> Food & Beverage Manager</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-500 rounded-full"></span> Baker & Pastry Chef</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-brand-500 rounded-full"></span> Wirausaha Kuliner</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row-reverse items-center gap-12 group">
            <div class="w-full lg:w-1/2 relative">
                <div class="absolute inset-0 bg-blue-500 rounded-3xl transform rotate-3 group-hover:rotate-0 transition-transform duration-500"></div>
                <img src="https://images.unsplash.com/photo-1562790351-d273a961e0e9?auto=format&fit=crop&q=80&w=800" 
                     alt="Jurusan Perhotelan" class="relative rounded-3xl shadow-xl w-full object-cover aspect-[4/3] z-10">
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow-lg z-20 flex items-center gap-2 font-bold text-dark">
                    <span>🛎️</span> Perhotelan
                </div>
            </div>
            <div class="w-full lg:w-1/2 space-y-6">
                <h2 class="text-3xl md:text-4xl font-bold text-dark">Akomodasi & <span class="text-blue-500">Perhotelan</span></h2>
                <p class="text-gray-600 leading-relaxed">
                    Menyiapkan tenaga profesional di bidang hospitality. Siswa akan mempelajari operasional hotel secara menyeluruh, mulai dari Front Office (Resepsionis), Housekeeping (Tata Graha), hingga memberikan pelayanan prima (Excellent Service) berstandar internasional kepada tamu.
                </p>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-dark mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Peluang Karir
                    </h4>
                    <ul class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Front Office Manager</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Executive Housekeeper</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Public Relation</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span> Staf Kapal Pesiar (Cruise)</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row items-center gap-12 group">
            <div class="w-full lg:w-1/2 relative">
                <div class="absolute inset-0 bg-purple-500 rounded-3xl transform -rotate-3 group-hover:rotate-0 transition-transform duration-500"></div>
                <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&q=80&w=800" 
                     alt="Jurusan DKV" class="relative rounded-3xl shadow-xl w-full object-cover aspect-[4/3] z-10">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl shadow-lg z-20 flex items-center gap-2 font-bold text-dark">
                    <span>🎨</span> DKV
                </div>
            </div>
            <div class="w-full lg:w-1/2 space-y-6">
                <h2 class="text-3xl md:text-4xl font-bold text-dark">Desain Komunikasi <span class="text-purple-500">Visual</span></h2>
                <p class="text-gray-600 leading-relaxed">
                    Program keahlian yang menjawab tantangan era digital. Menggabungkan seni dan teknologi, siswa DKV diajarkan merancang karya visual yang komunikatif. Materi mencakup desain grafis, ilustrasi digital, fotografi, videografi, hingga animasi dan desain UI/UX.
                </p>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h4 class="font-bold text-dark mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Peluang Karir
                    </h4>
                    <ul class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span> Graphic Designer</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span> Video Editor & Animator</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span> Fotografer Komersial</li>
                        <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span> Content Creator / UI Designer</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h3 class="text-2xl font-bold text-dark mb-4">Sudah Menentukan Pilihanmu?</h3>
        <p class="text-gray-600 mb-8">Mari bergabung dan kembangkan potensimu bersama tenaga pendidik profesional di SMK PGRI 4 Denpasar.</p>
        <a href="<?= base_url('?page=spmb') ?>" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold rounded-full text-white bg-brand-500 hover:bg-brand-600 shadow-xl hover:shadow-brand-500/40 transition-all duration-300 transform hover:-translate-y-1">
            Daftar SPMB Sekarang &rarr;
        </a>
    </div>
</section>