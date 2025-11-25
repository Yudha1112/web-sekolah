<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistrant;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    // 1. Tampilkan Halaman Form Pendaftaran
    public function index()
    {
        return view('frontend.ppdb.register');
    }

    // 2. Proses Simpan Data
    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'nisn' => 'required|numeric|unique:ppdb_registrants,nisn', // NISN gak boleh kembar
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'sekolah_asal' => 'required',
            'no_hp_ortu' => 'required|numeric',
        ]);

        // Buat Nomor Pendaftaran Otomatis (Contoh: REG-001)
        $latest = PpdbRegistrant::latest()->first();
        $urutan = $latest ? $latest->id + 1 : 1;
        $no_daftar = 'REG-' . sprintf("%03d", $urutan);

        // Simpan ke Database
        PpdbRegistrant::create([
            'no_daftar' => $no_daftar,
            'nisn' => $request->nisn,
            'nama_lengkap' => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'sekolah_asal' => $request->sekolah_asal,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
            'nama_ortu' => $request->nama_ortu,
            'no_hp_ortu' => $request->no_hp_ortu,
            'status' => 'menunggu', // Status awal
        ]);

        return redirect()->route('ppdb.success', ['no_daftar' => $no_daftar]);
    }

    // 3. Tampilkan Halaman Sukses
    public function success($no_daftar)
    {
        return view('frontend.ppdb.success', compact('no_daftar'));
    }

    public function data()
    {
        $registrants = PpdbRegistrant::latest()->get();
        return view('admin.ppdb.index', compact('registrants'));
    }

    // 5. (Admin) Hapus Data Pendaftar
    public function destroy($id)
    {
        PpdbRegistrant::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data pendaftar dihapus.');
    }
}