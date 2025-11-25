<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // 1. Tampilkan Daftar Foto
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    // 2. Form Upload
    public function create()
    {
        return view('admin.galleries.create');
    }

    // 3. Simpan Foto
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|max:5000', // Max 5MB
        ]);

        // Upload Foto
        $path = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'title' => $request->title,
            'image_path' => $path
        ]);

        return redirect()->route('galleries.index')->with('success', 'Foto berhasil diupload!');
    }

    // 4. Hapus Foto
    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();
        return redirect()->back()->with('success', 'Foto dihapus.');
    }
}