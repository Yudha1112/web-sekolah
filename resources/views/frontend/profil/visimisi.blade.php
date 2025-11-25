@extends('layouts.frontend')

@section('title', 'Visi & Misi - SMAN Contoh')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    
    {{-- VISI --}}
    <div class="bg-blue-900 text-white rounded-2xl p-10 text-center shadow-xl mb-10 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/diagmonds-light.png')]"></div>
        <h2 class="text-2xl font-bold text-yellow-400 mb-4 uppercase tracking-widest">Visi Sekolah</h2>
        <p class="text-2xl md:text-4xl font-serif italic leading-relaxed relative z-10">
            "Terwujudnya Lulusan yang Unggul dalam Prestasi, Berkarakter, Berbudaya Lingkungan, dan Berwawasan Global Berlandaskan Iman dan Taqwa."
        </p>
    </div>

    {{-- MISI --}}
    <div class="bg-white border-t-4 border-yellow-500 rounded-xl shadow-lg p-8 md:p-12">
        <h2 class="text-3xl font-bold text-blue-900 mb-8 text-center">Misi Sekolah</h2>
        
        <ul class="space-y-4 text-lg text-gray-700">
            <li class="flex items-start gap-3">
                <span class="bg-blue-100 text-blue-800 font-bold rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">1</span>
                <span>Melaksanakan pembelajaran dan bimbingan secara efektif sehingga setiap siswa berkembang secara optimal sesuai dengan potensi yang dimiliki.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="bg-blue-100 text-blue-800 font-bold rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">2</span>
                <span>Menumbuhkan semangat keunggulan secara intensif kepada seluruh warga sekolah.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="bg-blue-100 text-blue-800 font-bold rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">3</span>
                <span>Mendorong dan membantu setiap siswa untuk mengenali potensi dirinya sehingga dapat dikembangkan secara optimal.</span>
            </li>
            <li class="flex items-start gap-3">
                <span class="bg-blue-100 text-blue-800 font-bold rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">4</span>
                <span>Menumbuhkan penghayatan terhadap ajaran agama yang dianut dan budaya bangsa sehingga terbangun siswa yang kompeten dan berakhlak mulia.</span>
            </li>
        </ul>
    </div>

</div>
@endsection