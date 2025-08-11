<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\Santri;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\WaliKelas;
use App\Helpers\TelegramHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AbsenController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $kelasId = $request->get('kelas_id');
        $kodeMapel = $request->get('mapel');

        $kelas = Kelas::all();
        $mapels = Mapel::all();
        $siswa = collect();
        $santris = collect();

        if ($user->role === 'guru' || $user->role === 'wali_kelas') {
            $guru = $user->guru;
            if (!$guru) {
                return redirect()->back()->with('error', 'Data guru tidak ditemukan');
            }

            $kelasGuru = $guru->kelas;
            $mapelsGuru = $guru->mapels;
            $waliKelas = WaliKelas::where('guru_id', $guru->id)->with('kelas')->first();
            if ($waliKelas && $waliKelas->kelas_id) {
                $kelasGuru->push($waliKelas->kelas);
                $kelasGuru = $kelasGuru->unique('id');
                $siswa = Santri::where('kelas_id', $waliKelas->kelas_id)->with('kelas')->get();
            }

            $kelasIds = $kelasGuru->pluck('id')->toArray();

            $query = Santri::with(['kelas', 'absensi' => function ($q) use ($tanggal, $mapelsGuru) {
                $q->where('tanggal', $tanggal)->whereIn('kode_mapel', $mapelsGuru->pluck('kode_mapel'));
            }])->whereIn('kelas_id', $kelasIds);

            if ($kelasId) {
                $query->where('kelas_id', $kelasId);
            }

            $santrisQuery = $query->get()->merge($siswa)->unique('id');
            $santriMapelData = collect();

            foreach ($santrisQuery as $santri) {
                foreach ($mapelsGuru as $mapel) {
                    if ($kodeMapel && $mapel->kode_mapel != $kodeMapel) continue;
                    $absen = $santri->absensi->where('kode_mapel', $mapel->kode_mapel)->first();
                    $santriMapelData->push([
                        'santri' => $santri,
                        'mapel' => $mapel,
                        'absen' => $absen,
                        'kelas' => $santri->kelas
                    ]);
                }
            }

            $santris = $santriMapelData;
            $kelas = $kelasGuru;
            $mapels = $mapelsGuru;
        } elseif ($user->role === 'wali_santri') {
            $wali = $user->waliSantri;
            if ($wali) {
                $siswa = $wali->santris;

                $santriIdFilter = $request->get('santri_id');

                $santriIds = $siswa->pluck('id');

                // Jika wali memilih salah satu anaknya untuk difilter
                if ($santriIdFilter && $santriIds->contains($santriIdFilter)) {
                    $santriIds = collect([$santriIdFilter]);
                }

                $absensi = Absen::whereIn('id_santri', $santriIds)->where('tanggal', $tanggal)
                    ->with(['santri.kelas', 'mapel.gurus'])->get();

                $santriMapelData = collect();

                foreach ($absensi as $absen) {
                    if ($kodeMapel && $absen->kode_mapel != $kodeMapel) continue;
                    $santriMapelData->push([
                        'santri' => $absen->santri,
                        'mapel' => $absen->mapel,
                        'absen' => $absen,
                        'kelas' => $absen->santri->kelas,
                        'guru_mapel' => $absen->mapel->gurus->first() ?? null
                    ]);
                }

                $santris = $santriMapelData;
                $kelas = Kelas::whereIn('id', $santris->pluck('kelas.id')->unique())->get();
                $mapels = Mapel::whereIn('kode_mapel', $santris->pluck('mapel.kode_mapel')->unique())->get();
            }
        } else {
            $query = Santri::with(['kelas', 'mapels' => function ($query) {
                $query->with('gurus');
            }, 'absensi' => function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal);
            }]);

            if ($kelasId) {
                $query->where('kelas_id', $kelasId);
            }

            $santrisQuery = $query->get();
            $santriMapelData = collect();

            foreach ($santrisQuery as $santri) {
                foreach ($santri->mapels as $mapel) {
                    if ($kodeMapel && $mapel->kode_mapel != $kodeMapel) continue;
                    $absen = $santri->absensi->where('kode_mapel', $mapel->kode_mapel)->first();
                    $santriMapelData->push([
                        'santri' => $santri,
                        'mapel' => $mapel,
                        'absen' => $absen,
                        'kelas' => $santri->kelas,
                        'guru_mapel' => $mapel->gurus->first()
                    ]);
                }
            }

            $santris = $santriMapelData;
        }

        // ====== Statistik Kehadiran Perbulan ======
        $carbonTanggal = Carbon::parse($tanggal);
        $awalBulan = $carbonTanggal->copy()->startOfMonth()->format('Y-m-d');
        $akhirBulan = $carbonTanggal->copy()->endOfMonth()->format('Y-m-d');
        $santriIds = $santris->pluck('santri.id')->unique()->values();

        $absenBulan = Absen::whereBetween('tanggal', [$awalBulan, $akhirBulan])
            ->whereIn('id_santri', $santriIds)
            ->get();

        $totalHadirBulan = $absenBulan->where('keterangan', 'Hadir')->count();
        $totalTidakHadirBulan = $absenBulan->where('keterangan', 'Tidak Hadir')->count();
        $totalAbsenBulan = $absenBulan->count();

        return view('absen.index', [
            'santris' => $santris,
            'mapels' => $mapels,
            'kelas' => $kelas,
            'tanggal' => $tanggal,
            'siswa' => $siswa,
            'userRole' => $user->role,
            'totalHadirBulan' => $totalHadirBulan,
            'totalTidakHadirBulan' => $totalTidakHadirBulan,
            'totalAbsenBulan' => $totalAbsenBulan,
        ]);
    }

    public function toggleAbsen(Request $request)
    {
        $request->validate([
            'id_santri' => 'required|exists:santris,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:Hadir,Tidak Hadir',
            'kode_mapel' => 'nullable|exists:mapels,kode_mapel'
        ]);

        try {
            $guru = Guru::where('user_id', auth()->id())->first();

            if (!$guru && auth()->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Data guru tidak ditemukan'
                ], 400);
            }

            // Konversi nama hari ke bahasa Indonesia
            $hariInggris = Carbon::parse($request->tanggal)->format('l');
            $namaHari = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            $hari = $namaHari[$hariInggris] ?? $hariInggris;

            $absen = Absen::updateOrCreate(
                [
                    'id_santri' => $request->id_santri,
                    'tanggal' => $request->tanggal,
                    'kode_mapel' => $request->kode_mapel
                ],
                [
                    'hari' => $hari,
                    'keterangan' => $request->keterangan,
                    'guru_id' => $guru->id ?? null
                ]
            );

            // Kirim notifikasi jika tidak hadir
            if ($request->keterangan === 'Tidak Hadir') {
                try {
                    $this->kirimNotifikasi($absen, $guru ?? null);
                } catch (\Exception $e) {
                    Log::error('Gagal mengirim notifikasi Telegram: ' . $e->getMessage());
                    // Tetap lanjutkan meskipun notifikasi gagal
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Data absensi berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            Log::error('Kesalahan saat menyimpan absensi: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    private function kirimNotifikasi(Absen $absen, ?Guru $guru = null)
    {
        try {
            // Pastikan relasi dimuat dengan benar
            $santri = $absen->santri()->with(['wali', 'kelas'])->first();

            if (!$santri) {
                Log::error('Data santri tidak ditemukan untuk absen ID: ' . $absen->id);
                return;
            }

            Log::info('Mulai proses kirim notifikasi', [
                'santri_id' => $santri->id,
                'santri_nama' => $santri->nama_santri,
                'absen_id' => $absen->id
            ]);

            // Ambil data wali santri
            $wali = $santri->wali;

            if (!$wali) {
                Log::warning('Tidak ada wali santri yang terdaftar', [
                    'santri_id' => $santri->id,
                    'santri_nama' => $santri->nama_santri
                ]);
                return;
            }

            Log::info('Data wali santri ditemukan', [
                'wali_id' => $wali->id,
                'wali_nama' => $wali->nama_wali,
                'telegram_chat_id' => $wali->telegram_chat_id,
                'telegram_verified' => $wali->telegram_verified ?? 'tidak ada'
            ]);

            // Cek apakah wali sudah punya telegram_chat_id
            if (empty($wali->telegram_chat_id)) {
                Log::warning('Wali santri belum mendaftar Telegram', [
                    'wali_id' => $wali->id,
                    'wali_nama' => $wali->nama_wali,
                    'santri_nama' => $santri->nama_santri
                ]);
                return;
            }

            // Siapkan data untuk pesan dengan format Indonesia
            $carbonDate = Carbon::parse($absen->tanggal);

            // Konversi nama hari ke Indonesia
            $hariInggris = $carbonDate->format('l');
            $namaHari = [
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            ];
            $hari = $namaHari[$hariInggris] ?? $hariInggris;

            // Konversi nama bulan ke Indonesia
            $bulanInggris = $carbonDate->format('F');
            $namaBulan = [
                'January' => 'Januari',
                'February' => 'Februari',
                'March' => 'Maret',
                'April' => 'April',
                'May' => 'Mei',
                'June' => 'Juni',
                'July' => 'Juli',
                'August' => 'Agustus',
                'September' => 'September',
                'October' => 'Oktober',
                'November' => 'November',
                'December' => 'Desember'
            ];
            $bulan = $namaBulan[$bulanInggris] ?? $bulanInggris;

            // Format tanggal lengkap dalam bahasa Indonesia
            $tanggal = $hari . ', ' . $carbonDate->format('d') . ' ' . $bulan . ' ' . $carbonDate->format('Y');

            $guruName = $guru ? $guru->nama_guru : 'Sistem';
            $kelasName = $santri->kelas ? $santri->kelas->kelas : 'Tidak diketahui';

            // Buat pesan notifikasi
            $pesan = "📢 *Pemberitahuan Absensi*\n\n"
                . "Assalamu'alaikum, *{$wali->nama_wali}*\n\n"
                . "Kami informasikan bahwa:\n\n"
                . "👤 Nama: *{$santri->nama_santri}*\n"
                . "🏫 Kelas: *{$kelasName}*\n"
                . "📅 Tanggal: *{$tanggal}*\n"
                . "❌ Status: *Tidak Hadir*\n"
                . "👨‍🏫 Dicatat oleh: *{$guruName}*\n\n"
                . "Mohon konfirmasi kepada putra/putri Anda.\n\n"
                . "Terima kasih atas perhatiannya. 🙏";

            Log::info('Siap mengirim pesan Telegram', [
                'chat_id' => $wali->telegram_chat_id,
                'pesan_length' => strlen($pesan)
            ]);

            // Kirim pesan ke Telegram menggunakan TelegramHelper
            $berhasil = TelegramHelper::sendMessage($pesan, $wali->telegram_chat_id, 'Markdown');

            if ($berhasil) {
                Log::info('Pemberitahuan berhasil dikirim ke wali santri', [
                    'wali_id' => $wali->id,
                    'nama_wali' => $wali->nama_wali,
                    'chat_id' => $wali->telegram_chat_id,
                    'santri_id' => $santri->id,
                    'santri_nama' => $santri->nama_santri
                ]);
            } else {
                Log::error('Gagal mengirim pemberitahuan ke wali santri', [
                    'wali_id' => $wali->id,
                    'nama_wali' => $wali->nama_wali,
                    'chat_id' => $wali->telegram_chat_id,
                    'santri_id' => $santri->id,
                    'santri_nama' => $santri->nama_santri
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Kesalahan saat mengirim pemberitahuan', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'absen_id' => $absen->id ?? 'tidak ada'
            ]);
            throw $e;
        }
    }
}
