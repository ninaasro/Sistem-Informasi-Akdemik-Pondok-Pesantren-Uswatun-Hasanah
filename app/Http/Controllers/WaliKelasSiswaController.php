<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\WaliKelas;
use App\Models\Absen;
use App\Models\Nilai;
use App\Models\RiwayatKelas; // ⬅️ penting
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // ⬅️ penting
use Carbon\Carbon;

class WaliKelasSiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)
                            ->with('kelas')
                            ->first();

        if (!$waliKelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diampu');
        }

        $filterTanggal = $request->input('tanggal', date('Y-m-d'));
        $selectedMapel = $request->input('kode_mapel');
        $selectedSemester = $request->input('semester', 'smt1');
        $activeTab = $request->input('active_tab', 'data');

        $siswa = Santri::where('kelas_id', $waliKelas->kelas_id)
                      ->with(['kelas', 'nilai' => function($query) use ($waliKelas, $selectedSemester) {
                          $query->where('kode_kelas', $waliKelas->kelas_id)
                                ->where('semester', $selectedSemester)
                                ->with('mapel');
                      }])
                      ->get();

        $absensiQuery = Absen::whereHas('santri', function($query) use ($waliKelas) {
            $query->where('kelas_id', $waliKelas->kelas_id);
        })->whereDate('tanggal', $filterTanggal);

        if ($request->has('status') && $request->status != 'semua') {
            $absensiQuery->where('status', $request->status);
        }

        $absensi = $absensiQuery->get()->keyBy('id_santri');

        $nilaiQuery = Nilai::with(['santri', 'mapel', 'guru'])
                        ->where('kode_kelas', $waliKelas->kelas_id)
                        ->where('semester', $selectedSemester);

        if ($selectedMapel) {
            $nilaiQuery->where('kode_mapel', $selectedMapel);
        }

        $nilais = $nilaiQuery->get();

        $availableSemesters = Nilai::where('kode_kelas', $waliKelas->kelas_id)
                                 ->distinct()
                                 ->pluck('semester')
                                 ->filter()
                                 ->sort();

        $kelasList = Kelas::all();
        $mapels = Mapel::all();

        return view('wali_kelas.siswa.index', compact(
            'siswa',
            'waliKelas',
            'kelasList',
            'absensi',
            'filterTanggal',
            'nilais',
            'mapels',
            'activeTab',
            'selectedSemester',
            'availableSemesters'
        ));
    }

    /**
     * Update kelas satu santri.
     * Riwayat hanya menyimpan KELAS LAMA:
     * - Tutup riwayat aktif jika ada (selesai = $tanggal)
     * - Jika tidak ada riwayat aktif, buat entri satu kali untuk kelas lama (mulai = null, selesai = $tanggal)
     * - TIDAK membuat entri untuk kelas baru (tidak ada selesai = null)
     */
    public function updateKelas(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'kelas_id'  => 'required|exists:kelas,id',
            'tanggal'   => 'nullable|date',
        ]);

        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->toDateString()
            : Carbon::today()->toDateString();

        DB::transaction(function () use ($request, $tanggal) {
            $santri = Santri::with('riwayatKelas')->findOrFail($request->santri_id);

            $kelasLama = (int) $santri->kelas_id;
            $kelasBaru = (int) $request->kelas_id;

            // jika tidak berubah, tidak melakukan apa2
            if ($kelasLama === $kelasBaru) {
                return;
            }

            // 1) Tutup riwayat aktif jika ada (apapun kelas_id-nya)
            $riwayatAktif = $santri->riwayatKelas()->whereNull('selesai')->latest('mulai')->first();
            if ($riwayatAktif) {
                $riwayatAktif->update(['selesai' => $tanggal]);

                // Jika riwayat aktif tersebut bukan kelas lama (inkonsistensi data),
                // tetap catat kelas lama sebagai riwayat (single row, tanpa mulai).
                if ((int)$riwayatAktif->kelas_id !== $kelasLama) {
                    RiwayatKelas::create([
                        'santri_id' => $santri->id,
                        'kelas_id'  => $kelasLama,
                        'mulai'     => null,      // kita tidak menyimpan kelas sekarang; cukup tandai sebagai "kelas sebelumnya"
                        'selesai'   => $tanggal,
                    ]);
                }
            } else {
                // 2) Tidak ada riwayat aktif → buat entri riwayat satu kali untuk KELAS LAMA
                RiwayatKelas::create([
                    'santri_id' => $santri->id,
                    'kelas_id'  => $kelasLama,
                    'mulai'     => null,
                    'selesai'   => $tanggal,
                ]);
            }

            // 3) Update kelas santri ke kelas baru
            $santri->update(['kelas_id' => $kelasBaru]);

            // ⚠️ Tidak membuat riwayat untuk kelas baru.
        });

        return redirect()->back()
            ->with('success', 'Kelas santri diperbarui. Riwayat tersimpan sebagai kelas sebelumnya.');
    }

    /**
     * Update kelas massal.
     * Logika sama: riwayat hanya untuk kelas lama, tidak membuat entri kelas baru.
     */
    public function bulkUpdateKelas(Request $request)
    {
        $request->validate([
            'kelas_id'   => 'required|exists:kelas,id',
            'santri_ids' => 'required|string',
            'tanggal'    => 'nullable|date',
        ]);

        $santriIds = array_filter(array_map('trim', explode(',', $request->santri_ids)));
        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)->toDateString()
            : Carbon::today()->toDateString();

        DB::transaction(function () use ($santriIds, $request, $tanggal) {
            $santris = Santri::with('riwayatKelas')->whereIn('id', $santriIds)->get();

            foreach ($santris as $santri) {
                $kelasLama = (int) $santri->kelas_id;
                $kelasBaru = (int) $request->kelas_id;

                if ($kelasLama === $kelasBaru) {
                    continue;
                }

                $riwayatAktif = $santri->riwayatKelas()->whereNull('selesai')->latest('mulai')->first();
                if ($riwayatAktif) {
                    $riwayatAktif->update(['selesai' => $tanggal]);

                    if ((int)$riwayatAktif->kelas_id !== $kelasLama) {
                        RiwayatKelas::create([
                            'santri_id' => $santri->id,
                            'kelas_id'  => $kelasLama,
                            'mulai'     => null,
                            'selesai'   => $tanggal,
                        ]);
                    }
                } else {
                    RiwayatKelas::create([
                        'santri_id' => $santri->id,
                        'kelas_id'  => $kelasLama,
                        'mulai'     => null,
                        'selesai'   => $tanggal,
                    ]);
                }

                $santri->update(['kelas_id' => $kelasBaru]);
                // Tidak membuat entri untuk kelas baru.
            }
        });

        return redirect()->back()
            ->with('success', 'Kelas santri diperbarui massal. Riwayat disimpan sebagai kelas sebelumnya.');
    }

    public function updateAbsensi(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'tanggal' => 'required|date'
        ]);

        $absensi = Absen::updateOrCreate(
            [
                'id_santri' => $request->santri_id,
                'tanggal' => $request->tanggal
            ],
            [
                'status' => $request->status,
                'keterangan' => $request->keterangan ?? null,
                'hari' => Carbon::parse($request->tanggal)->format('l')
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil diperbarui',
                'data' => $absensi
            ]);
        }

        return redirect()->to(request()->url() . '?active_tab=absensi')
            ->with('success', 'Absensi berhasil diperbarui');
    }

    public function bulkUpdateAbsensi(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alfa',
            'santri_ids' => 'required|array',
            'santri_ids.*' => 'exists:santris,id'
        ]);

        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)->first();

        if (!$waliKelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diampu');
        }

        $tanggal = $request->tanggal;
        $status = $request->status;
        $keterangan = $request->keterangan;
        $hari = Carbon::parse($tanggal)->format('l');

        foreach ($request->santri_ids as $santriId) {
            $santri = Santri::where('id', $santriId)
                           ->where('kelas_id', $waliKelas->kelas_id)
                           ->first();

            if ($santri) {
                Absen::updateOrCreate(
                    [
                        'id_santri' => $santriId,
                        'tanggal' => $tanggal
                    ],
                    [
                        'status' => $status,
                        'keterangan' => $keterangan,
                        'hari' => $hari
                    ]
                );
            }
        }

        return redirect()->to(route('wali_kelas.siswa') . '?active_tab=absensi&tanggal=' . $tanggal)
            ->with('success', 'Absensi massal berhasil diperbarui untuk ' . count($request->santri_ids) . ' santri');
    }

    public function getAbsensiStats(Request $request)
    {
        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)->first();

        if (!$waliKelas) {
            return response()->json(['error' => 'Tidak memiliki kelas yang diampu'], 403);
        }

        $tanggal = $request->input('tanggal', date('Y-m-d'));

        $stats = Absen::whereHas('santri', function($query) use ($waliKelas) {
            $query->where('kelas_id', $waliKelas->kelas_id);
        })
        ->whereDate('tanggal', $tanggal)
        ->selectRaw('status, COUNT(*) as jumlah')
        ->groupBy('status')
        ->pluck('jumlah', 'status');

        $totalSiswa = Santri::where('kelas_id', $waliKelas->kelas_id)->count();

        return response()->json([
            'stats' => $stats,
            'total_siswa' => $totalSiswa,
            'belum_absen' => $totalSiswa - $stats->sum()
        ]);
    }

    public function exportAbsensi(Request $request)
    {
        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)->first();

        if (!$waliKelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diampu');
        }

        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-t'));

        $absensi = Absen::with('santri')
            ->whereHas('santri', function($query) use ($waliKelas) {
                $query->where('kelas_id', $waliKelas->kelas_id);
            })
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal')
            ->orderBy('id_santri')
            ->get();

        return response()->json([
            'data' => $absensi,
            'periode' => [
                'mulai' => $tanggalMulai,
                'selesai' => $tanggalSelesai
            ],
            'kelas' => $waliKelas->kelas->nama_kelas ?? 'Tidak diketahui'
        ]);
    }

    public function updateNilai(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'kode_mapel' => 'required|exists:mapels,kode_mapel',
            'jenis_nilai' => 'required|in:nilai_harian,nilai_uts,nilai_uas',
            'nilai' => 'required|numeric|min:0|max:100',
            'semester' => 'required|in:smt1,smt2'
        ]);

        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)->first();

        $nilai = Nilai::updateOrCreate(
            [
                'id_santri' => $request->santri_id,
                'kode_mapel' => $request->kode_mapel,
                'kode_kelas' => $waliKelas->kelas_id,
                'id_guru' => $user->guru_id,
                'semester' => $request->semester
            ],
            [
                $request->jenis_nilai => $request->nilai
            ]
        );

        if ($nilai->nilai_harian && $nilai->nilai_uts && $nilai->nilai_uas) {
            $rata_rata = ($nilai->nilai_harian + $nilai->nilai_uts + $nilai->nilai_uas) / 3;
            $nilai->rata_rata = round($rata_rata, 2);
            $nilai->save();
        }

        return redirect()->to(request()->url() . '?active_tab=nilai&semester=' . $request->semester)
            ->with('success', 'Nilai berhasil diperbarui');
    }

    public function rekapAbsensi(Request $request)
    {
        $user = Auth::user();
        $waliKelas = WaliKelas::where('guru_id', $user->guru_id)->first();

        if (!$waliKelas) {
            return redirect()->back()->with('error', 'Anda tidak memiliki kelas yang diampu');
        }

        $bulan = $request->input('bulan', date('Y-m'));
        $tahun = $request->input('tahun', date('Y'));

        $siswa = Santri::where('kelas_id', $waliKelas->kelas_id)->get();

        $absensi = Absen::whereHas('santri', function($query) use ($waliKelas) {
            $query->where('kelas_id', $waliKelas->kelas_id);
        })
        ->whereYear('tanggal', $tahun)
        ->whereMonth('tanggal', date('m', strtotime($bulan)))
        ->get()
        ->groupBy('id_santri');

        $rekap = [];
        foreach ($siswa as $s) {
            $absensiSiswa = $absensi->get($s->id, collect());

            $rekap[$s->id] = [
                'santri' => $s,
                'hadir' => $absensiSiswa->where('status', 'hadir')->count(),
                'izin' => $absensiSiswa->where('status', 'izin')->count(),
                'sakit' => $absensiSiswa->where('status', 'sakit')->count(),
                'alfa' => $absensiSiswa->where('status', 'alfa')->count(),
                'total_kehadiran' => $absensiSiswa->count()
            ];
        }

        return view('wali_kelas.absensi.rekap', compact(
            'rekap',
            'waliKelas',
            'bulan',
            'tahun'
        ));
    }
}
