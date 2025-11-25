<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbRegistrant extends Model
{
    // Pastikan nama tabel sesuai dengan migration awal
    protected $table = 'ppdb_registrants';

    protected $fillable = [
        'no_daftar', 'nisn', 'nama_lengkap', 'jenis_kelamin',
        'sekolah_asal', 'tempat_lahir', 'tanggal_lahir',
        'alamat', 'nama_ortu', 'no_hp_ortu', 'status'
    ];
}