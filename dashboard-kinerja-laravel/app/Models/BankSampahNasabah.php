<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankSampahNasabah extends Model
{
    protected $table = 'bank_sampah_nasabah';

    public $timestamps = false;

    protected $fillable = [
        'no_buku',
        'nama_pegawai',
        'nip',
        'bidang',
        'jabatan',
        'posisi_bidang',
        'telepon',
        'status_keanggotaan',
    ];

    public function setoran(): HasMany
    {
        return $this->hasMany(BankSampahSetoran::class, 'nasabah_id');
    }
}
