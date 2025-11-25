<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'category_id', 'user_id', 'content', 'image', 'status'
    ];

    // Relasi: Berita milik satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Berita ditulis oleh satu User (Admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}