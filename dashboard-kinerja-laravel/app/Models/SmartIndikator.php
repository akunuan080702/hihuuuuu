<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmartIndikator extends Model
{
    protected $table = 'smart_indikator';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'nama_indikator', 'nilai', 'warna', 'urutan'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
