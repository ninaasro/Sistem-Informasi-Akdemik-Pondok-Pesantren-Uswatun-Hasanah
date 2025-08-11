<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaliKelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'tahun_ajaran'
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi ke user
    public function user()
    {
        return $this->hasOne(User::class);
    }

    // Relasi ke wali kelas
    public function waliKelas()
    {
        return $this->hasMany(WaliKelas::class);
    }

    // Method untuk mendapatkan wali kelas aktif
    public function waliKelasAktif($tahunAjaran = null)
    {
        $query = $this->waliKelas()->with('kelas');
        
        if ($tahunAjaran) {
            $query->where('tahun_ajaran', $tahunAjaran);
        }
        
        return $query->first();
    }
}