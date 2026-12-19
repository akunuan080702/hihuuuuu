<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolumeRo extends Model
{
    protected $table = 'volume_ro';
    public $timestamps = false;
    protected $fillable = ['satker_id', 'tahun', 'persentase', 'keterangan'];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
