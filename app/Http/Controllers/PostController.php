<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Penting untuk bikin slug
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // 1. Tampilkan Daftar Berita
    public function index()
    {
        // Ambil berita terbaru, beserta data kategorinya
        $posts = Post::with('category')->latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    // 2. Form Tambah Berita
    public function create()
    {
        // Kita butuh data kategori untuk Dropdown pilihan
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    // 3. Simpan Berita ke Database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        
        // Buat Slug otomatis dari Judul (Contoh: "Juara 1 Lomba" -> "juara-1-lomba")
        $data['slug'] = Str::slug($request->title);
        
        // Ambil ID admin yang sedang login
        $data['user_id'] = auth()->id();

        // Upload Gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    // 4. Hapus Berita
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();
        return redirect()->back()->with('success', 'Berita dihapus.');
    }
}