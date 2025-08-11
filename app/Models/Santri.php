<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis','nama_santri','jk','tempat_lahir','tanggal_lahir',
        'alamat','wali_id','kelas_id','no_hp','foto','jenjang','status_aktif',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public function wali()
    {
        return $this->belongsTo(WaliSantri::class, 'wali_id', 'id');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_santri');
    }

    public function absensi()
    {
        return $this->hasMany(Absen::class, 'id_santri');
    }

    public function gurus()
    {
        return $this->belongsToMany(Guru::class, 'nilais', 'id_santri', 'id_guru')->distinct();
    }

    public function mapels()
    {
        return $this->belongsToMany(Mapel::class, 'mapel_kelas', 'kelas_id', 'kode_mapel')->withTimestamps();
    }

    public function riwayatKelas()
    {
        return $this->hasMany(RiwayatKelas::class, 'santri_id')->with('kelas');
    }

    /**
     * SIMPLE API: panggil ini saat menaikkan/menurunkan kelas.
     * - Menutup riwayat aktif (selesai = $tanggal)
     * - Update kelas_id
     * - Buat riwayat baru (mulai = $tanggal)
     */
    public function promoteTo(int $kelasIdBaru, ?string $tanggal = null): void
    {
        // Kalau kelasnya sama, skip saja.
        if ((int)$this->kelas_id === (int)$kelasIdBaru) {
            return;
        }

        $tanggal = $tanggal ? Carbon::parse($tanggal)->toDateString() : Carbon::today()->toDateString();

        DB::transaction(function () use ($kelasIdBaru, $tanggal) {
            // 1) Tutup riwayat aktif sebelumnya
            $aktif = $this->riwayatKelas()->whereNull('selesai')->latest('mulai')->first();
            if ($aktif) {
                $aktif->update(['selesai' => $tanggal]);
            }

            // 2) Update kelas santri
            $this->kelas_id = $kelasIdBaru;
            $this->save();

            // 3) Buat riwayat baru
            RiwayatKelas::create([
                'santri_id' => $this->id,
                'kelas_id'  => $kelasIdBaru,
                'mulai'     => $tanggal,
                'selesai'   => null,
            ]);
        });
    }
}
