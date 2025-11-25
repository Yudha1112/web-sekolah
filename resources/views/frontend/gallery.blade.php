@extends('layouts.frontend')

@section('title', 'Galeri Kegiatan - SMAN Contoh')

@section('content')
<div class="text-center mb-10">
    <h1 class="text-3xl font-bold text-blue-900">Galeri Kegiatan</h1>
    <p class="text-gray-600">Dokumentasi aktivitas dan keseruan siswa.</p>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse($galleries as $gallery)
        <div class="relative group overflow-hidden rounded-xl shadow-lg cursor-pointer">
            {{-- Foto Persegi (Aspect Square) agar rapi seperti Instagram --}}
            <div class="aspect-square bg-gray-200">
                <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                     class="w-full h-full object-cover hover:scale-110 transition duration-500">
            </div>
            
            {{-- Overlay Judul (Muncul saat di-hover) --}}
            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-center p-4">
                <span class="text-white font-bold text-lg">{{ $gallery->title }}</span>
            </div>
        </div>
    @empty
        <div class="col-span-4 text-center py-20 bg-gray-50 rounded-lg">
            <p class="text-gray-400 text-xl">Belum ada foto yang diupload.</p>
        </div>
    @endforelse
</div>
@endsection