<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankSampahSetoran extends Model
{
    protected $table = 'bank_sampah_setoran';

    public $timestamps = false;

    protected $fillable = [
        'nasabah_id',
        'no_transaksi',
        'jenis_transaksi',
        'tanggal_setor',
        'jenis_sampah',
        'berat_kg',
        'harga_per_kg',
        'nilai_rp',
        'petugas_pencatat',
        'status_buku',
        'keterangan',
    ];

    protected $casts = [
        'berat_kg'     => 'float',
        'harga_per_kg' => 'integer',
        'nilai_rp'     => 'integer',
    ];

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(BankSampahNasabah::class, 'nasabah_id');
    }
}
