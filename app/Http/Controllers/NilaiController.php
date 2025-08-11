<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\WaliKelas;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $mapel = $request->get('kode_mapel');
        $kelasId = $request->get('kelas_id');
        $activeTab = $request->get('active_tab', 'semester-1'); // Sesuai dengan view

        if ($user->role === 'guru' || $user->role === 'wali_kelas') {
            $guru = $user->guru;
            $mapels = $guru->mapels;
            $kelas = $guru->kelas;

            $waliKelas = WaliKelas::where('guru_id', $guru->id)
                ->with('kelas')
                ->first();

            if ($waliKelas && $waliKelas->kelas) {
                $kelas->push($waliKelas->kelas);
                $kelas = $kelas->unique('id');
                $siswa = Santri::where('kelas_id', $waliKelas->kelas->id)
                    ->with('kelas')
                    ->get();
            } else {
                $siswa = collect();
            }

            $kelasIds = $kelas->pluck('id');
            $mapelCodes = $mapels->pluck('kode_mapel');

            // Query untuk Semester 1
            $querySemester1 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->whereIn('kode_kelas', $kelasIds)
                ->whereIn('kode_mapel', $mapelCodes)
                ->where('semester', 'smt1');

            // Query untuk Semester 2
            $querySemester2 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->whereIn('kode_kelas', $kelasIds)
                ->whereIn('kode_mapel', $mapelCodes)
                ->where('semester', 'smt2');

            // Apply filters
            if ($mapel) {
                $querySemester1->where('kode_mapel', $mapel);
                $querySemester2->where('kode_mapel', $mapel);
            }

            if ($kelasId) {
                $querySemester1->where('kode_kelas', $kelasId);
                $querySemester2->where('kode_kelas', $kelasId);
            }

            $nilaisSemester1 = $querySemester1->get();
            $nilaisSemester2 = $querySemester2->get();
        } elseif ($user->role === 'wali_santri') {
            $wali = $user->waliSantri;
            $santriAnak = $wali ? $wali->santris : collect();
            $santriIds = $santriAnak->pluck('id');

            // Ambil request filter anak
            $santriIdFilter = $request->get('santri_id');

            // Ambil semua kelas dari tabel nilai berdasarkan santri
            $kelasIds = Nilai::whereIn('id_santri', $santriIds)
                ->pluck('kode_kelas')
                ->unique();

            $kelas = Kelas::whereIn('id', $kelasIds)->get();

            // Query untuk Semester 1
            $querySemester1 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->whereIn('id_santri', $santriIds)
                ->where('semester', 'smt1');

            // Query untuk Semester 2
            $querySemester2 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->whereIn('id_santri', $santriIds)
                ->where('semester', 'smt2');

            // Apply filters
            if ($mapel) {
                $querySemester1->where('kode_mapel', $mapel);
                $querySemester2->where('kode_mapel', $mapel);
            }

            if ($kelasId) {
                $querySemester1->where('kode_kelas', $kelasId);
                $querySemester2->where('kode_kelas', $kelasId);
            }

            if ($santriIdFilter) {
                $querySemester1->where('id_santri', $santriIdFilter);
                $querySemester2->where('id_santri', $santriIdFilter);
            }

            $nilaisSemester1 = $querySemester1->get();
            $nilaisSemester2 = $querySemester2->get();
            $mapels = Mapel::all();
            $siswa = $santriAnak;
        } else {
            // Logika untuk admin dan user lainnya
            $mapels = Mapel::all();
            $kelas = Kelas::all();
            $siswa = Santri::with('kelas')->get();

            // Query untuk Semester 1
            $querySemester1 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->where('semester', 'smt1');

            // Query untuk Semester 2
            $querySemester2 = Nilai::with(['santri', 'mapel', 'kelas'])
                ->where('semester', 'smt2');

            // Apply filters
            if ($mapel) {
                $querySemester1->where('kode_mapel', $mapel);
                $querySemester2->where('kode_mapel', $mapel);
            }

            if ($kelasId) {
                $querySemester1->where('kode_kelas', $kelasId);
                $querySemester2->where('kode_kelas', $kelasId);
            }

            $nilaisSemester1 = $querySemester1->get();
            $nilaisSemester2 = $querySemester2->get();
        }

        return view('nilai.index', compact(
            'nilaisSemester1',
            'nilaisSemester2',
            'mapels',
            'kelas',
            'siswa',
            'activeTab'
        ));
    }

    public function create()
    {
        $guruId = Auth::user()->guru->id;

        $kelasDiajar = Guru::findOrFail($guruId)->kelas()->get();
        $mapelDiajar = Guru::findOrFail($guruId)->mapels()->get();

        $santriDiajar = collect();
        foreach ($kelasDiajar as $kelas) {
            $santriDiajar = $santriDiajar->merge($kelas->santris);
        }

        return view('nilai.tambah', compact('kelasDiajar', 'mapelDiajar', 'santriDiajar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|exists:mapels,kode_mapel',
            'kode_kelas' => 'required|exists:kelas,id',
            'id_santri' => 'required|exists:santris,id',
            'semester' => 'required|in:smt1,smt2',
            'nilai_harian' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $guruId = Auth::user()->guru->id;

        // Validasi santri berada di kelas yang dipilih
        $santri = Santri::findOrFail($request->id_santri);
        $kelas = Kelas::findOrFail($request->kode_kelas);

        if ($santri->kelas_id != $kelas->id) {
            return back()->with('error', 'Santri tidak berada di kelas yang dipilih.');
        }

        // Cek apakah nilai untuk semester ini sudah ada
        $existingNilai = Nilai::where([
            'kode_mapel' => $request->kode_mapel,
            'kode_kelas' => $request->kode_kelas,
            'id_santri' => $request->id_santri,
            'semester' => $request->semester
        ])->first();

        if ($existingNilai) {
            return back()->with('error', 'Nilai untuk semester ini sudah ada. Silahkan edit nilai yang sudah ada.');
        }

        // Hitung rata-rata
        $rata_rata = ($request->nilai_harian + $request->nilai_uts + $request->nilai_uas) / 3;

        // Simpan data
        Nilai::create([
            'kode_mapel' => $request->kode_mapel,
            'kode_kelas' => $request->kode_kelas,
            'id_guru' => $guruId,
            'id_santri' => $request->id_santri,
            'semester' => $request->semester,
            'nilai_harian' => $request->nilai_harian,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'rata_rata' => $rata_rata,
        ]);

        // Tentukan active_tab berdasarkan semester
        $activeTab = $request->semester === 'smt1' ? 'semester-1' : 'semester-2';

        return redirect()->route('nilai.index', ['active_tab' => $activeTab])
            ->with('success', 'Nilai berhasil disimpan.');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $guruId = Auth::user()->guru->id;

        $kelasDiajar = Guru::findOrFail($guruId)->kelas()->get();
        $mapelDiajar = Guru::findOrFail($guruId)->mapels()->get();

        $santriDiajar = collect();
        foreach ($kelasDiajar as $kelas) {
            $santriDiajar = $santriDiajar->merge($kelas->santris);
        }

        return view('nilai.update', compact('nilai', 'kelasDiajar', 'mapelDiajar', 'santriDiajar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_harian' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        $nilai = Nilai::findOrFail($id);

        // Hitung rata-rata
        $rata_rata = ($request->nilai_harian + $request->nilai_uts + $request->nilai_uas) / 3;

        $nilai->update([
            'nilai_harian' => $request->nilai_harian,
            'nilai_uts' => $request->nilai_uts,
            'nilai_uas' => $request->nilai_uas,
            'rata_rata' => $rata_rata,
        ]);

        // Tentukan active_tab berdasarkan semester
        $activeTab = $nilai->semester === 'smt1' ? 'semester-1' : 'semester-2';

        return redirect()->route('nilai.index', ['active_tab' => $activeTab])
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $semester = $nilai->semester;
        $nilai->delete();

        // Tentukan active_tab berdasarkan semester
        $activeTab = $semester === 'smt1' ? 'semester-1' : 'semester-2';

        return redirect()->route('nilai.index', ['active_tab' => $activeTab])
            ->with('success', 'Data nilai berhasil dihapus.');
    }

    public function getSantriByKelas($kelasId)
    {
        $santris = Santri::where('kelas_id', $kelasId)
            ->where('status_aktif', 'aktif')
            ->get();

        return response()->json($santris);
    }
}
