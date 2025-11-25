@extends('layouts.admin')

@section('header', 'Data Guru & Staf')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between mb-4">
        <h3 class="text-lg font-bold">Daftar Guru</h3>
        <a href="{{ route('teachers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-bold shadow">
            + Tambah Guru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-3 text-left">Foto</th>
                    <th class="border p-3 text-left">Nama & Jabatan</th>
                    <th class="border p-3 text-left">Pendidikan</th>
                    <th class="border p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teachers as $teacher)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="p-3 w-20 text-center">
                        @if($teacher->photo)
                            <img src="{{ asset('storage/' . $teacher->photo) }}" class="w-12 h-12 object-cover rounded-full mx-auto border border-gray-300">
                        @else
                            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xs mx-auto text-gray-500">No Pic</div>
                        @endif
                    </td>
                    <td class="p-3">
                        <div class="font-bold text-gray-800">{{ $teacher->name }}</div>
                        <div class="text-xs text-gray-500">NIP: {{ $teacher->nip ?? '-' }}</div>
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full mt-1 inline-block">{{ $teacher->position }}</span>
                    </td>
                    <td class="p-3 text-sm">
                        @if($teacher->university)
                            <div>{{ $teacher->university }}</div>
                            <div class="text-xs text-gray-500">Lulus: {{ $teacher->graduation_year }}</div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="p-3 text-center w-40">
                        <div class="flex justify-center gap-2">
                            {{-- Tombol Show --}}
                            <a href="{{ route('teachers.show', $teacher->id) }}" class="bg-blue-100 text-blue-600 p-2 rounded hover:bg-blue-200 transition" title="Lihat Detail">
                                👁️
                            </a>
                            {{-- Tombol Edit --}}
                            <a href="{{ route('teachers.edit', $teacher->id) }}" class="bg-yellow-100 text-yellow-600 p-2 rounded hover:bg-yellow-200 transition" title="Edit Data">
                                ✏️
                            </a>
                            {{-- Tombol Hapus --}}
                            <form onsubmit="return confirm('Yakin hapus data {{ $teacher->name }}?');" action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 text-red-600 p-2 rounded hover:bg-red-200 transition" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center p-8 text-gray-500">
                        Belum ada data guru. Silakan tambah data baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection