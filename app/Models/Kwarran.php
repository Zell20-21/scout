<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kwarran extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kwarran',
        'nama',
        'wilayah',
        'ketua',
        'alamat_kantor',
        'telepon',
        'jumlah_gudep',
        'siaga',
        'penggalang',
        'penegak',
        'pandega',
        'total_anggota',
        'latitude',
        'longitude',
        'status',
    ];

    protected $casts = [
        'jumlah_gudep' => 'integer',
        'siaga' => 'integer',
        'penggalang' => 'integer',
        'penegak' => 'integer',
        'pandega' => 'integer',
        'total_anggota' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];
}
