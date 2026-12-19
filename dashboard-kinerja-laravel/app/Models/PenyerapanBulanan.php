<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenyerapanBulanan extends Model
{
    protected $table = 'penyerapan_bulanan';
    public $timestamps = false;
    protected $fillable = [
        'satker_id',
        'tahun',
        'bulan_ke',
        'nama_bulan',
        'rencana_awal_triliun',
        'realisasi_triliun',
        'rencana_revisi_triliun',
    ];

    public function satker(): BelongsTo
    {
        return $this->belongsTo(SatuanKerja::class, 'satker_id');
    }
}
