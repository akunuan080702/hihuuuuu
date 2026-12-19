<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiSmart extends Model
{
    protected $table = 'nilai_smart';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'skor_total', 'predikat'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
