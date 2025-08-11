<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais';

    protected $fillable = [
        'kode_mapel',
        'kode_kelas',
        'id_guru',
        'id_santri',
        'semester',  // Tambahkan kolom semester
        'nilai_harian',
        'nilai_uts',
        'nilai_uas',
        'rata_rata',
    ];

    // Relasi ke tabel mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'kode_mapel', 'kode_mapel');
    }

    // Relasi ke tabel kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kode_kelas');
    }

    // Relasi ke guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    // Relasi ke santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    // Scope untuk filter berdasarkan semester
    public function scopeSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }
}