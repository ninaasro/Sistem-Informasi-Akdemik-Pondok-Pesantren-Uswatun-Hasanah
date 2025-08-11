<?php

namespace App\Http\Controllers;

use App\Models\WaliKelas;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
    public function index()
    {
        $waliKelas = WaliKelas::with(['guru', 'kelas'])->get();
        return view('wali_kelas.index', compact('waliKelas'));
    }

    public function create()
    {
        $gurus = Guru::where('status_aktif', 'aktif')->get();
        $kelas = Kelas::all();
        return view('wali_kelas.create', compact('gurus', 'kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran' => 'required|string'
        ]);

        // Cek apakah kelas sudah memiliki wali kelas di tahun ajaran yang sama
        $existing = WaliKelas::where('kelas_id', $request->kelas_id)
                            ->where('tahun_ajaran', $request->tahun_ajaran)
                            ->exists();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kelas ini sudah memiliki wali kelas untuk tahun ajaran tersebut');
        }

        // Tambahkan wali kelas
        WaliKelas::create($request->all());

        // Ubah role user guru menjadi 'wali_kelas'
        $guru = Guru::with('user')->findOrFail($request->guru_id);
        if ($guru->user) {
            $guru->user->role = 'wali_kelas';
            $guru->user->guru_id = $guru->id;
            $guru->user->save();
        }

        return redirect()->route('admin.wali_kelas.index')
            ->with('success', 'Wali kelas berhasil ditambahkan');
    }

    public function show($id)
    {
        $waliKelas = WaliKelas::with(['guru', 'kelas'])->findOrFail($id);
        return view('wali_kelas.show', compact('waliKelas'));
    }

    public function edit($id)
    {
        $waliKelas = WaliKelas::with(['guru', 'kelas'])->findOrFail($id);
        $gurus = Guru::where('status_aktif', 'aktif')->get();
        $kelas = Kelas::all();
        return view('wali_kelas.edit', compact('waliKelas', 'gurus', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $waliKelas = WaliKelas::findOrFail($id);
        
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran' => 'required|string'
        ]);

        // Cek apakah kelas sudah memiliki wali kelas di tahun ajaran yang sama (kecuali dirinya sendiri)
        $existing = WaliKelas::where('kelas_id', $request->kelas_id)
                            ->where('tahun_ajaran', $request->tahun_ajaran)
                            ->where('id', '!=', $waliKelas->id)
                            ->exists();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kelas ini sudah memiliki wali kelas untuk tahun ajaran tersebut');
        }

        $waliKelas->update($request->all());

        return redirect()->route('admin.wali_kelas.index')
            ->with('success', 'Wali kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $waliKelas = WaliKelas::findOrFail($id);
        $waliKelas->delete();
        return redirect()->route('admin.wali_kelas.index')
            ->with('success', 'Wali kelas berhasil dihapus');
    }
}