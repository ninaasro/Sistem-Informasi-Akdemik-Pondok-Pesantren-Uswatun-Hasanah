<?php
namespace App\Imports;

use App\Models\Guru;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class GuruImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    public $relasi = [];

    public function model(array $row)
    {
        Log::info('IMPORT_GURU: Mulai import row:', $row);

        if (!isset($row['nip']) || !isset($row['email'])) {
            Log::warning('IMPORT_GURU: NIP/email kosong, dilewati', $row);
            return null;
        }

        // Cek/Insert user
        $user = User::firstOrCreate(
            ['email' => $row['email']],
            [
                'username' => $row['nama_guru'],
                'password' => Hash::make($row['password'] ?? 'guru123'),
                'role'     => 'guru',
            ]
        );
        Log::info('IMPORT_GURU: User created or found', ['user_id' => $user->id]);

        // Cek/Insert guru
        $guru = Guru::firstOrCreate(
            ['nip' => $row['nip']],
            [
                'user_id'      => $user->id,
                'nama_guru'    => $row['nama_guru'],
                'jk'           => $row['jk'],
                'alamat'       => $row['alamat'],
                'no_hp'        => $row['no_hp'],
                'status_aktif' => $row['status_aktif'],
            ]
        );
        Log::info('IMPORT_GURU: Guru created or found', ['guru_id' => $guru->id]);

        // SIMPAN KELAS DAN MAPEL UNTUK DI-ATTACH NANTI
        $kelas_arr = [];
        if (!empty($row['kelas'])) {
            foreach (explode(',', $row['kelas']) as $kls) {
                $kls = trim($kls);
                $kelasObj = Kelas::whereRaw('REPLACE(LOWER(kelas), " ", "") = ?', [str_replace(' ', '', strtolower($kls))])->first();
                if ($kelasObj) {
                    $kelas_arr[] = $kelasObj->id;
                    Log::info('IMPORT_GURU: Kelas ditemukan', ['kelas' => $kls, 'kelas_id' => $kelasObj->id]);
                } else {
                    Log::warning('IMPORT_GURU: Kelas tidak ditemukan', ['kelas' => $kls]);
                }
            }
        }
        $mapel_arr = [];
        if (!empty($row['mapel'])) {
            foreach (explode(',', $row['mapel']) as $mp) {
                $mp = trim($mp);
                $mapelObj = Mapel::where('kode_mapel', $mp)->first();
                if ($mapelObj) {
                    $mapel_arr[] = $mapelObj->kode_mapel;
                    Log::info('IMPORT_GURU: Mapel ditemukan', ['mapel' => $mp, 'kode_mapel' => $mapelObj->kode_mapel]);
                } else {
                    Log::warning('IMPORT_GURU: Mapel tidak ditemukan', ['mapel' => $mp]);
                }
            }
        }

        // Simpan id kelas/mapel per guru (attach setelah import batch/selesai)
        $this->relasi[$guru->id] = [
            'kelas' => $kelas_arr,
            'mapel' => $mapel_arr,
        ];

        // Log: selesai 1 row
        Log::info('IMPORT_GURU: Selesai proses 1 row', [
            'nip' => $row['nip'],
            'kelas' => $kelas_arr,
            'mapel' => $mapel_arr,
        ]);

        return null;
    }

    // Attach relasi setelah selesai
    public function __destruct()
    {
        foreach ($this->relasi as $guru_id => $attach) {
            try {
                $guru = Guru::find($guru_id);
                if ($guru) {
                    if (!empty($attach['kelas']))  {
                        $guru->kelas()->sync($attach['kelas']);
                        Log::info('IMPORT_GURU: Berhasil attach kelas', ['guru_id' => $guru_id, 'kelas' => $attach['kelas']]);
                    }
                    if (!empty($attach['mapel']))  {
                        $guru->mapels()->sync($attach['mapel']);
                        Log::info('IMPORT_GURU: Berhasil attach mapel', ['guru_id' => $guru_id, 'mapel' => $attach['mapel']]);
                    }
                } else {
                    Log::warning('IMPORT_GURU: Guru tidak ditemukan pada attach', ['guru_id' => $guru_id]);
                }
            } catch (\Exception $e) {
                Log::error('IMPORT_GURU: Error attach relasi', [
                    'guru_id' => $guru_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    public function batchSize(): int { return 100; }
    public function chunkSize(): int { return 100; }
}
