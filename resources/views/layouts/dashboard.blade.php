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
        <aside class="w-64 bg-gray-900 text-white min-h-screen hidden md:block">
            <div class="p-4 font-bold text-xl border-b border-gray-700">
                🏫 Admin Sekolah
            </div>
            <nav class="mt-4 px-2 space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-blue-600' : '' }}">
                    📊 Dashboard
                </a>
                
                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Konten Website</div>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">📰 Berita & Artikel</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">🖼️ Galeri / Slider</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">📄 Halaman Profil</a>

                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Data Akademik</div>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">👨‍🏫 Data Guru</a>
                <a href="#" class="block px-4 py-2 rounded hover:bg-gray-800">🎓 PPDB Online <span class="bg-red-500 text-xs px-2 py-0.5 rounded-full ml-2">Baru</span></a>

                <div class="text-xs text-gray-500 uppercase tracking-wider mt-6 mb-2 px-4">Pengaturan</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded text-red-400 hover:bg-gray-800 hover:text-red-300">
                        🚪 Logout
                    </button>
                </form>
            </nav>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800">
                    @yield('header')
                </h2>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Halo, {{ Auth::user()->name }}</span>
                </div>
            </header>

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>