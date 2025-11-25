@extends('layouts.admin')

@section('header', 'Kelola Berita & Artikel')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between mb-4">
        <h3 class="text-lg font-bold">Daftar Artikel</h3>
        <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tulis Berita Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border border-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="border p-2">Cover</th>
                <th class="border p-2">Judul</th>
                <th class="border p-2">Kategori</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td class="border p-2 text-center w-20">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" class="h-12 w-full object-cover rounded">
                    @else
                        <span class="text-xs text-gray-400">No Image</span>
                    @endif
                </td>
                <td class="border p-2 hover:text-blue-600">
                    <a href="#" target="_blank">{{ Str::limit($post->title, 40) }}</a>
                </td>
                <td class="border p-2 text-center">
                    <span class="bg-gray-200 text-xs px-2 py-1 rounded-full">{{ $post->category->title }}</span>
                </td>
                <td class="border p-2 text-center text-sm">{{ $post->created_at->format('d M Y') }}</td>
                <td class="border p-2 text-center">
                    <form onsubmit="return confirm('Hapus berita ini?')" action="{{ route('posts.destroy', $post->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700">🗑️</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center p-4">Belum ada berita.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection