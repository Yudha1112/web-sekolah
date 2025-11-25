@extends('layouts.admin')

@section('header', 'Tulis Berita Baru')

@section('content')
<div class="max-w-4xl bg-white rounded-lg shadow p-8">
    
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Judul --}}
        <div class="mb-6">
            <label class="block font-bold mb-2">Judul Artikel</label>
            <input type="text" name="title" class="w-full border p-3 rounded text-lg" placeholder="Contoh: Siswa SMAN Contoh Juara Olimpiade..." required>
        </div>

        {{-- Grid Kategori & Gambar --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block font-bold mb-2">Kategori</label>
                <select name="category_id" class="w-full border p-3 rounded bg-white" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-bold mb-2">Gambar Utama (Cover)</label>
                <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
        </div>

        {{-- Konten Berita --}}
        <div class="mb-6">
            <label class="block font-bold mb-2">Isi Berita</label>
            <textarea name="content" rows="10" class="w-full border p-3 rounded font-serif text-lg leading-relaxed" placeholder="Tulis isi berita di sini..." required></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('posts.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded font-bold hover:bg-gray-300">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Terbitkan Berita 🚀</button>
        </div>

    </form>
</div>
@endsection