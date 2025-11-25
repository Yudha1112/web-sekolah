<?php

namespace App\Http\Controllers;

use App\Models\Teacher; 
use App\Models\Post;
use App\Models\Gallery;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Halaman Depan (Home)
    public function index()
    {
        // Ambil 3 berita terbaru dengan status 'published' (jika ada kolom status) atau langsung latest
        $posts = \App\Models\Post::with('category')->latest()->take(3)->get();
        
        // Hitung data untuk statistik (Opsional, biar keren)
        $totalGuru = \App\Models\Teacher::count();
        $totalSiswa = \App\Models\PpdbRegistrant::where('status', 'diterima')->count(); // Contoh logika
        $totalFoto = \App\Models\Gallery::count();

        return view('home', compact('posts', 'totalGuru', 'totalSiswa', 'totalFoto'));
    }

    // Halaman Daftar Guru
    public function teachers()
    {
        $teachers = Teacher::all(); // Ambil semua data guru
        return view('frontend.teachers', compact('teachers'));
    }

    public function news(Request $request)
    {
        // Logika Pencarian
        $query = Post::with('category')->latest();
        
        if ($request->has('cari')) {
            $query->where('title', 'like', '%' . $request->cari . '%');
        }

        // Ambil data dengan Pagination (6 berita per halaman)
        $posts = $query->paginate(6);
        
        // Data untuk Sidebar (Berita Terbaru & Kategori)
        $recent_posts = Post::latest()->take(5)->get();
        $categories = Category::withCount('posts')->get();

        return view('frontend.posts.index', compact('posts', 'recent_posts', 'categories'));
    }

    public function show($slug)
    {
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();
        
        // Data tambahan untuk sidebar
        $recent_posts = Post::latest()->take(5)->get();
        $categories = Category::withCount('posts')->get();

        return view('frontend.posts.show', compact('post', 'recent_posts', 'categories'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();
        return view('frontend.gallery', compact('galleries'));
    }

    public function history()
    {
        return view('frontend.profil.sejarah');
    }

    // Halaman Visi Misi
    public function visiMisi()
    {
        return view('frontend.profil.visimisi');
    }
}