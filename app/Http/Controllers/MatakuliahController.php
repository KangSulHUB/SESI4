<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_mk = Matakuliah::withCount('mahasiswas')->get();
        return view('matakuliah.index', compact('data_mk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('matakuliah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|unique:matakuliahs,kode_mk',
            'nama_mk' => 'required',
            'sks' => 'required|integer'
        ]);

        Matakuliah::create($validated);
        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan!');
    }
    // Tambahkan fungsi show untuk melihat mahasiswa yang mengambil MK tersebut
    public function show(Matakuliah $matakuliah)
    {
        // Memanggil relasi hasMany untuk mendapatkan daftar mahasiswa 
        $mahasiswas = $matakuliah->mahasiswas()->orderBy('nim')->get();
        return view('matakuliah.show', compact('matakuliah', 'mahasiswas'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Matakuliah $matakuliah)
    {
        return view('matakuliah.edit', compact('matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validated = $request->validate([
            'kode_mk' => 'required|unique:matakuliahs,kode_mk,' . $matakuliah->id,
            'nama_mk' => 'required',
            'sks' => 'required|integer'
        ]);

        $matakuliah->update($validated);
        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil dihapus!');
    }
}
