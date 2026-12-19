<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaguRealisasiTahunan extends Model
{
    protected $table = 'pagu_realisasi_tahunan';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'pagu_miliar', 'realisasi_miliar'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
