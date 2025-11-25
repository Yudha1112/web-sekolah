@extends('layouts.frontend')

@section('title', $post->title . ' - SMAN Contoh')

@section('content')

{{-- HEADER JUDUL (Agar Mewah) --}}
<div class="bg-slate-900 py-20 mb-12 relative overflow-hidden">
    <div class="absolute inset-0 opacity-30 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    {{-- Background Image Blur (Opsional) --}}
    @if($post->image)
        <img src="{{ asset('storage/' . $post->image) }}" class="absolute inset-0 w-full h-full object-cover opacity-20 blur-sm">
    @endif
    
    <div class="container mx-auto px-4 relative z-10 text-center max-w-4xl">
        <span class="bg-emerald-600 text-white px-3 py-1 text-xs font-bold uppercase tracking-widest mb-4 inline-block rounded">
            {{ $post->category->title }}
        </span>
        <h1 class="text-3xl md:text-5xl font-serif font-bold text-white mb-4 leading-tight">
            {{ $post->title }}
        </h1>
        <div class="text-gray-300 text-sm flex justify-center gap-4">
            <span>👤 Admin Sekolah</span>
            <span>📅 {{ $post->created_at->isoFormat('D MMMM Y') }}</span>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 mb-20">
    <div class="flex flex-col lg:flex-row gap-12">
        
        {{-- KOLOM KIRI: KONTEN BERITA --}}
        <div class="lg:w-2/3">
            <div class="bg-white rounded-lg shadow-sm p-0 md:p-8">
                
                {{-- Gambar Utama Jelas --}}
                @if($post->image)
                    <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
                        <img src="{{ asset('storage/' . $post->image) }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                {{-- Isi Artikel --}}
                <div class="prose prose-lg max-w-none text-gray-700 font-serif leading-relaxed">
                    {!! nl2br(e($post->content)) !!}
                </div>

                {{-- Share Buttons --}}
                <div class="mt-10 pt-6 border-t border-gray-100">
                    <p class="font-bold text-slate-900 mb-4">Bagikan Artikel Ini:</p>
                    <div class="flex gap-2">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Facebook</button>
                        <button class="bg-green-500 text-white px-4 py-2 rounded text-sm hover:bg-green-600">WhatsApp</button>
                        <button class="bg-sky-500 text-white px-4 py-2 rounded text-sm hover:bg-sky-600">Twitter</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: SIDEBAR (Copy Paste yang sama dari index, atau gunakan component) --}}
        <div class="lg:w-1/3 space-y-8">
            
            {{-- Widget: Search --}}
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100">
                <h3 class="font-serif font-bold text-xl mb-4 border-l-4 border-emerald-500 pl-3">Pencarian</h3>
                <form action="{{ route('public.news') }}" method="GET" class="flex">
                    <input type="text" name="cari" placeholder="Cari berita..." class="w-full border border-gray-300 px-4 py-2 rounded-l focus:outline-none focus:border-emerald-500">
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-r hover:bg-emerald-700">🔍</button>
                </form>
            </div>

            {{-- Widget: Recent Posts --}}
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-100">
                <h3 class="font-serif font-bold text-xl mb-4 border-l-4 border-emerald-500 pl-3">Berita Lainnya</h3>
                <div class="space-y-4">
                    @foreach($recent_posts as $recent)
                        <div class="flex gap-4 items-start">
                            <div class="w-16 h-16 flex-shrink-0 overflow-hidden rounded bg-gray-200">
                                @if($recent->image)
                                    <img src="{{ asset('storage/' . $recent->image) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <h4 class="font-bold text-sm leading-snug mb-1">
                                    <a href="{{ route('berita.show', $recent->slug) }}" class="hover:text-emerald-600 transition">{{ $recent->title }}</a>
                                </h4>
                                <span class="text-xs text-gray-400">{{ $recent->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

@endsection