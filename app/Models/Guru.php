<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nip', 
        'nama_guru', 
        'jk', 
        'alamat', 
        'no_hp', 
        'status_aktif', 
        'user_id'
    ];

    /**
     * Relasi many-to-many dengan mata pelajaran melalui tabel pivot guru_mapel
     */
    public function mapels()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'id_guru', 'kode_mapel')->withTimestamps();
    }

    /**
     * Relasi many-to-many dengan kelas melalui tabel pivot guru_kelas
     */
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'guru_kelas', 'id_guru', 'id_kelas')
                    ->withTimestamps();
    }

    /**
     * Relasi dengan nilai (jika masih digunakan)
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_guru');
    }

    /**
     * Get all santris taught by this teacher (based on nilai records)
     */
    public function santris()
    {
        return $this->belongsToMany(Santri::class, 'nilais', 'id_guru', 'id_santri')->distinct();
    }

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}