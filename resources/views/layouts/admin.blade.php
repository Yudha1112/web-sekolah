<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sekolah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex">
        
        {{-- SIDEBAR --}}
        <aside class="w-64 bg-gray-900 text-white min-h-screen hidden md:block flex-shrink-0">
            <div class="p-4 font-bold text-xl border-b border-gray-700 flex items-center gap-2">
                🏫 Admin Sekolah
            </div>
            
            <nav class="mt-4 px-2 space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-blue-600' : '' }}">
                    📊 Dashboard
                </a>
                
                {{-- SECTION: KONTEN --}}
                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Konten Website</div>
                
                {{-- Berita --}}
                <a href="{{ route('posts.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('posts.*') ? 'bg-blue-600' : '' }}">
                    📰 Berita & Artikel
                </a>

                {{-- Galeri (YANG BARU KITA UPDATE) --}}
                <a href="{{ route('galleries.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('galleries.*') ? 'bg-blue-600' : '' }}">
                    🖼️ Galeri Foto
                </a>

                {{-- SECTION: AKADEMIK --}}
                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Data Akademik</div>
                
                {{-- Guru --}}
                <a href="{{ route('teachers.index') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('teachers.*') ? 'bg-blue-600' : '' }}">
                    👨‍🏫 Data Guru
                </a>

                {{-- PPDB --}}
                <a href="{{ route('admin.ppdb') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('admin.ppdb') ? 'bg-blue-600' : '' }}">
                    🎓 PPDB Online <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full ml-2">Baru</span>
                </a>

                {{-- SECTION: PENGATURAN --}}
                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Pengaturan</div>
                
                <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2 rounded hover:bg-gray-800 text-yellow-400">
                    🌐 Lihat Website
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded text-red-400 hover:bg-gray-800 hover:text-red-300 transition">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow p-4 flex justify-between items-center z-10">
                <h2 class="font-semibold text-xl text-gray-800">
                    @yield('header')
                </h2>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <main class="p-6 flex-1 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>