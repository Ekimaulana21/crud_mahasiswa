<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    // READ: tampilkan semua data
    public function index()
    {
        $mahasiswa = Mahasiswa::latest()->get();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        return view('mahasiswa.create');
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim'     => 'required|max:20|unique:mahasiswa,nim',
            'nama'    => 'required|max:100',
            'email'   => 'required|email|max:100|unique:mahasiswa,email',
            'jurusan' => 'required|max:100',
        ]);

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nim'     => ['required', 'max:20', Rule::unique('mahasiswa')->ignore($mahasiswa)],
            'nama'    => 'required|max:100',
            'email'   => ['required', 'email', 'max:100', Rule::unique('mahasiswa')->ignore($mahasiswa)],
            'jurusan' => 'required|max:100',
        ]);

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diubah.');
    }

    // DELETE: hapus data
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus.');
    }
}