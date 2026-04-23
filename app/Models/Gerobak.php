<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gerobak extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_gerobak',
        'lokasi',
        'latitude',
        'longitude',
        'status',
    ];
}
