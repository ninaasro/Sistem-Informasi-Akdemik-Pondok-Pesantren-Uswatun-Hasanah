<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $fillable =['kelas', 'jenjang'];

   public function santris()
    {
        return $this->hasMany(Santri::class, 'kelas_id', 'id')
                    ->where('status_aktif', 'aktif');
    }

    /**
     * Get all grades for this class
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'kode_kelas');
    }

    /**
     * Get all teachers who teach this class (based on nilai records)
     */
    public function gurus()
    {
        return $this->belongsToMany(Guru::class, 'nilais', 'kode_kelas', 'id_guru')->distinct();
    }

    /**
     * Get all subjects taught in this class (based on nilai records)
     */
    public function mapels()
    {
        return $this->belongsToMany(Mapel::class, 'mapel_kelas', 'kelas_id', 'kode_mapel')
                    ->withTimestamps();
    }

     public function nilais()
    {
        return $this->hasMany(Nilai::class, 'id_kelas');
    }

    public function riwayatKelas()
{
    return $this->hasMany(RiwayatKelas::class, 'santri_id')->with('kelas');
}

}


