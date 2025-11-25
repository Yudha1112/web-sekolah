@extends('layouts.admin')

@section('header', 'Upload Foto Baru')

@section('content')
<div class="max-w-md bg-white p-8 rounded-lg shadow">
    <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block font-bold mb-2">Judul Kegiatan</label>
            <input type="text" name="title" class="w-full border p-2 rounded" placeholder="Contoh: Upacara Bendera" required>
        </div>
        <div class="mb-6">
            <label class="block font-bold mb-2">File Foto</label>
            <input type="file" name="image" class="w-full" required>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full font-bold">Upload Sekarang</button>
    </form>
</div>
@endsection