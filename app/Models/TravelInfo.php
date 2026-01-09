<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;




class TravelInfo extends Model
{
    use HasFactory;

    // IZINKAN MASS ASSIGNMENT UNTUK FIELD BERIKUT:
    protected $fillable = [
        'nama_travel',
        'deskripsi',
        'no_wa',
        'foto',
    ];
}
