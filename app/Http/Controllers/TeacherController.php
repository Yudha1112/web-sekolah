<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    // 1. Tampilkan Daftar Guru
    public function index()
    {
        $teachers = Teacher::all();
        return view('admin.teachers.index', compact('teachers'));
    }

    // 2. Tampilkan Form Tambah
    public function create()
    {
        return view('admin.teachers.create');
    }

    // 3. Simpan Data Guru (Termasuk Foto)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:100',
            
            // Validasi kolom baru
            'university' => 'nullable|string|max:100',
            'graduation_year' => 'nullable|digits:4|integer', // Harus 4 angka
            'birth_date' => 'nullable|date',

            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bio' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        Teacher::create($validated);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', compact('teacher'));
    }

    // 5. Form Edit Guru (EDIT)
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    // 6. Update Data Guru (UPDATE)
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:100',
            'university' => 'nullable|string|max:100',
            'graduation_year' => 'nullable|digits:4|integer',
            'birth_date' => 'nullable|date',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bio' => 'nullable|string',
        ]);

        // Cek jika ada foto baru diupload
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }
            // Simpan foto baru
            $validated['photo'] = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update($validated);

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil diperbarui!');
    }

    // 4. Hapus Guru
    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo) {
            Storage::disk('public')->delete($teacher->photo);
        }
        $teacher->delete();
        return redirect()->back()->with('success', 'Data guru dihapus.');
    }
}