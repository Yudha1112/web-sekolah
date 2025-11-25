@extends('layouts.frontend')

@section('title', 'Berita & Agenda - SMA Mansilver')

@section('content')

{{-- HEADER PAGE (Dark & Mewah) --}}
<div class="bg-slate-900 py-20 mb-16 relative overflow-hidden border-b-4 border-emerald-600">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-2">News & Updates</h1>
        <div class="h-1 w-24 bg-emerald-500 mx-auto mt-4 mb-4"></div>
        <p class="text-gray-400 text-lg">Mengabarkan prestasi dan kegiatan terbaru sekolah</p>
    </div>
</div>

<div class="container mx-auto px-4 mb-20">
    <div class="flex flex-col lg:flex-row gap-12">
        
        {{-- KOLOM KIRI: DAFTAR BERITA --}}
        <div class="lg:w-2/3">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($posts as $post)
                    <div class="bg-white shadow-lg rounded-sm overflow-hidden group border border-gray-100 hover:shadow-2xl transition duration-300">
                        {{-- Gambar --}}
                        <div class="h-56 overflow-hidden relative">
                            <a href="{{ route('berita.show', $post->slug) }}">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                @else
                                    <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">No Image</div>
                                @endif
                            </a>
                            <span class="absolute top-0 right-0 bg-emerald-600 text-white text-xs font-bold px-3 py-2 uppercase tracking-wider">
                                {{ $post->category->title }}
                            </span>
                        </div>

                        {{-- Konten --}}
                        <div class="p-6 border-b-4 border-transparent group-hover:border-emerald-600 transition">
                            <div class="text-xs text-emerald-600 font-bold mb-2 flex items-center gap-2 uppercase tracking-wide">
                                📅 {{ $post->created_at->format('d M Y') }}
                            </div>
                            <h3 class="text-xl font-serif font-bold text-slate-900 mb-3 leading-tight group-hover:text-emerald-700 transition">
                                <a href="{{ route('berita.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3 mb-4 leading-relaxed">
                                {{ Str::limit(strip_tags($post->content), 100) }}
                            </p>
                            <a href="{{ route('berita.show', $post->slug) }}" class="text-slate-900 font-bold text-xs uppercase tracking-widest hover:text-emerald-600 transition flex items-center gap-1">
                                Read More <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-16 bg-slate-50 border border-dashed border-slate-300 rounded">
                        <p class="text-gray-500 font-serif text-lg">Belum ada berita yang diterbitkan.</p>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="mt-16">
                {{ $posts->withQueryString()->links() }}
            </div>
        </div>

        {{-- KOLOM KANAN: SIDEBAR (WIDGET) --}}
        <div class="lg:w-1/3 space-y-10">
            
            {{-- Widget: Search --}}
            <div class="bg-white p-8 shadow-lg border-t-4 border-slate-900">
                <h3 class="font-serif font-bold text-xl mb-6 text-slate-900">Pencarian</h3>
                <form action="{{ route('public.news') }}" method="GET" class="flex">
                    <input type="text" name="cari" placeholder="Cari berita..." class="w-full bg-slate-50 border border-gray-300 px-4 py-3 focus:outline-none focus:border-emerald-500 transition" value="{{ request('cari') }}">
                    <button type="submit" class="bg-emerald-600 text-white px-5 py-3 hover:bg-emerald-700 transition">
                        🔍
                    </button>
                </form>
            </div>

            {{-- Widget: Kategori --}}
            <div class="bg-white p-8 shadow-lg border-t-4 border-slate-900">
                <h3 class="font-serif font-bold text-xl mb-6 text-slate-900">Kategori</h3>
                <ul class="space-y-3">
                    @foreach($categories as $cat)
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-600 hover:text-emerald-600 transition group">
                                <span class="group-hover:translate-x-2 transition duration-300">› {{ $cat->title }}</span>
                                <span class="bg-slate-100 text-xs px-2 py-1 rounded-full text-slate-500 group-hover:bg-emerald-100 group-hover:text-emerald-700">{{ $cat->posts_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Widget: Recent Posts --}}
            <div class="bg-white p-8 shadow-lg border-t-4 border-slate-900">
                <h3 class="font-serif font-bold text-xl mb-6 text-slate-900">Berita Terbaru</h3>
                <div class="space-y-6">
                    @foreach($recent_posts as $recent)
                        <div class="flex gap-4 items-start group">
                            <div class="w-20 h-20 flex-shrink-0 overflow-hidden bg-gray-200">
                                @if($recent->image)
                                    <img src="{{ asset('storage/' . $recent->image) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-500">
                                @endif
                            </div>
                            <div>
                                <span class="text-[10px] text-emerald-600 font-bold uppercase block mb-1">{{ $recent->created_at->format('d M, Y') }}</span>
                                <h4 class="font-serif font-bold text-sm leading-snug mb-1">
                                    <a href="{{ route('berita.show', $recent->slug) }}" class="text-slate-800 hover:text-emerald-600 transition">{{ $recent->title }}</a>
                                </h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection