<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiIkpa extends Model
{
    protected $table = 'nilai_ikpa';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'bulan', 'skor_total'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
