<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
        'position',
        'university',      // <--- Baru
        'graduation_year', // <--- Baru
        'birth_date',      // <--- Baru
        'bio',
        'photo',
        'instagram_link',
    ];

    // Agar tanggal lahir otomatis jadi objek tanggal (bisa diformat)
    protected $casts = [
        'birth_date' => 'date',
    ];
}