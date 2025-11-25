@extends('layouts.admin')

@section('header', 'Galeri Foto Kegiatan')

@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    
    {{-- Tombol Upload --}}
    <div class="mb-6 flex justify-between items-center">
        <h3 class="font-bold text-lg">Album Sekolah</h3>
        <a href="{{ route('galleries.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Upload Foto Baru
        </a>
    </div>

    {{-- Grid Foto Admin --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($galleries as $gallery)
            <div class="relative group border rounded-lg overflow-hidden shadow-sm">
                <img src="{{ asset('storage/' . $gallery->image_path) }}" class="w-full h-40 object-cover">
                <div class="p-2 bg-gray-50">
                    <p class="text-sm font-bold truncate">{{ $gallery->title }}</p>
                    
                    {{-- Tombol Hapus --}}
                    <form onsubmit="return confirm('Hapus foto ini?')" action="{{ route('galleries.destroy', $gallery->id) }}" method="POST" class="mt-2">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 text-xs hover:underline">Hapus Foto 🗑️</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-4 text-center py-10">Belum ada foto di galeri.</p>
        @endforelse
    </div>
</div>
@endsection