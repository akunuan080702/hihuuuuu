<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartisipasiSatker extends Model
{
    protected $table = 'partisipasi_satker';
    public $timestamps = false;
    protected $fillable = [
        'satker_id',
        'tahun',
        'jan', 'feb', 'mar', 'apr', 'mei', 'jun',
        'jul', 'ags', 'sep', 'okt', 'nov', 'des',
    ];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
