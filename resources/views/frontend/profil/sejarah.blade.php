@extends('layouts.frontend')

@section('title', 'Sejarah Sekolah - SMAN Contoh')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-blue-900">Sejarah Sekolah</h1>
        <div class="w-20 h-1 bg-yellow-500 mx-auto mt-2 rounded"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        {{-- Foto Gedung Lama / Sejarah --}}
        <div>
            <img src="{{ asset('images/gedung1.jpg') }}" 
                 alt="Gedung Sekolah Lama" 
                 class="rounded-lg shadow-xl w-full h-auto object-cover transform -rotate-2 border-4 border-white">
            <p class="text-center text-sm text-gray-500 mt-2 italic">Gedung sekolah pada tahun 1990</p>
        </div>

        {{-- Teks Sejarah --}}
        <div class="prose text-gray-700 text-lg leading-relaxed text-justify">
            <p class="mb-4">
                <strong class="text-blue-900">SMAN Contoh</strong> didirikan pada tahun 1985 atas prakarsa tokoh masyarakat dan pemerintah daerah setempat. Awalnya, sekolah ini hanya memiliki 3 ruang kelas dan meminjam gedung SD setempat.
            </p>
            <p class="mb-4">
                Seiring berjalannya waktu, pada tahun 1990, sekolah ini resmi menempati gedung baru di Jalan Pendidikan No. 1 yang kita gunakan hingga saat ini. Berbagai prestasi telah diukir oleh para siswa maupun guru, menjadikan sekolah ini sebagai salah satu sekolah rujukan di kota ini.
            </p>
            <p>
                Kini, dengan fasilitas yang semakin lengkap dan tenaga pengajar yang profesional, kami terus berkomitmen mencetak generasi emas yang tidak hanya cerdas secara intelektual, tetapi juga memiliki karakter yang kuat.
            </p>
        </div>
    </div>
</div>
@endsection