<?php

// app/Models/program.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'tanggal', 'foto'];
    protected $casts = [
        'tanggal' => 'date',
    ];
    
}
