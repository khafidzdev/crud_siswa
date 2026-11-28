<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::all();
        return view('dashboard.siswa.Siswa', compact('siswas'));
    }

    public function tambah()
    {
        return view('dashboard.siswa.TambahSiswa');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|unique:siswas,nisn',
            'kelas' => 'required',
            'jurusan' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah terdaftar, silakan gunakan NISN lain.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        $siswa = new Siswa();
        $siswa->nama = $request->nama;
        $siswa->nisn = $request->nisn;
        $siswa->kelas = $request->kelas;
        $siswa->jurusan = $request->jurusan;
        $siswa->save();

        return redirect()->route('siswa')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function edit(Request $request, $id = null)
    {
        $id = $id ?? $request->id;
        $siswa = Siswa::findOrFail($id);
        return view('dashboard.siswa.EditSiswa', compact('siswa'));
    }

    public function update(Request $request, $id = null)
    {
        $id = $id ?? $request->id;
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|unique:siswas,nisn,' . $siswa->id,
            'kelas' => 'required',
            'jurusan' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.unique' => 'NISN sudah digunakan siswa lain.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib diisi.',
        ]);

        $siswa->nama = $request->nama;
        $siswa->nisn = $request->nisn;
        $siswa->kelas = $request->kelas;
        $siswa->jurusan = $request->jurusan;
        $siswa->save();

        return redirect()->route('siswa')->with('success', 'Data siswa berhasil diperbarui');
    }

    //fungsi delete
    public function hapus(Request $request, $id = null)
    {
        $id = $id ?? $request->id;
        $siswa = Siswa::find($id);
        if ($siswa) {
            $siswa->delete();
            return redirect()->route('siswa')->with('success', 'Data siswa berhasil dihapus');
        }
        return redirect()->route('siswa')->with('error', 'Data siswa tidak ditemukan');
    }
}