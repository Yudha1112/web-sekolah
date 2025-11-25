<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Sekolah')</title>
    
    {{-- Font Google: Playfair Display (Klasik) & Inter (Modern) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-serif { font-family: 'Playfair Display', serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
        
        /* Warna Utama Custom (Teal Academia) */
        :root {
            --color-primary: #1eb2a6;
            --color-primary-dark: #179c91;
        }
        
        /* Glassmorphism Navbar yang Lebih Transparan */
        .glass-nav {
            background-color: rgba(255, 255, 255, 0.7); /* Transparansi 70% */
            backdrop-filter: blur(20px) saturate(180%); /* Blur kuat & warna lebih hidup */
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        /* Efek transparan saat dropdown */
        .glass-dropdown {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-slate-800 font-sans flex flex-col min-h-screen antialiased selection:bg-[#1eb2a6] selection:text-white">

    {{-- 1. TOP BAR (Informasi Kontak) --}}
    <div class="bg-slate-900 text-slate-400 py-2.5 text-xs md:text-sm border-b border-slate-800 relative z-50 hidden md:block">
        <div class="container mx-auto px-4 lg:px-16 flex justify-between items-center">
            {{-- Kontak Kiri --}}
            <div class="flex gap-8">
                <div class="flex items-center gap-2 hover:text-white transition cursor-default">
                    <svg class="h-4 w-4 text-[#1eb2a6]" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                    <span>info@sekolah.sch.id</span>
                </div>
                <div class="flex items-center gap-2 hover:text-white transition cursor-default">
                    <svg class="h-4 w-4 text-[#1eb2a6]" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" /></svg>
                    <span>+62 21 1234-5678</span>
                </div>
            </div>

            {{-- Menu Kanan --}}
            <div class="flex gap-6 font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-[#1eb2a6] hover:text-white transition font-bold">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#1eb2a6] transition flex items-center gap-1">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        Login Staff
                    </a>
                @endauth
            </div>
        </div>
    </div>

    {{-- 2. MAIN NAVBAR (Sticky & Glass Effect Enhanced) --}}
    <nav class="glass-nav sticky top-0 z-40 transition-all duration-300">
        <div class="container mx-auto px-4 lg:px-16">
            <div class="flex justify-between items-center h-20">
                
                {{-- Logo Sekolah --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-[#1eb2a6] text-white flex items-center justify-center rounded font-serif text-xl font-bold group-hover:bg-[#179c91] transition-all duration-300 shadow-lg">
                        S
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-serif font-bold text-slate-800 leading-none group-hover:text-[#1eb2a6] transition-colors duration-300">SMAN CONTOH</span>
                        <span class="text-[10px] text-slate-500 uppercase tracking-[0.2em] font-bold">Unggulan & Berkarakter</span>
                    </div>
                </a>

                {{-- Menu Desktop --}}
                <div class="hidden lg:flex items-center gap-8">
                    <ul class="flex items-center gap-8 font-semibold text-slate-700 text-sm uppercase tracking-wider">
                        <li><a href="{{ url('/') }}" class="hover:text-[#1eb2a6] transition py-2 border-b-2 border-transparent hover:border-[#1eb2a6]">Home</a></li>
                        
                        {{-- Dropdown Profil --}}
                        <li class="relative group h-20 flex items-center">
                            <button class="hover:text-[#1eb2a6] transition flex items-center gap-1 cursor-pointer focus:outline-none">
                                Profil <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="glass-dropdown absolute top-full left-0 w-56 shadow-xl border-t-4 border-[#1eb2a6] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 rounded-b-lg overflow-hidden">
                                <a href="{{ route('profil.sejarah') }}" class="block px-6 py-4 border-b border-slate-100 hover:bg-teal-50 hover:text-[#1eb2a6] transition">Sejarah Sekolah</a>
                                <a href="{{ route('profil.visimisi') }}" class="block px-6 py-4 hover:bg-teal-50 hover:text-[#1eb2a6] transition">Visi & Misi</a>
                            </div>
                        </li>

                        <li><a href="{{ route('public.teachers') }}" class="hover:text-[#1eb2a6] transition">Guru</a></li>
                        <li><a href="{{ route('public.news') }}" class="hover:text-[#1eb2a6] transition">Berita</a></li>
                        <li><a href="{{ route('public.gallery') }}" class="hover:text-[#1eb2a6] transition">Galeri</a></li>
                    </ul>

                    {{-- Tombol CTA (Get Certificate / PPDB) --}}
                    <a href="{{ route('ppdb.index') }}" class="bg-[#1AC0C6] text-white px-6 py-3 font-bold hover:bg-[#179c91] transition-all duration-300 shadow-lg rounded-sm text-xs uppercase tracking-widest hover:-translate-y-0.5">
                        PPDB ONLINE
                    </a>
                </div>

                {{-- Mobile Menu Button (Hamburger) --}}
                <button id="mobile-menu-btn" class="lg:hidden text-slate-800 hover:text-[#1eb2a6] focus:outline-none p-2">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu Panel --}}
        <div id="mobile-menu" class="hidden lg:hidden bg-white/95 backdrop-blur-md border-t border-slate-100 shadow-lg absolute w-full left-0 top-full">
            <ul class="flex flex-col p-4 space-y-2 font-semibold text-slate-600">
                <li><a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Home</a></li>
                <li><a href="{{ route('profil.sejarah') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Sejarah</a></li>
                <li><a href="{{ route('profil.visimisi') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Visi Misi</a></li>
                <li><a href="{{ route('public.teachers') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Guru</a></li>
                <li><a href="{{ route('public.news') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Berita</a></li>
                <li><a href="{{ route('public.gallery') }}" class="block px-4 py-2 hover:bg-teal-50 hover:text-[#1eb2a6] rounded">Galeri</a></li>
                <li class="pt-2 mt-2 border-t border-slate-100">
                    <a href="{{ route('ppdb.index') }}" class="block bg-[#1eb2a6] text-white text-center px-4 py-3 rounded font-bold">DAFTAR PPDB</a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- FOOTER (Style Minimalis Dark) --}}
    <footer class="bg-slate-900 text-slate-400 pt-16 pb-8 border-t-[6px] border-[#1eb2a6]">
        <div class="container mx-auto px-4 lg:px-16">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                
                {{-- Kolom 1 --}}
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-white text-slate-900 flex items-center justify-center rounded font-serif text-xl font-bold">S</div>
                        <h3 class="text-white text-2xl font-serif font-bold">SMAN CONTOH</h3>
                    </div>
                    <p class="leading-relaxed mb-6 pr-10 text-slate-400 text-sm">
                        Bergabunglah bersama kami untuk menciptakan masa depan yang lebih cerah. Pendidikan adalah kunci kesuksesan.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded bg-slate-800 flex items-center justify-center hover:bg-[#1eb2a6] hover:text-white transition-all"><span class="font-bold text-xs">FB</span></a>
                        <a href="#" class="w-10 h-10 rounded bg-slate-800 flex items-center justify-center hover:bg-[#1eb2a6] hover:text-white transition-all"><span class="font-bold text-xs">IG</span></a>
                        <a href="#" class="w-10 h-10 rounded bg-slate-800 flex items-center justify-center hover:bg-[#1eb2a6] hover:text-white transition-all"><span class="font-bold text-xs">YT</span></a>
                    </div>
                </div>

                {{-- Kolom 2 --}}
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 uppercase tracking-wider border-b border-[#1eb2a6] inline-block pb-2">Explore</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('profil.sejarah') }}" class="hover:text-[#1eb2a6] transition">Tentang Kami</a></li>
                        <li><a href="{{ route('public.teachers') }}" class="hover:text-[#1eb2a6] transition">Tim Pengajar</a></li>
                        <li><a href="{{ route('public.gallery') }}" class="hover:text-[#1eb2a6] transition">Galeri Foto</a></li>
                        <li><a href="{{ route('ppdb.index') }}" class="hover:text-[#1eb2a6] transition">Pendaftaran</a></li>
                    </ul>
                </div>

                {{-- Kolom 3 --}}
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 uppercase tracking-wider border-b border-[#1eb2a6] inline-block pb-2">Kontak</h4>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="text-[#1eb2a6] mt-1">📍</span>
                            <span>Jl. Pendidikan No. 1,<br>Kota Jakarta Selatan</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="text-[#1eb2a6]">📞</span>
                            <span>(021) 1234-5678</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="text-[#1eb2a6]">✉️</span>
                            <span>info@sekolah.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 text-center text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} SMAN Contoh. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    {{-- SCRIPT UNTUK MOBILE MENU --}}
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>

</body>
</html>