@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between w-full">
        <div>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">
                Dashboard Overview
            </h2>
            <p class="text-sm text-gray-500">Selamat datang kembali, {{ Auth::user()->name }} 👋</p>
        </div>
        <div class="hidden md:block text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
            📅 {{ now()->isoFormat('dddd, D MMMM Y') }}
        </div>
    </div>
@endsection

@section('content')
    {{-- 1. STATISTIK CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        {{-- Card 1: PPDB --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Pendaftar PPDB</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['ppdb'] }}</h3>
                    @if($stats['ppdb_pending'] > 0)
                        <p class="text-xs text-orange-500 mt-1 font-medium">⚠️ {{ $stats['ppdb_pending'] }} Menunggu Verifikasi</p>
                    @else
                        <p class="text-xs text-green-500 mt-1 font-medium">Semua Terverifikasi</p>
                    @endif
                </div>
                <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <a href="{{ route('admin.ppdb') }}" class="mt-4 text-blue-600 text-xs font-bold hover:underline flex items-center gap-1">
                Lihat Detail <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        {{-- Card 2: Guru --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-emerald-500 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Guru</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['teachers'] }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Tenaga Pendidik Aktif</p>
                </div>
                <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <a href="{{ route('teachers.index') }}" class="mt-4 text-emerald-600 text-xs font-bold hover:underline flex items-center gap-1">
                Kelola Guru <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        {{-- Card 3: Berita --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Artikel & Berita</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['posts'] }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Konten Terpublikasi</p>
                </div>
                <div class="p-3 bg-purple-50 rounded-lg text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
            </div>
            <a href="{{ route('posts.index') }}" class="mt-4 text-purple-600 text-xs font-bold hover:underline flex items-center gap-1">
                Tulis Berita <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

        {{-- Card 4: Galeri --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Galeri Foto</p>
                    <h3 class="text-3xl font-extrabold text-gray-800 mt-1">{{ $stats['gallery'] }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Foto Dokumentasi</p>
                </div>
                <div class="p-3 bg-orange-50 rounded-lg text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <a href="{{ route('galleries.index') }}" class="mt-4 text-orange-600 text-xs font-bold hover:underline flex items-center gap-1">
                Upload Foto <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- 2. WIDGET: PPDB TERBARU --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-800 text-lg">Pendaftar PPDB Terbaru</h3>
                <a href="{{ route('admin.ppdb') }}" class="text-sm text-blue-600 hover:text-blue-800">Lihat Semua</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3">Asal Sekolah</th>
                            <th class="px-4 py-3">Tanggal Daftar</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_ppdb as $siswa)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-4 py-3">{{ $siswa->sekolah_asal }}</td>
                                <td class="px-4 py-3">{{ $siswa->created_at->diffForHumans() }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                        {{ ucfirst($siswa->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada pendaftar baru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- 3. WIDGET: QUICK ACTIONS --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 h-fit">
            <h3 class="font-bold text-gray-800 text-lg mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('posts.create') }}" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-blue-50 rounded-lg border border-gray-200 hover:border-blue-200 transition group">
                    <span class="font-bold text-gray-700 group-hover:text-blue-700">✍️ Tulis Berita Baru</span>
                    <p class="text-xs text-gray-500 mt-1">Publikasikan kegiatan sekolah terbaru</p>
                </a>
                <a href="{{ route('teachers.create') }}" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-emerald-50 rounded-lg border border-gray-200 hover:border-emerald-200 transition group">
                    <span class="font-bold text-gray-700 group-hover:text-emerald-700">👨‍🏫 Tambah Data Guru</span>
                    <p class="text-xs text-gray-500 mt-1">Input data pengajar baru</p>
                </a>
                <a href="{{ route('galleries.create') }}" class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-orange-50 rounded-lg border border-gray-200 hover:border-orange-200 transition group">
                    <span class="font-bold text-gray-700 group-hover:text-orange-700">📸 Upload Foto</span>
                    <p class="text-xs text-gray-500 mt-1">Tambahkan dokumentasi ke galeri</p>
                </a>
            </div>
        </div>

    </div>
@endsection