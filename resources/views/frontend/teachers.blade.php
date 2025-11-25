@extends('layouts.frontend')

@section('title', 'Direktori Guru - SMA Mansilver')

@section('content')

{{-- HEADER PAGE (Teal Gradient) --}}
<div class="bg-[#1eb2a6] py-20 mb-16 relative overflow-hidden">
    {{-- Pattern Background --}}
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    
    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="text-teal-100 font-bold tracking-widest uppercase text-sm mb-2 block">Our Team</span>
        <h1 class="text-4xl md:text-5xl font-serif font-bold text-white mb-4">Dewan Guru & Staf</h1>
        <div class="h-1 w-24 bg-white/30 mx-auto rounded-full mb-6"></div>
        <p class="text-teal-50 text-lg max-w-2xl mx-auto font-light">
            Mengenal lebih dekat tenaga pendidik profesional yang berdedikasi membimbing siswa menuju masa depan gemilang.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 lg:px-12 mb-24">
    
    {{-- Grid Guru --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($teachers as $teacher)
            <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-slate-100 hover:border-[#1eb2a6]/30 hover:-translate-y-2 flex flex-col h-full">
                
                {{-- Foto Guru --}}
                <div class="relative h-80 bg-slate-100 overflow-hidden flex-shrink-0">
                    @if($teacher->photo)
                        <img src="{{ asset('storage/' . $teacher->photo) }}" 
                             alt="{{ $teacher->name }}" 
                             class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700 ease-out">
                    @else
                        {{-- Placeholder jika tidak ada foto --}}
                        <div class="w-full h-full flex items-center justify-center text-slate-300 bg-slate-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    @endif

                    {{-- Overlay Gradient --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1eb2a6]/90 via-[#1eb2a6]/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                
                {{-- Info Guru --}}
                <div class="p-6 relative bg-white flex-grow flex flex-col justify-center text-center">
                    
                    {{-- PERBAIKAN BADGE JABATAN (Agar tidak berantakan) --}}
                    <div class="absolute -top-5 left-0 right-0 flex justify-center px-4">
                        <span class="bg-[#1eb2a6] text-white text-[10px] font-bold px-3 py-1.5 rounded-full shadow-md uppercase tracking-wider border-2 border-white whitespace-nowrap max-w-full truncate">
                            {{ $teacher->position ?? 'Guru' }}
                        </span>
                    </div>

                    <div class="mt-4">
                        {{-- Nama Guru --}}
                        <h3 class="text-xl font-serif font-bold text-slate-900 mb-3 group-hover:text-[#1eb2a6] transition-colors">
                            {{ $teacher->name }}
                        </h3>
                        
                        {{-- Deskripsi / Bio Singkat --}}
                        @if($teacher->bio)
                            <p class="text-slate-500 text-sm italic leading-relaxed line-clamp-3 px-2">
                                "{{ $teacher->bio }}"
                            </p>
                        @else
                            <p class="text-slate-400 text-sm italic">Guru SMAN Contoh</p>
                        @endif
                    </div>
                </div>

            </div>
        @endforeach
    </div>

    {{-- Tampilan Jika Data Kosong --}}
    @if($teachers->isEmpty())
        <div class="text-center py-20 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
            <div class="text-6xl mb-4 opacity-50">👨‍🏫</div>
            <h3 class="text-xl font-bold text-slate-600 mb-2">Belum ada data guru.</h3>
            <p class="text-slate-400">Silakan hubungi admin sekolah untuk informasi lebih lanjut.</p>
        </div>
    @endif

</div>
@endsection