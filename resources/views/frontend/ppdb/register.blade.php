@extends('layouts.frontend')

@section('title', 'Pendaftaran Siswa Baru')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg border-t-4 border-yellow-500">
    <h1 class="text-2xl font-bold text-center mb-6 text-blue-900">Formulir Pendaftaran Siswa Baru</h1>
    
    {{-- Tampilkan Error Validasi --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ppdb.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-bold mb-1">NISN</label>
                <input type="number" name="nisn" class="w-full border p-2 rounded bg-gray-50" required>
            </div>
            <div>
                <label class="block font-bold mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full border p-2 rounded bg-gray-50" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-bold mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border p-2 rounded bg-gray-50">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block font-bold mb-1">Asal Sekolah</label>
                <input type="text" name="sekolah_asal" class="w-full border p-2 rounded bg-gray-50" placeholder="SMP..." required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-bold mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="w-full border p-2 rounded bg-gray-50" required>
            </div>
            <div>
                <label class="block font-bold mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="w-full border p-2 rounded bg-gray-50" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-1">Nama Orang Tua / Wali</label>
            <input type="text" name="nama_ortu" class="w-full border p-2 rounded bg-gray-50" required>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-1">Nomor HP (WhatsApp)</label>
            <input type="number" name="no_hp_ortu" class="w-full border p-2 rounded bg-gray-50" placeholder="08..." required>
        </div>

        <div class="mb-6">
            <label class="block font-bold mb-1">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" class="w-full border p-2 rounded bg-gray-50" required></textarea>
        </div>

        <button type="submit" class="w-full bg-blue-900 text-white py-3 rounded font-bold hover:bg-blue-800 transition">
            Kirim Pendaftaran 🚀
        </button>
    </form>
</div>
@endsection