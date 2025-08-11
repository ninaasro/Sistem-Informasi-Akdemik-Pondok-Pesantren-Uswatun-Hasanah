<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadpel extends Model
{
    use HasFactory;

    protected $table = 'jadpels';

    protected $fillable = [
        'nama_file',
        'original_name',
        'file_type',
        'file_path',
        'file_data',
        'file_size'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    // Accessor untuk mendapatkan data file sebagai array
    public function getFileDataArrayAttribute()
    {
        return json_decode($this->file_data, true);
    }
    
    // Accessor untuk format ukuran file
    public function getFormattedFileSizeAttribute()
    {
        $size = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, 2) . ' ' . $units[$i];
    }
    
    // Accessor untuk icon berdasarkan tipe file
    public function getFileIconAttribute()
    {
        switch ($this->file_type) {
            case 'excel':
                return 'fas fa-file-excel text-success';
            case 'word':
                return 'fas fa-file-word text-primary';
            case 'pdf':
                return 'fas fa-file-pdf text-danger';
            default:
                return 'fas fa-file text-secondary';
        }
    }
}