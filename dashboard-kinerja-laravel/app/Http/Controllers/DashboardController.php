<?php

namespace App\Http\Controllers;

use App\Models\BankSampahNasabah;
use App\Models\BankSampahSetoran;
use App\Models\IkpaIndikator;
use App\Models\InfrastrukturTitik;
use App\Models\KomposisiAkun;
use App\Models\NilaiIkpa;
use App\Models\NilaiSmart;
use App\Models\PaguRealisasiTahunan;
use App\Models\PartisipasiSatker;
use App\Models\PenyerapanBulanan;
use App\Models\SatuanKerja;
use App\Models\SmartIndikator;
use App\Models\VolumeRo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private function buildExecSummary(): array
    {
        $bankOrang = BankSampahNasabah::count();
        $bankKg = (float) BankSampahSetoran::where('jenis_transaksi', '!=', 'Tarik')->sum('berat_kg');
        $bankMasuk = (int) BankSampahSetoran::where('jenis_transaksi', '!=', 'Tarik')->sum('nilai_rp');
        $bankTarik = (int) BankSampahSetoran::where('jenis_transaksi', 'Tarik')->sum('nilai_rp');
        $infraCount = InfrastrukturTitik::count();
        $unitCount = SatuanKerja::count();
        $tahunAktif = (int) (SatuanKerja::orderBy('id')->value('tahun_aktif') ?? now()->year);

        return [
            'bank_orang'  => $bankOrang,
            'bank_kg'     => round($bankKg, 2),
            'bank_rp'     => max(0, $bankMasuk - $bankTarik),
            'infra_count' => $infraCount,
            'unit_count'  => $unitCount,
            'tahun_aktif' => $tahunAktif,
        ];
    }

    public function index(): View
    {
        return view('dashboard.index', [
            'execSummary' => $this->buildExecSummary(),
        ]);
    }

    public function apiExecSummary(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data'   => $this->buildExecSummary(),
        ]);
    }

    public function apiPetaTitik(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'titik'  => InfrastrukturTitik::orderBy('id')->get()->map(fn ($inf) => [
                'id'             => $inf->id,
                'name'           => $inf->nama_titik,
                'kat'            => $inf->kategori,
                'kecamatan'      => $inf->kecamatan,
                'lat'            => (float) $inf->latitude,
                'lon'            => (float) $inf->longitude,
                'status_proyek'  => $inf->status_proyek,
                'opd_pelaksana'  => $inf->opd_pelaksana,
                'tahun_anggaran' => $inf->tahun_anggaran,
                'pagu_miliar'    => $inf->pagu_miliar,
                'ket'            => $inf->keterangan ?: $inf->status_proyek,
            ])->values(),
        ]);
    }

    public function peta(): View
    {
        $mapFile = public_path('assets/img/peta-jombang-data.json');
        $mapData = is_file($mapFile) ? json_decode((string) file_get_contents($mapFile), true) : [];
        $infraList = InfrastrukturTitik::orderBy('id')->get();

        return view('dashboard.peta', [
            'mapData'   => is_array($mapData) ? $mapData : [],
            'infraList' => $infraList,
        ]);
    }

    public function bankSampah(): View
    {
        $nasabahList = BankSampahNasabah::with('setoran')
            ->orderBy('no_buku')
            ->get();

        $setoranList = BankSampahSetoran::with('nasabah')
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get();

        return view('dashboard.bank-sampah', [
            'nasabahList' => $nasabahList,
            'setoranList' => $setoranList,
            'jenisList'   => self::readBankTarif(),
        ]);
    }

    public function publicBankForm(): View
    {
        $nasabahList = BankSampahNasabah::with('setoran')
            ->orderBy('bidang')
            ->orderBy('nama_pegawai')
            ->get();

        return view('dashboard.bank-sampah-online', [
            'nasabahList' => $nasabahList,
            'jenisList'   => self::readBankTarif(),
        ]);
    }

    public static function readBankTarif(): array
    {
        $defaults = [
            'Kertas / Kardus / Arsip'    => 2800,
            'Plastik / Botol PET'        => 4000,
            'Kaleng / Logam / Aluminium' => 12000,
            'Minyak Jelantah'            => 6500,
            'Elektronik (E-Waste)'       => 8500,
            'Kaca / Botol Beling'        => 1500,
            'Organik / Sisa Taman Kantor'=> 500,
        ];
        $path = storage_path('app/bank_sampah_tarif.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $raw = json_decode((string) file_get_contents($path), true);
        if (! is_array($raw) || empty($raw)) {
            return $defaults;
        }
        $clean = [];
        foreach ($raw as $k => $v) {
            $name = trim((string) $k);
            if ($name !== '') {
                $clean[$name] = max(0, (int) $v);
            }
        }

        return $clean ?: $defaults;
    }

    public function apiBankSampah(): JsonResponse
    {
        $nasabah = BankSampahNasabah::with('setoran')
            ->orderBy('bidang')
            ->orderBy('no_buku')
            ->get()
            ->map(function ($ns) {
                $setor = $ns->setoran->where('jenis_transaksi', '!=', 'Tarik');
                $tarik = $ns->setoran->where('jenis_transaksi', 'Tarik');
                $arr = $ns->toArray();
                $arr['setoran_count'] = $setor->count();
                $arr['total_kg']      = round((float) $setor->sum('berat_kg'), 2);
                $arr['total_rp']      = (int) $setor->sum('nilai_rp') - (int) $tarik->sum('nilai_rp');
                $arr['total_tarik']   = (int) $tarik->sum('nilai_rp');

                return $arr;
            })->values();

        $setoran = BankSampahSetoran::with('nasabah')
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status'  => 'success',
            'nasabah' => $nasabah,
            'setoran' => $setoran,
            'tarif'   => self::readBankTarif(),
        ]);
    }

    public function gedung(): View
    {
        return view('dashboard.gedung', [
            'profilGedung' => self::readProfilGedung(),
        ]);
    }

    public function profilInfraswil(): View
    {
        return view('dashboard.profil-infraswil', [
            'profilGedung' => self::readProfilGedung(),
            'execSummary'  => $this->buildExecSummary(),
        ]);
    }

    public static function readProfilGedung(): array
    {
        $defaults = [
            'nama_lembaga'  => 'Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah',
            'deskripsi'     => 'Gedung kantor pusat koordinasi perencanaan pembangunan daerah, penelitian, pengembangan, inovasi daerah, serta monitoring dan evaluasi pelaksanaan anggaran (E-Monev SMART & IKPA) di lingkungan Pemerintah Kabupaten Jombang.',
            'alamat'        => 'Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419',
            'telepon'       => '(0321) 861560',
            'email'         => 'bappeda@jombangkab.go.id',
            'website'       => 'bappeda.jombangkab.go.id',
            'kabid_nama'    => 'Mokhamad Rakhmat Sunendar, S.T., M.T.',
            'kabid_tugas'   => 'Memimpin koordinasi perencanaan pembangunan infrastruktur, penataan ruang, kawasan permukiman, transportasi, sumber daya air, dan kewilayahan Kab. Jombang.',
            'subbid1_judul' => 'Infrastruktur & Kewilayahan',
            'subbid1_ket'   => 'Perencanaan jalan, jembatan strategis, jaringan irigasi/SDA, sanitasi, air minum, dan konektivitas antar-kecamatan di Kabupaten Jombang.',
            'subbid2_judul' => 'Tata Ruang & Pengelolaan Sampah',
            'subbid2_ket'   => 'Sinkronisasi RTRW, RDTR kawasan strategis, ruang terbuka hijau (RTH), serta pembinaan sistem persampahan & Bank Sampah internal kantor BAPPERIDA.',
        ];
        $path = storage_path('app/profil_gedung.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $raw = json_decode((string) file_get_contents($path), true);

        return is_array($raw) ? array_merge($defaults, array_filter($raw, fn ($v) => $v !== null && $v !== '')) : $defaults;
    }

    public function smartIkpa(): View
    {
        return view('dashboard.smart-ikpa');
    }

    public function anggaran(): View
    {
        return view('dashboard.anggaran');
    }

    public function komposisi(): View
    {
        return view('dashboard.komposisi');
    }

    public function partisipasi(): View
    {
        return view('dashboard.partisipasi');
    }

    public function apiData(Request $request): JsonResponse
    {
        $kodeSatker = trim((string) $request->query('kode_satker', ''));
        $satker = $kodeSatker !== ''
            ? SatuanKerja::where('kode_satker', $kodeSatker)->first()
            : null;

        if (! $satker) {
            $satker = SatuanKerja::orderBy('id')->first();
        }

        if (! $satker) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data satuan kerja tidak ditemukan.',
            ], 404);
        }

        $satkerId = (int) $satker->id;
        $tahunReq = (int) $request->query('tahun', 0);
        $tahun    = $tahunReq > 0 ? $tahunReq : (int) $satker->tahun_aktif;
        $bulan    = trim((string) $request->query('bulan', '')) ?: 'Desember';

        $smartHeader = NilaiSmart::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->first();

        $smartIndikator = SmartIndikator::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->orderBy('urutan')
            ->get(['nama_indikator', 'nilai', 'warna'])
            ->map(fn ($r) => [
                'nama_indikator' => $r->nama_indikator,
                'nilai'          => (float) $r->nilai,
                'warna'          => $r->warna,
            ])->values()->all();

        $ikpaHeader = NilaiIkpa::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->first();

        $ikpaIndikator = IkpaIndikator::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->orderBy('urutan')
            ->get(['nama_indikator', 'nilai'])
            ->map(fn ($r) => [
                'nama_indikator' => $r->nama_indikator,
                'nilai'          => (float) $r->nilai,
            ])->values()->all();

        $paguTahunan = PaguRealisasiTahunan::where('satker_id', $satkerId)
            ->orderBy('tahun')
            ->get(['tahun', 'pagu_miliar', 'realisasi_miliar'])
            ->map(fn ($r) => [
                'tahun'            => (int) $r->tahun,
                'pagu_miliar'      => (float) $r->pagu_miliar,
                'realisasi_miliar' => (float) $r->realisasi_miliar,
            ])->values()->all();

        $penyerapanBulanan = PenyerapanBulanan::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->orderBy('bulan_ke')
            ->get(['bulan_ke', 'nama_bulan', 'rencana_awal_triliun', 'realisasi_triliun', 'rencana_revisi_triliun'])
            ->map(fn ($r) => [
                'bulan_ke'               => (int) $r->bulan_ke,
                'nama_bulan'             => $r->nama_bulan,
                'rencana_awal_triliun'   => (float) $r->rencana_awal_triliun,
                'realisasi_triliun'      => (float) $r->realisasi_triliun,
                'rencana_revisi_triliun' => (float) $r->rencana_revisi_triliun,
            ])->values()->all();

        $volumeRoRow = VolumeRo::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->first();

        $volumeRo = [
            'persentase' => $volumeRoRow ? (float) $volumeRoRow->persentase : 0.0,
            'keterangan' => $volumeRoRow ? $volumeRoRow->keterangan : 'Realisasi Volume RO / Target Volume RO',
        ];

        $komposisiRows = KomposisiAkun::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->orderBy('urutan')
            ->get();

        $totalAlokasi   = (int) $komposisiRows->sum('alokasi');
        $totalRealisasi = (int) $komposisiRows->sum('realisasi');

        $komposisi = $komposisiRows->map(function ($row) use ($totalAlokasi, $totalRealisasi) {
            $alokasi   = (float) $row->alokasi;
            $realisasi = (float) $row->realisasi;

            return [
                'kode_akun'       => $row->kode_akun,
                'nama_akun'       => $row->nama_akun,
                'alokasi'         => (int) $row->alokasi,
                'realisasi'       => (int) $row->realisasi,
                'persentase'      => $alokasi > 0 ? round(($realisasi / $alokasi) * 100, 2) : null,
                'porsi_alokasi'   => $totalAlokasi > 0 ? round(($alokasi / $totalAlokasi) * 100, 1) : 0.0,
                'porsi_realisasi' => $totalRealisasi > 0 ? round(($realisasi / $totalRealisasi) * 100, 1) : 0.0,
                'warna'           => $row->warna,
            ];
        })->values()->all();

        $partisipasi = PartisipasiSatker::query()
            ->join('satuan_kerja as sk', 'sk.id', '=', 'partisipasi_satker.satker_id')
            ->where('partisipasi_satker.tahun', $tahun)
            ->orderBy('sk.kode_satker')
            ->get([
                'sk.kode_satker', 'sk.nama_satker',
                'partisipasi_satker.jan', 'partisipasi_satker.feb', 'partisipasi_satker.mar',
                'partisipasi_satker.apr', 'partisipasi_satker.mei', 'partisipasi_satker.jun',
                'partisipasi_satker.jul', 'partisipasi_satker.ags', 'partisipasi_satker.sep',
                'partisipasi_satker.okt', 'partisipasi_satker.nov', 'partisipasi_satker.des',
            ])->toArray();

        $allSatkerRows = SatuanKerja::orderBy('id')->get(['id', 'kode_satker', 'nama_satker', 'tahun_aktif']);
        $allSatker = $allSatkerRows->toArray();

        $smartBySatker = NilaiSmart::where('tahun', $tahun)->get()->keyBy('satker_id');
        $ikpaBySatker  = NilaiIkpa::where('tahun', $tahun)->where('bulan', $bulan)->get()->keyBy('satker_id');
        $roBySatker    = VolumeRo::where('tahun', $tahun)->get()->keyBy('satker_id');
        $kompBySatker  = KomposisiAkun::where('tahun', $tahun)->get()->groupBy('satker_id');

        $perbandinganSatker = $allSatkerRows->map(function ($sk) use ($smartBySatker, $ikpaBySatker, $roBySatker, $kompBySatker) {
            $sm   = (float) ($smartBySatker->get($sk->id)?->skor_total ?? 0);
            $ik   = (float) ($ikpaBySatker->get($sk->id)?->skor_total ?? 0);
            $ro   = (float) ($roBySatker->get($sk->id)?->persentase ?? 0);
            $rows = $kompBySatker->get($sk->id, collect());
            $pagu = (int) $rows->sum('alokasi');
            $real = (int) $rows->sum('realisasi');
            $serap = $pagu > 0 ? round(($real / $pagu) * 100, 2) : 0.0;
            $avg  = round(($sm + $ik) / 2, 2);

            return [
                'kode_satker'  => $sk->kode_satker,
                'nama_satker'  => $sk->nama_satker,
                'smart'        => $sm,
                'ikpa'         => $ik,
                'volume_ro'    => $ro,
                'pagu'         => $pagu,
                'realisasi'    => $real,
                'persen_serap' => $serap,
                'rata_rata'    => $avg,
            ];
        })->sortByDesc('rata_rata')->values()->all();

        $availableYears = collect([
            NilaiSmart::where('satker_id', $satkerId)->pluck('tahun'),
            KomposisiAkun::where('satker_id', $satkerId)->pluck('tahun'),
            PaguRealisasiTahunan::where('satker_id', $satkerId)->pluck('tahun'),
            collect([(int) $satker->tahun_aktif]),
        ])->flatten()->map(fn ($y) => (int) $y)->unique()->sortDesc()->values()->all();

        $availableMonths = NilaiIkpa::where('satker_id', $satkerId)
            ->where('tahun', $tahun)
            ->distinct()
            ->pluck('bulan')
            ->values()
            ->all();

        if (empty($availableMonths)) {
            $availableMonths = [$bulan];
        }

        $totalPersenSerap = $totalAlokasi > 0 ? round(($totalRealisasi / $totalAlokasi) * 100, 2) : 0.0;

        return response()->json([
            'status' => 'success',
            'meta'   => [
                'satker'           => $satker->only(['id', 'kode_satker', 'nama_satker', 'kementerian', 'tahun_aktif']),
                'tahun'            => $tahun,
                'bulan'            => $bulan,
                'available_satker' => $allSatker,
                'available_years'  => $availableYears,
                'available_months' => $availableMonths,
            ],
            'data' => [
                'smart' => [
                    'skor_total' => $smartHeader ? (float) $smartHeader->skor_total : 0.0,
                    'predikat'   => $smartHeader ? $smartHeader->predikat : '-',
                    'indikator'  => $smartIndikator,
                ],
                'ikpa' => [
                    'bulan'      => $ikpaHeader ? $ikpaHeader->bulan : $bulan,
                    'skor_total' => $ikpaHeader ? (float) $ikpaHeader->skor_total : 0.0,
                    'indikator'  => $ikpaIndikator,
                ],
                'pagu_realisasi_tahunan' => $paguTahunan,
                'penyerapan_bulanan'     => $penyerapanBulanan,
                'volume_ro'              => $volumeRo,
                'komposisi_akun'         => $komposisi,
                'komposisi_total'        => [
                    'alokasi'    => $totalAlokasi,
                    'realisasi'  => $totalRealisasi,
                    'persentase' => $totalPersenSerap,
                ],
                'partisipasi_satker'   => $partisipasi,
                'perbandingan_satker'  => $perbandinganSatker,
            ],
        ]);
    }
}
