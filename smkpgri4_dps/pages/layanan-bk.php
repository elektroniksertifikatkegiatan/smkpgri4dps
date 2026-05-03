<?php
/**
 * LOKASI FILE: smkpgri4_dps/pages/layanan-bk.php
 * FUNGSI: Menampilkan Informasi Program Bimbingan Konseling dan Profil Konselor.
 */
?>

<section class="bg-slate-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#10b981 1px, transparent 1px); background-size: 30px 30px;"></div>
    <div class="absolute -top-24 -left-24 w-72 h-72 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl font-bold text-white mb-4">Layanan <span class="text-emerald-400">Bimbingan Konseling</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">
            Sahabat siswa dalam meraih prestasi, merencanakan karir masa depan, dan menyelesaikan dinamika kehidupan remaja.
        </p>
    </div>
</section>

<section class="py-20 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="relative group">
                <div class="absolute inset-0 bg-emerald-500 rounded-3xl transform rotate-3 group-hover:rotate-0 transition-transform duration-500"></div>
                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&q=80&w=800" 
                     alt="Konseling Siswa" class="relative rounded-3xl shadow-xl w-full object-cover aspect-[4/3] z-10">
                <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl z-20 hidden md:block border border-gray-100">
                    <p class="text-emerald-500 font-bold text-xl flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Kerahasiaan Terjamin
                    </p>
                </div>
            </div>
            <div class="space-y-6">
                <h2 class="text-3xl md:text-4xl font-bold text-dark">BK Bukanlah Polisi Sekolah, <br><span class="text-emerald-500">BK adalah Sahabatmu.</span></h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Ruang Bimbingan Konseling (BK) SMK PGRI 4 Denpasar adalah zona aman bagi setiap siswa. Kami hadir bukan untuk menghukum, melainkan untuk mendengarkan, mendampingi, dan mengarahkan potensi terbaik yang ada di dalam dirimu.
                </p>
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg">
                    <p class="text-emerald-800 font-medium italic">"Setiap siswa memiliki potensi unik. Tugas kami adalah membantu mereka menemukan jalan terbaik menuju kesuksesan."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-dark mb-4">Empat Pilar <span class="text-emerald-500">Layanan BK</span></h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Kami memberikan layanan komprehensif untuk mendukung perkembangan siswa secara utuh, baik di dalam maupun di luar sekolah.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-14 h-14 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Bimbingan Pribadi</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Membantu siswa memahami diri sendiri, mengatasi masalah pribadi, dan membangun kepercayaan diri serta regulasi emosi yang sehat.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-14 h-14 bg-pink-50 text-pink-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-pink-500 group-hover:text-white transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Bimbingan Sosial</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Fokus pada kemampuan bersosialisasi, etika pergaulan, resolusi konflik dengan teman sebaya, dan adaptasi di lingkungan sekolah.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-14 h-14 bg-yellow-50 text-yellow-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Bimbingan Belajar</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Mendampingi siswa menemukan gaya belajar yang efektif, mengatasi kesulitan akademis, dan manajemen waktu belajar yang baik.</p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 group">
                <div class="w-14 h-14 bg-brand-50 text-brand-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand-500 group-hover:text-white transition-colors">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Bimbingan Karir</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Mengarahkan peminatan jurusan, informasi perguruan tinggi, persiapan melamar kerja (CV & Interview), dan prospek dunia industri.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-center">
            
            <div class="lg:col-span-1 space-y-6">
                <h3 class="text-3xl font-bold text-dark">Profil <span class="text-emerald-500">Konselor</span> Kami</h3>
                <p class="text-gray-500">Guru BK kami tersertifikasi dan siap membantu memberikan solusi dengan pendekatan psikologis yang hangat dan profesional.</p>
                <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-lg mt-8">
                    <h4 class="font-bold text-lg mb-4">Butuh teman cerita sekarang?</h4>
                    <p class="text-gray-400 text-sm mb-6">Kami melayani konseling secara tatap muka (di ruang BK) maupun online via WhatsApp.</p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Chat Konselor (WA)
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 shadow-sm bg-white hover:shadow-md transition-shadow">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200" alt="Guru BK" class="w-20 h-20 rounded-full object-cover border-2 border-emerald-100">
                    <div>
                        <h4 class="font-bold text-dark text-lg">Dra. Ni Luh Contoh</h4>
                        <p class="text-emerald-500 text-sm font-medium mb-1">Koordinator BK</p>
                        <p class="text-gray-400 text-xs">Konseling Kelas XII</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 shadow-sm bg-white hover:shadow-md transition-shadow">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200" alt="Guru BK" class="w-20 h-20 rounded-full object-cover border-2 border-emerald-100">
                    <div>
                        <h4 class="font-bold text-dark text-lg">I Made Contoh, S.Psi</h4>
                        <p class="text-emerald-500 text-sm font-medium mb-1">Guru BK</p>
                        <p class="text-gray-400 text-xs">Konseling Kelas XI</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 p-4 rounded-2xl border border-gray-100 shadow-sm bg-white hover:shadow-md transition-shadow">
                    <img src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&q=80&w=200" alt="Guru BK" class="w-20 h-20 rounded-full object-cover border-2 border-emerald-100">
                    <div>
                        <h4 class="font-bold text-dark text-lg">Ni Putu Contoh, S.Pd</h4>
                        <p class="text-emerald-500 text-sm font-medium mb-1">Guru BK</p>
                        <p class="text-gray-400 text-xs">Konseling Kelas X</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>