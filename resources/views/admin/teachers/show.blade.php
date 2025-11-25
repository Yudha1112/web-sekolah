@extends('layouts.admin')

@section('header', 'Detail Profil Guru')

@section('content')
<div class="max-w-4xl bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
    <div class="md:flex">
        
        {{-- Kolom Foto --}}
        <div class="md:flex-shrink-0 bg-gray-50 md:w-72 flex items-center justify-center border-r border-gray-100">
            @if($teacher->photo)
                <img class="h-72 w-full object-cover md:h-full" src="{{ asset('storage/' . $teacher->photo) }}" alt="{{ $teacher->name }}">
            @else
                <div class="h-48 w-48 flex items-center justify-center bg-gray-200 rounded-full text-gray-400 text-6xl">
                    👤
                </div>
            @endif
        </div>

        {{-- Kolom Info --}}
        <div class="p-8 w-full">
            <div class="flex justify-between items-start">
                <div>
                    <div class="uppercase tracking-wide text-sm text-indigo-500 font-bold mb-1">{{ $teacher->position ?? 'Tenaga Pengajar' }}</div>
                    <h1 class="text-3xl font-bold text-gray-900 leading-tight">{{ $teacher->name }}</h1>
                    <p class="mt-2 text-gray-500 font-mono bg-gray-100 inline-block px-2 py-1 rounded text-sm">NIP: {{ $teacher->nip ?? '-' }}</p>
                </div>
                <a href="{{ route('teachers.index') }}" class="text-gray-400 hover:text-gray-600">✕ Tutup</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 border-t border-gray-100 pt-6">
                <div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Pendidikan Terakhir</h3>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-50 rounded text-blue-600">🎓</div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $teacher->university ?? '-' }}</p>
                            <p class="text-sm text-gray-500">Lulus Tahun: {{ $teacher->graduation_year ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Informasi Pribadi</h3>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-green-50 rounded text-green-600">🎂</div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $teacher->birth_date ? $teacher->birth_date->isoFormat('D MMMM Y') : '-' }}</p>
                            <p class="text-sm text-gray-500">Tanggal Lahir</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-2">Bio / Deskripsi</h3>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-600 text-sm leading-relaxed italic">
                    "{{ $teacher->bio ?? 'Tidak ada deskripsi.' }}"
                </div>
            </div>

            <div class="mt-8 flex gap-3">
                <a href="{{ route('teachers.edit', $teacher->id) }}" class="flex-1 bg-yellow-500 text-white text-center px-4 py-3 rounded-lg hover:bg-yellow-600 font-bold transition shadow-md">
                    ✏️ Edit Data
                </a>
                <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus data ini selamanya?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-100 text-red-600 px-4 py-3 rounded-lg hover:bg-red-200 font-bold transition">
                        🗑️ Hapus Guru
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection