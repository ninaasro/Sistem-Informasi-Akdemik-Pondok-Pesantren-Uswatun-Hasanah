<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Imports\GuruImport;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gurus = Guru::with(['kelas', 'mapels'])->get();
        return view('guru.index', compact('gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        return view('guru.tambah', compact('kelas', 'mapels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:gurus,nip',
            'nama_guru' => 'required',
            'jk' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'status_aktif' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'kelas' => 'required|array|min:1',
            'kelas.*' => 'exists:kelas,id',
            'mapel' => 'required|array|min:1',
            'mapel.*' => 'exists:mapels,kode_mapel'
        ], [
            'kelas.required' => 'Pilih minimal satu kelas',
            'kelas.min' => 'Pilih minimal satu kelas',
            'mapel.required' => 'Pilih minimal satu mata pelajaran',
            'mapel.min' => 'Pilih minimal satu mata pelajaran',
        ]);

        DB::beginTransaction();
        try {
            // Buat user terlebih dahulu
            $user = User::create([
                'username' => $request->nama_guru,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'guru',
            ]);

            // Buat guru dan hubungkan dengan user
            $guru = Guru::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'nama_guru' => $request->nama_guru,
                'jk' => $request->jk,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'status_aktif' => $request->status_aktif,
            ]);

            // Hubungkan dengan kelas dan mapel
            $guru->kelas()->attach($request->kelas);
            $guru->mapels()->attach($request->mapel);

            DB::commit();

            return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data guru: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $guru = Guru::with(['kelas', 'mapels'])->findOrFail($id);
        return view('guru.detail', compact('guru'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $guru = Guru::with(['kelas', 'mapels'])->findOrFail($id);
        $kelas = Kelas::all();
        $mapels = Mapel::all();
        return view('guru.update', compact('guru', 'kelas', 'mapels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nip' => 'required',
            'nama_guru' => 'required',
            'jk' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'status_aktif' => 'required',
            'kelas' => 'array',
            'kelas.*' => 'exists:kelas,id',
            'mapel' => 'array',
            'mapel.*' => 'exists:mapels,kode_mapel'
        ]);

        $guru = Guru::findOrFail($id);

        // Update guru basic data
        $guru->update($request->only([
            'nip', 'nama_guru', 'jk', 'alamat', 'no_hp', 'status_aktif'
        ]));

        // Sync kelas (remove old relationships and add new ones)
        if ($request->has('kelas')) {
            $guru->kelas()->sync($request->kelas);
        } else {
            $guru->kelas()->detach();
        }

        // Sync mapel (remove old relationships and add new ones)
        if ($request->has('mapel')) {
            $guru->mapels()->sync($request->mapel);
        } else {
            $guru->mapels()->detach();
        }

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
 * Remove the specified resource from storage.
 */
public function destroy($id)
{
    DB::beginTransaction();
    try {
        $guru = Guru::with('user')->findOrFail($id);

        // Detach all relationships before deleting
        $guru->kelas()->detach();
        $guru->mapels()->detach();

        // Store user_id before deleting guru
        $userId = $guru->user_id;

        // Delete guru first
        $guru->delete();

        // Delete associated user if exists
        if ($userId && $guru->user) {
            $guru->user->delete();
        }

        DB::commit();

        return redirect()->route('guru.index')->with('success', 'Data guru dan user berhasil dihapus.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->route('guru.index')->with('error', 'Gagal menghapus data guru: ' . $e->getMessage());
    }
}

public function showImportForm()
{
    return view('guru.import');
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xls,xlsx'
    ]);

    try {
        Excel::import(new GuruImport, $request->file('file'));
        return redirect()->route('guru.index')->with('success', 'Impor data guru berhasil!');
    } catch (\Exception $e) {
        return back()->with('error', 'Impor gagal! Pastikan format benar. ' . $e->getMessage());
    }
}
}
