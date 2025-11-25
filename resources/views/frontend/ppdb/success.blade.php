@extends('layouts.frontend')

@section('title', 'Pendaftaran Berhasil')

@section('content')
<div class="max-w-xl mx-auto bg-white p-10 rounded-xl shadow-lg text-center mt-10 border-t-4 border-green-500">
    
    {{-- Ikon Sukses --}}
    <div class="mb-6">
        <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto text-4xl">
            ✅
        </div>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-2">Pendaftaran Berhasil!</h1>
    <p class="text-gray-600 mb-8">Data Anda telah kami terima. Silakan simpan nomor registrasi di bawah ini.</p>

    <div class="bg-blue-50 p-6 rounded-xl mb-8 border border-blue-100 dashed">
        <p class="text-xs text-blue-600 uppercase tracking-widest font-bold mb-2">Nomor Registrasi Anda</p>
        <p class="text-4xl font-mono font-extrabold text-blue-900 tracking-wider">{{ $no_daftar }}</p>
    </div>

    <div class="space-y-3">
        <p class="text-sm text-gray-500">Panitia PPDB akan segera menghubungi Anda melalui WhatsApp untuk verifikasi berkas.</p>
        
        <a href="{{ route('home') }}" class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg font-bold hover:bg-gray-700 transition w-full md:w-auto">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection