<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfrastrukturTitik extends Model
{
    protected $table = 'infrastruktur_titik';

    public $timestamps = false;

    protected $fillable = [
        'nama_titik',
        'kategori',
        'kecamatan',
        'latitude',
        'longitude',
        'status_proyek',
        'opd_pelaksana',
        'tahun_anggaran',
        'pagu_miliar',
        'keterangan',
    ];

    protected $casts = [
        'latitude'       => 'float',
        'longitude'      => 'float',
        'tahun_anggaran' => 'integer',
        'pagu_miliar'    => 'float',
    ];
}
