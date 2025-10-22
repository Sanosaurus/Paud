<?php

// app/Models/Kegiatan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'tanggal', 'foto'];
    protected $casts = [
        'tanggal' => 'date',
    ];
    
}
