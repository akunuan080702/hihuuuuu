<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomposisiAkun extends Model
{
    protected $table = 'komposisi_akun';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'kode_akun', 'nama_akun', 'alokasi', 'realisasi', 'warna', 'urutan'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
