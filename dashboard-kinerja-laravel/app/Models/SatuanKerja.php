<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SatuanKerja extends Model
{
    protected $table = 'satuan_kerja';

    public $timestamps = false;

    protected $fillable = [
        'kode_satker',
        'nama_satker',
        'kementerian',
        'tahun_aktif',
    ];

    public function nilaiSmart(): HasMany
    {
        return $this->hasMany(NilaiSmart::class, 'satker_id');
    }

    public function smartIndikator(): HasMany
    {
        return $this->hasMany(SmartIndikator::class, 'satker_id');
    }

    public function nilaiIkpa(): HasMany
    {
        return $this->hasMany(NilaiIkpa::class, 'satker_id');
    }

    public function ikpaIndikator(): HasMany
    {
        return $this->hasMany(IkpaIndikator::class, 'satker_id');
    }

    public function paguRealisasi(): HasMany
    {
        return $this->hasMany(PaguRealisasiTahunan::class, 'satker_id');
    }

    public function penyerapanBulanan(): HasMany
    {
        return $this->hasMany(PenyerapanBulanan::class, 'satker_id');
    }

    public function volumeRo(): HasMany
    {
        return $this->hasMany(VolumeRo::class, 'satker_id');
    }

    public function komposisiAkun(): HasMany
    {
        return $this->hasMany(KomposisiAkun::class, 'satker_id');
    }

    public function partisipasi(): HasMany
    {
        return $this->hasMany(PartisipasiSatker::class, 'satker_id');
    }
}
