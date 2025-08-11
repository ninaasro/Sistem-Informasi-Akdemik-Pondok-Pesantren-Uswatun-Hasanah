<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Absen;
use App\Models\Santri;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ====== DATA NILAI ======
        $nilais = Nilai::with(['santri', 'mapel', 'kelas'])
            ->orderBy('id_santri')
            ->orderBy('kode_mapel')
            ->get();

        // ====== ABSENSI: BASE QUERY UNTUK TABEL (DIPAGINATE) ======
        $absensiQuery = Absen::with(['santri', 'mapel', 'kelas'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('id_santri');

        $santris = Santri::with(['kelas', 'mapels'])->get();

        // ====== FILTER ABSENSI (tabel) - tetap pakai 'bulan' & 'tahun'
        if ($request->bulan) {
            $tahun = $request->tahun ?? date('Y');
            $bulan = (int)$request->bulan;
            $startOfMonth = Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();
            $endOfMonth = Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();
            $absensiQuery->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);
        } else {
            if ($request->start_date) {
                $absensiQuery->where('tanggal', '>=', $request->start_date);
            }
            if ($request->end_date) {
                $absensiQuery->where('tanggal', '<=', $request->end_date);
            }
        }

        if ($request->status) {
            $absensiQuery->where('keterangan', $request->status);
        }

        if ($request->kode_kelas) {
            $absensiQuery->whereHas('santri.kelas', function($q) use ($request) {
                $q->where('kelas', $request->kode_kelas);
            });
        }

        $absensi = $absensiQuery->paginate(10, ['*'], 'absensi_page');

        // ====== Statistik Jenis Kelamin (TAB Statistik) ======
        $genderLabels = ['Laki-laki', 'Perempuan'];
        $genderData = [
            Santri::where('jk', 'Laki-laki')->count(),
            Santri::where('jk', 'Perempuan')->count()
        ];
        $totalSantri = array_sum($genderData);

        // ====== Total Hadir/Tidak Hadir (Keseluruhan) ======
        $totalHadir = Absen::where('keterangan', 'Hadir')->count();
        $totalTidakHadir = Absen::where('keterangan', 'Tidak Hadir')->count();

        // ====== Statistik Kehadiran PER-BULAN (KHUSUS TAB STATISTIK)
        // Pakai parameter TERPISAH: stat_bulan, stat_tahun, stat_kelas
        $statBulan = $request->get('stat_bulan'); // 1..12 atau null
        $statTahun = (int)$request->get('stat_tahun', date('Y'));
        $statKelas = $request->get('stat_kelas');

        if ($statBulan) {
            $statBulan = (int)$statBulan;
            $startStat = Carbon::create($statTahun, $statBulan, 1)->startOfMonth()->toDateString();
            $endStat   = Carbon::create($statTahun, $statBulan, 1)->endOfMonth()->toDateString();
            $labelBulanStat = Carbon::create($statTahun, $statBulan, 1)->translatedFormat('F Y');
        } else {
            $now = Carbon::now();
            $startStat = $now->copy()->startOfMonth()->toDateString();
            $endStat   = $now->copy()->endOfMonth()->toDateString();
            $labelBulanStat = $now->translatedFormat('F Y');
        }

        $statQuery = Absen::whereBetween('tanggal', [$startStat, $endStat]);

        // Filter kelas KHUSUS statistik (tidak ikut 'kode_kelas' absensi)
        if ($statKelas) {
            $statQuery->whereHas('santri.kelas', function($q) use ($statKelas) {
                $q->where('kelas', $statKelas);
            });
        }

        $totalHadirBulan = (clone $statQuery)->where('keterangan', 'Hadir')->count();
        $totalTidakHadirBulan = (clone $statQuery)->where('keterangan', 'Tidak Hadir')->count();
        $totalAbsenBulan = $totalHadirBulan + $totalTidakHadirBulan;

        return view('laporan.index', compact(
            'nilais',
            'absensi',
            'totalSantri',
            'totalHadir',
            'totalTidakHadir',
            'santris',
            'genderLabels',
            'genderData',
            'labelBulanStat',
            'totalHadirBulan',
            'totalTidakHadirBulan',
            'totalAbsenBulan'
        ));
    }

    public function exportNilaiPDF(Request $request)
    {
        $kelas = $request->get('kelas');
        $mapel = $request->get('mapel');
        $query = Nilai::with(['santri', 'kelas', 'mapel']);
        if ($kelas) {
            $query->whereHas('kelas', function($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }
        if ($mapel) {
            $query->whereHas('mapel', function($q) use ($mapel) {
                $q->where('nama_mapel', $mapel);
            });
        }
        $nilais = $query->get();
        $data = [
            'nilais' => $nilais,
            'filters' => [
                'kelas' => $kelas,
                'mapel' => $mapel
            ]
        ];
        $pdf = Pdf::loadView('laporan.nilai-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        $filename = 'laporan-nilai-santri-' . date('Y-m-d-H-i-s') . '.pdf';
        return $pdf->download($filename);
    }

    public function exportAbsensiPDF(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun', date('Y'));
        $kelas = $request->get('kelas');
        $status = $request->get('status');

        $query = Absen::with(['santri.kelas']);

        if ($bulan) {
            $startOfMonth = Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();
            $endOfMonth = Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();
            $query->whereBetween('tanggal', [$startOfMonth, $endOfMonth]);
        } else {
            if ($startDate) $query->where('tanggal', '>=', $startDate);
            if ($endDate) $query->where('tanggal', '<=', $endDate);
        }

        if ($kelas) {
            $query->whereHas('santri.kelas', function($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }
        if ($status) {
            $query->where('keterangan', $status);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->orderBy('id_santri', 'asc')->get();

        $data = [
            'absensi' => $absensi,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'kelas' => $kelas,
                'status' => $status
            ]
        ];
        $pdf = Pdf::loadView('laporan.absensi-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        $filename = 'laporan-absensi-santri-' . date('Y-m-d-H-i-s') . '.pdf';
        return $pdf->download($filename);
    }
}
