@extends('layouts.admin')

@section('header', 'Edit Data Guru')

@section('content')
<div class="max-w-3xl bg-white rounded-lg shadow p-6">
    
    {{-- Form mengarah ke update dengan method PUT --}}
    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                {{-- value="{{ old('name', $teacher->name) }}" artinya: pakai inputan baru jika error, atau pakai data lama dari database --}}
                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">NIP (Opsional)</label>
                <input type="number" name="nip" value="{{ old('nip', $teacher->nip) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Jabatan / Mapel</label>
            <input type="text" name="position" value="{{ old('position', $teacher->position) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">
        </div>

        {{-- Detail Profil --}}
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
            <h4 class="font-bold text-gray-500 text-sm uppercase mb-3 border-b pb-2">Detail Profil</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Lulusan Universitas</label>
                    <input type="text" name="university" value="{{ old('university', $teacher->university) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tahun Lulus</label>
                    <input type="number" name="graduation_year" value="{{ old('graduation_year', $teacher->graduation_year) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Tanggal Lahir</label>
                    {{-- Format tanggal harus Y-m-d agar terbaca oleh input type="date" --}}
                    <input type="date" name="birth_date" value="{{ old('birth_date', optional($teacher->birth_date)->format('Y-m-d')) }}" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Foto Profil</label>
            
            @if($teacher->photo)
                <div class="flex items-center gap-4 mb-3 p-3 border border-blue-100 bg-blue-50 rounded-lg">
                    <img src="{{ asset('storage/' . $teacher->photo) }}" class="h-16 w-16 object-cover rounded-full border-2 border-white shadow">
                    <span class="text-sm text-blue-600">Foto saat ini. Upload baru untuk mengganti.</span>
                </div>
            @endif
            
            <input type="file" name="photo" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Bio Singkat</label>
            <textarea name="bio" rows="3" class="w-full border border-gray-300 p-2 rounded focus:border-blue-500 focus:outline-none">{{ old('bio', $teacher->bio) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 font-bold shadow">
                🔄 Update Perubahan
            </button>
            <a href="{{ route('teachers.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 font-bold shadow">
                Batal
            </a>
        </div>

    </form>
</div>
@endsection