<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SantriMapel extends Pivot
{
    protected $table = 'santri_mapel';

    // Jika perlu tambahan kolom di pivot table
    protected $fillable = [
        'id_santri',
        'kode_mapel',
        // tambahan kolom lain jika ada
    ];

    // Jika perlu custom timestamp
    public $timestamps = true;
}
