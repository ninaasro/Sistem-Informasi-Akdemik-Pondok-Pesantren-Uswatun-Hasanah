<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    use HasFactory;

    protected $table = 'absens';

    protected $fillable = [
        'id_santri',
        'hari',
        'tanggal',
        'keterangan',
        'kode_mapel',
    ];

    /**
     * Relasi ke model Santri
     */
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    /**
     * Get guru from mapel relationship
     */
    public function getGuruAttribute()
    {
        if ($this->mapel) {
            return $this->mapel->gurus->first();
        }
        return null;
    }

    /**
     * Relasi ke model Mapel
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'kode_mapel', 'kode_mapel');
    }
    
    /**
     * Get the subject name directly when needed
     */
    public function getNamaMapelAttribute()
    {
        $mapel = Mapel::where('kode_mapel', $this->kode_mapel)->first();
        
        return $mapel ? $mapel->nama_mapel : $this->kode_mapel;
    }

    /**
     * Scope untuk filter berdasarkan mapel guru
     */
    public function scopeByMapelGuru($query, $guruId)
    {
        return $query->whereHas('mapel.gurus', function($q) use ($guruId) {
            $q->where('gurus.id', $guruId);
        });
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeByTanggal($query, $tanggal)
    {
        return $query->where('tanggal', $tanggal);
    }
}