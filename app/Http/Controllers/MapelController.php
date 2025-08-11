<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::all();
        return view('mapel.index', compact('mapels'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('mapel.tambah', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'jenjang' => 'required',
            'keterangan' => 'nullable',
            'kelas_id' => 'required|array', // Validasi relasi
        ]);

        // Simpan data mapel utama
        $mapel = Mapel::create([
            'nama_mapel' => $request->nama_mapel,
            'jenjang' => $request->jenjang,
            'keterangan' => $request->keterangan,
        ]);

        // Simpan relasi kelas
        $mapel->kelas()->attach($request->kelas_id);

        return redirect()->route('mapel.index')->with('success', 'Data mapel berhasil ditambahkan.');
    }


    public function show($kode_mapel)
    {
        $mapel = Mapel::findOrFail($kode_mapel);
        return view('mapel.show', compact('mapel'));
    }

    public function edit($kode_mapel)
    {
        $mapel = Mapel::findOrFail($kode_mapel);
        $kelas = Kelas::all();
        return view('mapel.update', compact('mapel', 'kelas'));
    }


    public function update(Request $request, $kode_mapel)
{
    $request->validate([
        'nama_mapel' => 'required',
        'jenjang' => 'required',
        'keterangan' => 'nullable',
    ]);

    $mapel = Mapel::findOrFail($kode_mapel);
    $mapel->update([
        'nama_mapel' => $request->nama_mapel,
        'jenjang' => $request->jenjang,
        'keterangan' => $request->keterangan,
    ]);

    // Update relasi ke kelas
    $mapel->kelas()->sync($request->kelas_id);

    return redirect()->route('mapel.index')->with('success', 'Data mapel berhasil diperbarui.');
}

public function destroy($kode_mapel)
{
    $mapel = Mapel::findOrFail($kode_mapel);

    // Hapus relasi ke kelas terlebih dahulu
    $mapel->kelas()->detach();

    // Hapus data mapel
    $mapel->delete();

    return redirect()->route('mapel.index')->with('success', 'Data mapel berhasil dihapus.');
}


}
