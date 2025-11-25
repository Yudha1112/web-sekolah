@extends('layouts.admin')

@section('header', 'Data Pendaftar PPDB')

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    
    <div class="p-4 border-b flex justify-between items-center">
        <h3 class="font-bold text-lg">Calon Siswa Baru</h3>
        <button onclick="window.print()" class="bg-gray-700 text-white px-3 py-1 rounded text-sm hover:bg-gray-600">
            🖨️ Cetak Laporan
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 uppercase text-xs font-bold text-gray-600">
                <tr>
                    <th class="p-4 border-b">No. Daftar</th>
                    <th class="p-4 border-b">Nama Lengkap</th>
                    <th class="p-4 border-b">Asal Sekolah</th>
                    <th class="p-4 border-b">WhatsApp Ortu</th>
                    <th class="p-4 border-b">Status</th>
                    <th class="p-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($registrants as $siswa)
                <tr class="hover:bg-gray-50 border-b last:border-0">
                    <td class="p-4 font-mono font-bold text-blue-600">
                        {{ $siswa->no_daftar }}
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">NISN: {{ $siswa->nisn }}</div>
                    </td>
                    <td class="p-4">{{ $siswa->sekolah_asal }}</td>
                    <td class="p-4">
                        <a href="https://wa.me/62{{ substr($siswa->no_hp_ortu, 1) }}" target="_blank" class="text-green-600 hover:underline flex items-center gap-1">
                            📱 {{ $siswa->no_hp_ortu }}
                        </a>
                    </td>
                    <td class="p-4">
                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-bold">
                            {{ ucfirst($siswa->status) }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <form onsubmit="return confirm('Hapus data {{ $siswa->nama_lengkap }}?');" action="{{ route('ppdb.destroy', $siswa->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded hover:bg-red-100 transition" title="Hapus Data">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500 bg-gray-50">
                        Belum ada pendaftar masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection