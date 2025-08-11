<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $fillable = ['kode_mapel', 'nama_mapel', 'jenjang', 'keterangan'];

    protected $primaryKey = 'kode_mapel'; 
    public $incrementing = true;         
    protected $keyType = 'int';           

    /**
     * Get all grades for this subject
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'kode_mapel', 'kode_mapel');
    }

    /**
     * Get all teachers who teach this subject (based on nilai records)
     */
    public function gurus()
    {
        return $this->belongsToMany(Guru::class, 'nilais', 'kode_mapel', 'id_guru')->distinct();
    }

    /**
     * Get all classes where this subject is taught (based on nilai records)
     */
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'mapel_kelas', 'kode_mapel', 'kelas_id')
                ->withTimestamps();
    }
    
}

