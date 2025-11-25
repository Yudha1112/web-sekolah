@extends('layouts.frontend')

@section('title', 'Beranda - SMAN Unggulan')

@section('content')

    {{-- Custom CSS untuk Animasi Floating --}}
    <style>
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>

    {{-- 1. HERO SECTION (Warna Teal Khas Academia) --}}
    <section class="relative bg-[#1eb2a6] text-white overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-32">
        {{-- Background Pattern Halus --}}
        <div class="absolute inset-0 opacity-10 bg-[url('')]"></div>
        
        <div class="container mx-auto px-6 lg:px-16 relative z-10">
            <div class="flex flex-col lg:flex-row items-center">
                
                {{-- Kiri: Teks --}}
                <div class="w-full lg:w-1/2 mb-12 lg:mb-0 text-center lg:text-left">
                    <span class="block text-sm font-bold tracking-widest uppercase mb-4 text-teal-100">Welcome to SMAN Contoh</span>
                    <h1 class="text-5xl lg:text-6xl font-bold font-serif mb-6 leading-tight">
                        Best Education <br> Expertise
                    </h1>
                    <p class="text-lg text-teal-50 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Mewujudkan pendidikan berkualitas dengan fasilitas modern dan tenaga pengajar profesional untuk masa depan gemilang.
                    </p>
                    
                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        {{-- Tombol Hijau Terang --}}
                        <a href="{{ route('ppdb.index') }}" class="bg-[#1AC0C6] hover:bg-teal-500 text-white font-bold py-4 px-8 rounded shadow-lg transition-all transform hover:-translate-y-1 uppercase text-sm tracking-wider">
                            Get Started Now!
                        </a>
                        {{-- Tombol Putih Outline --}}
                        <a href="{{ route('profil.sejarah') }}" class="bg-white hover:bg-gray-100 text-[#1eb2a6] font-bold py-4 px-8 rounded shadow-lg transition-all transform hover:-translate-y-1 uppercase text-sm tracking-wider">
                            View Course
                        </a>
                    </div>
                </div>

                {{-- Kanan: Gambar Siswa (Cutout Style + Animasi Floating) --}}
                <div class="w-full lg:w-1/2 relative mt-8 lg:mt-0">
                    {{-- Circle Background Effect --}}
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] md:w-[500px] md:h-[500px] bg-white/10 rounded-full blur-3xl"></div>
                    
                    {{-- Gambar Siswa dengan Class animate-float --}}
                    {{-- Gunakan style mask-image untuk efek pudar di bagian bawah agar menyatu --}}
                    <img src="{{ asset('images/boang.png') }}" 
                         alt="Siswa Bahagia" 
                         class="relative z-10 w-full max-w-md mx-auto lg:max-w-lg rounded-b-full lg:rounded-none animate-float"
                         style="-webkit-mask-image: linear-gradient(to bottom, black 85%, transparent 100%); mask-image: linear-gradient(to bottom, black 85%, transparent 100%);"> 
                </div>
            </div>
        </div>
    </section>

    {{-- 2. FLOATING FEATURES BAR (Overlap) --}}
    <div class="container mx-auto px-6 lg:px-16 relative z-20 -mt-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            {{-- Card 1 --}}
            <div class="bg-white p-8 shadow-xl rounded-lg hover:-translate-y-2 transition duration-300 flex flex-col items-center text-center group">
                <div class="w-16 h-16 mb-4">
                    <svg class="w-full h-full text-[#1eb2a6] group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Akreditasi A</h3>
                <p class="text-sm text-gray-500">Kualitas pendidikan terjamin dengan standar nasional.</p>
            </div>

            {{-- Card 2 --}}
            <div class="bg-white p-8 shadow-xl rounded-lg hover:-translate-y-2 transition duration-300 flex flex-col items-center text-center group">
                <div class="w-16 h-16 mb-4">
                    <svg class="w-full h-full text-[#1eb2a6] group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Fasilitas Lab</h3>
                <p class="text-sm text-gray-500">Laboratorium lengkap untuk praktik sains dan komputer.</p>
            </div>

            {{-- Card 3 --}}
            <div class="bg-white p-8 shadow-xl rounded-lg hover:-translate-y-2 transition duration-300 flex flex-col items-center text-center group">
                <div class="w-16 h-16 mb-4">
                    <svg class="w-full h-full text-[#1eb2a6] group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Guru Terbaik</h3>
                <p class="text-sm text-gray-500">Pengajar profesional, berpengalaman dan bersertifikasi.</p>
            </div>

            {{-- Card 4 --}}
            <div class="bg-white p-8 shadow-xl rounded-lg hover:-translate-y-2 transition duration-300 flex flex-col items-center text-center group">
                <div class="w-16 h-16 mb-4">
                    <svg class="w-full h-full text-[#1eb2a6] group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="font-bold text-gray-800 text-lg mb-2">Ekstrakurikuler</h3>
                <p class="text-sm text-gray-500">Wadah pengembangan bakat seni, olahraga, dan organisasi.</p>
            </div>

        </div>
    </div>

    {{-- 3. BENEFITS / ABOUT SECTION (Split Layout) --}}
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                
                {{-- Kiri: Gambar --}}
                <div class="w-full lg:w-1/2">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-24 h-24 bg-[#1eb2a6] opacity-20 rounded-full"></div>
                        <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-yellow-400 opacity-20 rounded-full"></div>
                        <img src="https://img.freepik.com/free-photo/happy-young-female-student-holding-notebooks-from-courses-smiling-camera-standing-spring-clothes-against-blue-background_1258-70161.jpg?w=740" 
                             alt="Siswa Belajar" 
                             class="relative z-10 rounded-lg shadow-2xl w-full object-cover h-[500px]">
                    </div>
                </div>

                {{-- Kanan: Konten --}}
                <div class="w-full lg:w-1/2">
                    <span class="text-[#1eb2a6] font-bold uppercase tracking-wider text-sm mb-2 block">Learn Anything</span>
                    <h2 class="text-4xl font-serif font-bold text-gray-800 mb-6">Benefits About School Learning Expertise</h2>
                    
                    <div class="space-y-8 mt-8">
                        {{-- Item 1 --}}
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-16 h-16 bg-[#1eb2a6]/10 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-[#1eb2a6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-gray-800 mb-2">Kurikulum Merdeka</h3>
                                <p class="text-gray-500 leading-relaxed">Pembelajaran yang berpusat pada peserta didik, memberikan fleksibilitas dalam mengembangkan minat dan bakat.</p>
                            </div>
                        </div>

                        {{-- Item 2 --}}
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-16 h-16 bg-[#1eb2a6]/10 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-[#1eb2a6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-gray-800 mb-2">Sertifikasi Prestasi</h3>
                                <p class="text-gray-500 leading-relaxed">Dukungan penuh sekolah untuk siswa berprestasi baik akademik maupun non-akademik hingga tingkat nasional.</p>
                            </div>
                        </div>

                        {{-- Item 3 --}}
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-16 h-16 bg-[#1eb2a6]/10 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-[#1eb2a6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-xl text-gray-800 mb-2">Pengajar Profesional</h3>
                                <p class="text-gray-500 leading-relaxed">Guru-guru berkompeten yang siap membimbing siswa tidak hanya dalam pelajaran tapi juga karakter.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. STATISTIK (Background Teal) --}}
    <section class="bg-[#1eb2a6] py-20 text-white">
        <div class="container mx-auto px-6 lg:px-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-teal-400/30">
                <div>
                    <div class="text-5xl font-bold mb-2">{{ $totalSiswa ?? '1200' }}</div>
                    <div class="uppercase text-sm tracking-widest text-teal-100">Siswa Aktif</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">{{ $totalGuru ?? '50' }}</div>
                    <div class="uppercase text-sm tracking-widest text-teal-100">Guru & Staf</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">35</div>
                    <div class="uppercase text-sm tracking-widest text-teal-100">Ekstrakurikuler</div>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">100%</div>
                    <div class="uppercase text-sm tracking-widest text-teal-100">Kelulusan</div>
                </div>
            </div>
        </div>
    </section>

@endsection