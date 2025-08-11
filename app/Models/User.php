<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'foto',
        'guru_id',
        'wali_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getRouteKeyName()
    {
        return 'id';
    }

    // Accessor untuk foto profil dengan path santri
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            // Jika foto sudah berisi path lengkap (contoh: santri/1748678830_dancer.jpg)
            if (Storage::disk('public')->exists($this->foto)) {
                return Storage::disk('public')->url($this->foto);
            }
            
            // Jika foto hanya nama file, tambahkan path santri
            $santriPath = 'santri/' . $this->foto;
            if (Storage::disk('public')->exists($santriPath)) {
                return Storage::disk('public')->url($santriPath);
            }
        }
        
        // Default avatar jika tidak ada foto
        return asset('dist/img/user2-160x160.jpg');
    }

    public function hasFoto()
    {
        if ($this->foto) {
            // Cek apakah foto ada di path yang disimpan
            if (Storage::disk('public')->exists($this->foto)) {
                return true;
            }
            
            // Cek apakah foto ada di folder santri
            $santriPath = 'santri/' . $this->foto;
            if (Storage::disk('public')->exists($santriPath)) {
                return true;
            }
        }
        
        return false;
    }

    // Method untuk menghapus foto lama
    public function deleteFoto()
    {
        if ($this->foto) {
            // Hapus dari path yang disimpan di database
            if (Storage::disk('public')->exists($this->foto)) {
                Storage::disk('public')->delete($this->foto);
            }
            
            // Hapus dari folder santri jika ada
            $santriPath = 'santri/' . $this->foto;
            if (Storage::disk('public')->exists($santriPath)) {
                Storage::disk('public')->delete($santriPath);
            }
        }
    }

    // Method untuk menyimpan foto ke folder santri
    public function saveFotoToSantri($uploadedFile)
    {
        // Hapus foto lama terlebih dahulu
        $this->deleteFoto();
        
        // Generate nama file unik
        $timestamp = now()->timestamp;
        $originalName = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $uploadedFile->getClientOriginalExtension();
        $filename = $timestamp . '_' . $originalName . '.' . $extension;
        
        // Simpan file ke folder santri
        $path = $uploadedFile->storeAs('santri', $filename, 'public');
        
        return $path; // Return: santri/1748678830_dancer.jpg
    }

    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    // Tambahkan relasi ke WaliSantri
    public function waliSantri()
    {
        return $this->belongsTo(WaliSantri::class, 'wali_id');
    }

    public function isWaliKelas()
    {
        return $this->guru && $this->guru->waliKelas()->exists();
    }

    // Tambahkan method untuk cek apakah user adalah wali santri
    public function isWaliSantri()
    {
        return $this->role === 'wali' && $this->wali_id;
    }

    // Method untuk mendapatkan kelas yang di-wali
    public function kelasWali()
    {
        if ($this->guru) {
            return $this->guru->waliKelas()->with('kelas')->first();
        }
        return null;
    }

    // Method untuk mendapatkan santri yang diasuh (jika user adalah wali)
    public function santriDiasuh()
    {
        if ($this->isWaliSantri()) {
            return $this->waliSantri->santris();
        }
        return collect();
    }
}