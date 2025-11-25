<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Post;
use App\Models\PpdbRegistrant;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil Data Statistik Real-time
        $stats = [
            'teachers' => Teacher::count(),
            'posts'    => Post::count(),
            'ppdb'     => PpdbRegistrant::count(),
            'gallery'  => Gallery::count(),
            'ppdb_pending' => PpdbRegistrant::where('status', 'menunggu')->count(),
        ];

        // Mengambil 5 Pendaftar Terbaru untuk Widget
        $recent_ppdb = PpdbRegistrant::latest()->take(5)->get();

        // Mengambil 5 Berita Terbaru
        $recent_posts = Post::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_ppdb', 'recent_posts'));
    }
}