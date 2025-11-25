@extends('layouts.admin')

@section('header', 'Tambah Data Guru')

@section('content')
<div class="max-w-3xl bg-white rounded-lg shadow p-6">
    
    <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Baris 1: Nama & NIP --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" required placeholder="Contoh: Budi Santoso, S.Pd">
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">NIP (Opsional)</label>
                <input type="number" name="nip" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="1980...">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Jabatan / Mapel</label>
            <input type="text" name="position" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Contoh: Guru Matematika">
        </div>

        {{-- Baris 2: INFO PENDIDIKAN & LAHIR (BARU) --}}
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
            <h4 class="font-bold text-gray-500 text-sm uppercase mb-3 border-b pb-2">Detail Profil</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Lulusan Universitas</label>
                    <input type="text" name="university" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Contoh: UPI Bandung">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tahun Lulus</label>
                    <input type="number" name="graduation_year" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="2015">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tanggal Lahir</label>
                    <input type="date" name="birth_date" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Foto Profil</label>
            <input type="file" name="photo" class="w-full border border-gray-300 p-2 rounded bg-white">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Bio Singkat</label>
            <textarea name="bio" rows="3" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:border-blue-500" placeholder="Motto hidup atau deskripsi singkat..."></textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold shadow">
                💾 Simpan Data
            </button>
            <a href="{{ route('teachers.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 font-bold shadow">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection