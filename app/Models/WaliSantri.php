<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaliSantri extends Model
{
    use HasFactory;
    
    protected $table = 'wali_santris';
    
    protected $fillable = [
        'nama_wali',
        'alamat',
        'no_hp',
        'status_aktif',
        'telegram_chat_id',
        'telegram_verified',
        'telegram_username',
        'telegram_first_name',
        'telegram_register_at'
    ];

     protected $casts = [
        'telegram_verified' => 'boolean',
    ];

    public function santris()
    {
        return $this->hasMany(Santri::class, 'wali_id');
    }

    // Tambahkan relasi ke User
    public function user()
    {
        return $this->hasOne(User::class, 'wali_id');
    }

    // Method untuk cek apakah wali sudah punya akun user
    public function hasUserAccount()
    {
        return $this->user()->exists();
    }

    // Method untuk mendapatkan username jika ada akun user
    public function getUsername()
    {
        return $this->user ? $this->user->username : null;
    }

    // Method untuk mendapatkan email jika ada akun user
    public function getEmail()
    {
        return $this->user ? $this->user->email : null;
    }
}