<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IkpaIndikator extends Model
{
    protected $table = 'ikpa_indikator';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'bulan', 'nama_indikator', 'nilai', 'urutan'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
