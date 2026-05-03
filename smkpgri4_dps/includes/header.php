<?php
/**
 * LOKASI FILE: smkpgri4_dps/includes/header.php
 * FUNGSI: Memuat Tag <head>, Konfigurasi Tailwind CSS, Navigasi Utama (Navbar) Publik, dan SEO Logo.
 */
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK PGRI 4 Denpasar</title>
    <meta name="description" content="Website Resmi SMK PGRI 4 Denpasar. Modern, Dinamis, dan Profesional.">
    
    <link rel="icon" href="<?= base_url('assets/img/logo.png') ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo.png') ?>">

    <meta property="og:title" content="SMK PGRI 4 Denpasar">
    <meta property="og:description" content="Website Resmi SMK PGRI 4 Denpasar. Modern, Dinamis, dan Profesional.">
    <meta property="og:image" content="<?= base_url('assets/img/logo.png') ?>">
    <meta property="og:url" content="<?= base_url() ?>">
    <meta property="og:type" content="website">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "EducationalOrganization",
      "name": "SMK PGRI 4 Denpasar",
      "url": "<?= base_url() ?>",
      "logo": "<?= base_url('assets/img/logo.png') ?>"
    }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#f97316', // Oranye Utama
                            600: '#ea580c', // Oranye Hover
                            900: '#7c2d12',
                        },
                        dark: '#1e293b', // Charcoal untuk teks
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Base Styling tambahan */
        body { font-family: 'Poppins', sans-serif; color: #1e293b; }
        
        /* Menyembunyikan scrollbar untuk elemen tertentu jika diperlukan nanti */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-slate-50 flex flex-col min-h-screen">

    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex-shrink-0 flex items-center gap-3">
                    <a href="<?= base_url('?page=home') ?>" class="flex items-center gap-3 group">
                        <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo SMK PGRI 4 Denpasar" class="w-12 h-12 object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300">
                        <div class="font-bold text-xl tracking-tight text-dark group-hover:text-brand-500 transition duration-300">
                            SMK PGRI 4 <span class="text-brand-500 block text-xs font-normal">Kota Denpasar</span>
                        </div>
                    </a>
                </div>

                <nav class="hidden md:flex space-x-8 items-center">
                    <a href="<?= base_url('?page=home') ?>" class="text-sm font-medium text-gray-700 hover:text-brand-500 transition">Beranda</a>
                    
                    <div class="relative group">
                        <button class="text-sm font-medium text-gray-700 hover:text-brand-500 transition flex items-center gap-1">
                            Profil Sekolah
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-52 bg-white border border-gray-100 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-left z-50">
                            <div class="py-2">
                                <a href="<?= base_url('?page=struktur-organisasi') ?>" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-500">Struktur Organisasi</a>
                                <a href="<?= base_url('?page=program-sekolah') ?>" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-500">Visi Misi & Program</a>
                                <a href="<?= base_url('?page=guru') ?>" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-500">Direktori Guru</a>
                                <a href="<?= base_url('?page=pegawai') ?>" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-500">Staf & Pegawai</a>
                            </div>
                        </div>
                    </div>

                    <a href="<?= base_url('?page=jurusan') ?>" class="text-sm font-medium text-gray-700 hover:text-brand-500 transition">Jurusan</a>
                    <a href="<?= base_url('?page=berita') ?>" class="text-sm font-medium text-gray-700 hover:text-brand-500 transition">Berita</a>
                    <a href="<?= base_url('?page=galeri') ?>" class="text-sm font-medium text-gray-700 hover:text-brand-500 transition">Galeri</a>
                    
                    <a href="<?= base_url('?page=spmb') ?>" class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-full text-white bg-brand-500 hover:bg-brand-600 shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        Daftar SPMB
                    </a>
                </nav>

                <div class="flex items-center md:hidden">
                    <button type="button" class="text-gray-500 hover:text-brand-500 focus:outline-none" aria-label="Toggle menu">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">