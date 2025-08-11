<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use App\Models\WaliSantri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SantriImport;

class SantriController extends Controller
{
    public function index()
    {
        $santris = Santri::with(['kelas', 'wali'])->get();

        $genderCounts = $santris->groupBy(function($item) {
            $val = strtolower($item->jk);
            if (in_array($val, ['l', 'laki', 'laki-laki', 'lk'])) return 'Laki-laki';
            if (in_array($val, ['p', 'perempuan', 'pr'])) return 'Perempuan';
            return ucfirst($item->jk);
        })->map->count();

        $genderLabels = $genderCounts->keys()->toArray();
        $genderData = $genderCounts->values()->toArray();
        $totalSantri = $santris->count();

        return view('santri.index', compact('santris', 'genderLabels', 'genderData', 'totalSantri'));
    }
    public function create()
    {
        $kelas = Kelas::all();
        $walis = WaliSantri::all(); // Tambahkan ini untuk memilih wali
        return view('santri.tambah', compact('kelas','walis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:santris',
            'nama_santri' => 'required',
            'jk' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'no_hp' => 'required',
            'jenjang' => 'required|in:MI,MTs,MA',
            'status_aktif' => 'required|in:Aktif,Tidak Aktif',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        try {
            $namaFoto = null;
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto');
                $namaFoto = time() . '_' . $foto->getClientOriginalName();
                $foto->storeAs('public/santri', $namaFoto);
            }

            $data = $request->except('foto');
            $data['foto'] = $namaFoto;

            Santri::create($data);

            return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('Error creating santri: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Data gagal disimpan! Error: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $santri = Santri::with(['kelas', 'wali'])->findOrFail($id);
        return view('santri.detail', compact('santri'));
    }

    public function edit($id)
{
    $santri = Santri::findOrFail($id);
    if ($santri->status_aktif !== 'Aktif') {
        return redirect()->route('admin.santri.index')->with('error', 'Santri tidak bisa diedit karena statusnya bukan Aktif.');
    }
    $kelas = Kelas::all();
    $walis = WaliSantri::all();
    return view('santri.update', compact('santri', 'kelas', 'walis'));
}

public function update(Request $request, $id)
{
    $santri = Santri::findOrFail($id);
    if ($santri->status_aktif !== 'Aktif') {
        return redirect()->route('admin.santri.index')->with('error', 'Santri tidak bisa diupdate karena statusnya bukan Aktif.');
    }

    $request->validate([
        'nis' => 'required|unique:santris,nis,' . $id,
        'nama_santri' => 'required',
        'jk' => 'required',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required',
        'kelas_id' => 'required|exists:kelas,id',
        'no_hp' => 'required',
        'jenjang' => 'required|in:MI,MTs,MA',
        'status_aktif' => 'required|in:Aktif,Tidak Aktif,Pindah,Lulus,Tidak Lulus',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->except('foto');
    if ($request->hasFile('foto')) {
        if ($santri->foto && Storage::exists('public/santri/' . $santri->foto)) {
            Storage::delete('public/santri/' . $santri->foto);
        }
        $foto = $request->file('foto');
        $namaFoto = time() . '_' . $foto->getClientOriginalName();
        $foto->storeAs('public/santri', $namaFoto);
        $data['foto'] = $namaFoto;
    }
    $santri->update($data);

    return redirect()->route('admin.santri.index')->with('success', 'Data berhasil diubah!');
}

public function destroy($id)
{
    $santri = Santri::findOrFail($id);

    if ($santri->status_aktif !== 'Aktif') {
        return redirect()->route('admin.santri.index')->with('error', 'Santri tidak bisa dihapus karena statusnya bukan Aktif.');
    }

    if ($santri->foto && Storage::exists('public/santri/' . $santri->foto)) {
        Storage::delete('public/santri/' . $santri->foto);
    }

    $santri->delete();

    return redirect()->route('admin.santri.index')->with('success', 'Data berhasil dihapus!');
}

public function showImportForm()
{
    return view('santri.import');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xls,xlsx'
    ]);
    try {
        $importer = new \App\Imports\SantriImport;
        \Maatwebsite\Excel\Facades\Excel::import($importer, $request->file('file'));

        // Cek jumlah baris yang berhasil diimport
        if ($importer->insertedRows == 0) {
            return back()->with('error', 'Tidak ada data yang berhasil diimport. Pastikan format Excel sudah benar dan semua kolom terisi.')->withInput();
        }

        return redirect()->route('admin.santri.index')->with('success', "Impor data santri berhasil! Total: {$importer->insertedRows} data.");
    } catch (\Exception $e) {
        Log::error('Import Santri Error: '.$e->getMessage());
        return back()->with('error', 'Impor gagal! ' . $e->getMessage())->withInput();
    }
}

}
