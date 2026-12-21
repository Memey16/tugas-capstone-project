<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    // Beri tahu Laravel nama tabel aslinya
    protected $table = 'layanan'; 

    // Izinkan kolom-kolom ini untuk diisi form
    protected $fillable = [
        'nama_layanan', 
        'deskripsi', 
        'persyaratan', 
        'is_active'
    ];
}