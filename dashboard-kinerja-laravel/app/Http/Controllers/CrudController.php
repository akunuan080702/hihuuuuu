<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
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
use App\Models\User;
use App\Models\VolumeRo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CrudController extends Controller
{
    public function index(Request $request): View
    {
        $satkers = SatuanKerja::orderBy('id')->get();
        $activeSatkerId = (int) $request->query('satker_id', $satkers->first()?->id ?? 1);
        $activeSatker   = $satkers->firstWhere('id', $activeSatkerId) ?? $satkers->first();
        $activeTahun    = (int) $request->query('tahun', $activeSatker?->tahun_aktif ?? 2025);
        $activeBulan    = trim((string) $request->query('bulan', 'Desember')) ?: 'Desember';
        $activeTab      = trim((string) $request->query('tab', 'satker')) ?: 'satker';

        $sid = $activeSatker?->id ?? 0;

        $smartHeader = NilaiSmart::where('satker_id', $sid)->where('tahun', $activeTahun)->first();
        $smartIndikators = SmartIndikator::where('satker_id', $sid)->where('tahun', $activeTahun)->orderBy('urutan')->get();

        $ikpaHeader = NilaiIkpa::where('satker_id', $sid)->where('tahun', $activeTahun)->where('bulan', $activeBulan)->first();
        $ikpaIndikators = IkpaIndikator::where('satker_id', $sid)->where('tahun', $activeTahun)->where('bulan', $activeBulan)->orderBy('urutan')->get();

        $paguRows = PaguRealisasiTahunan::where('satker_id', $sid)->orderBy('tahun')->get();
        $penyerapanRows = PenyerapanBulanan::where('satker_id', $sid)->where('tahun', $activeTahun)->orderBy('bulan_ke')->get();
        $volumeRo = VolumeRo::where('satker_id', $sid)->where('tahun', $activeTahun)->first();
        $komposisiRows = KomposisiAkun::where('satker_id', $sid)->where('tahun', $activeTahun)->orderBy('urutan')->get();

        $partisipasiRows = PartisipasiSatker::with('satker')
            ->where('tahun', $activeTahun)
            ->orderBy('id')
            ->get();

        $users = User::orderBy('id')->get();
        $bankNasabahRows = BankSampahNasabah::withCount('setoran')
            ->withSum('setoran as total_kg', 'berat_kg')
            ->withSum('setoran as total_rp', 'nilai_rp')
            ->orderBy('no_buku')
            ->get();
        $bankSetoranRows = BankSampahSetoran::with('nasabah')
            ->orderByDesc('tanggal_setor')
            ->orderByDesc('id')
            ->get();
        $auditLogs = AuditLog::orderByDesc('id')->limit(100)->get();
        $pdfSignature = $this->readPdfSignature();
        $infraRows = InfrastrukturTitik::orderBy('id')->get();
        $profilGedung = DashboardController::readProfilGedung();
        $bankTarif = DashboardController::readBankTarif();

        return view('crud.index', compact(
            'satkers', 'activeSatker', 'activeTahun', 'activeBulan', 'activeTab',
            'smartHeader', 'smartIndikators', 'ikpaHeader', 'ikpaIndikators',
            'paguRows', 'penyerapanRows', 'volumeRo', 'komposisiRows',
            'partisipasiRows', 'bankNasabahRows', 'bankSetoranRows', 'users', 'auditLogs', 'pdfSignature',
            'infraRows', 'profilGedung', 'bankTarif'
        ));
    }

    // ==================== 1. SATUAN KERJA CRUD ====================

    public function storeSatker(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_satker' => ['required', 'string', 'max:20', 'unique:satuan_kerja,kode_satker'],
            'nama_satker' => ['required', 'string', 'max:150'],
            'kementerian' => ['required', 'string', 'max:150'],
            'tahun_aktif' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $satker = SatuanKerja::create($data);
        $this->recordAudit($request, 'CREATE', 'satuan_kerja', $satker->kode_satker, $satker->tahun_aktif, 'Menambah Satker ' . $satker->nama_satker);

        return $this->backWithTab($request, 'satker', 'Satuan Kerja berhasil ditambahkan.', $satker->id);
    }

    public function updateSatker(Request $request, SatuanKerja $satker): RedirectResponse
    {
        $data = $request->validate([
            'kode_satker' => ['required', 'string', 'max:20', Rule::unique('satuan_kerja', 'kode_satker')->ignore($satker->id)],
            'nama_satker' => ['required', 'string', 'max:150'],
            'kementerian' => ['required', 'string', 'max:150'],
            'tahun_aktif' => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $satker->update($data);
        $this->recordAudit($request, 'UPDATE', 'satuan_kerja', $satker->kode_satker, $satker->tahun_aktif, 'Memperbarui Satker ' . $satker->nama_satker);

        return $this->backWithTab($request, 'satker', 'Data Satuan Kerja berhasil diperbarui.', $satker->id);
    }

    public function destroySatker(Request $request, SatuanKerja $satker): RedirectResponse
    {
        if (SatuanKerja::count() <= 1) {
            return $this->backWithTab($request, 'satker', null)->with('error', 'Minimal harus ada 1 Satuan Kerja aktif.');
        }

        $kode = $satker->kode_satker;
        $nama = $satker->nama_satker;
        $satker->delete();
        $this->recordAudit($request, 'DELETE', 'satuan_kerja', $kode, null, 'Menghapus Satker ' . $nama);

        return $this->backWithTab($request, 'satker', 'Satuan Kerja berhasil dihapus.');
    }

    // ==================== 2. NILAI SMART CRUD ====================

    public function saveSmartHeader(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'  => ['required', 'exists:satuan_kerja,id'],
            'tahun'      => ['required', 'integer', 'min:2000', 'max:2100'],
            'skor_total' => ['required', 'numeric', 'min:0', 'max:200'],
            'predikat'   => ['required', 'string', 'max:50'],
        ]);

        NilaiSmart::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun']],
            ['skor_total' => $data['skor_total'], 'predikat' => $data['predikat']]
        );

        $this->recordAudit($request, 'UPSERT', 'nilai_smart', '', (int) $data['tahun'], 'Menyimpan header Nilai SMART');

        return $this->backWithTab($request, 'smart', 'Header Nilai SMART berhasil disimpan.');
    }

    public function storeSmartIndikator(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'      => ['required', 'exists:satuan_kerja,id'],
            'tahun'          => ['required', 'integer', 'min:2000', 'max:2100'],
            'nama_indikator' => ['required', 'string', 'max:80'],
            'nilai'          => ['required', 'numeric', 'min:0', 'max:200'],
            'warna'          => ['nullable', 'string', 'max:20'],
            'urutan'         => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $data['warna'] = $data['warna'] ?: '#2563eb';

        SmartIndikator::create($data);
        $this->recordAudit($request, 'CREATE', 'smart_indikator', '', (int) $data['tahun'], 'Menambah indikator SMART: ' . $data['nama_indikator']);

        return $this->backWithTab($request, 'smart', 'Indikator SMART berhasil ditambahkan.');
    }

    public function updateSmartIndikator(Request $request, SmartIndikator $smartIndikator): RedirectResponse
    {
        $data = $request->validate([
            'nama_indikator' => ['required', 'string', 'max:80'],
            'nilai'          => ['required', 'numeric', 'min:0', 'max:200'],
            'warna'          => ['nullable', 'string', 'max:20'],
            'urutan'         => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $smartIndikator->update($data);
        $this->recordAudit($request, 'UPDATE', 'smart_indikator', '', (int) $smartIndikator->tahun, 'Mengubah indikator SMART: ' . $smartIndikator->nama_indikator);

        return $this->backWithTab($request, 'smart', 'Indikator SMART berhasil diperbarui.');
    }

    public function destroySmartIndikator(Request $request, SmartIndikator $smartIndikator): RedirectResponse
    {
        $nama = $smartIndikator->nama_indikator;
        $tahun = (int) $smartIndikator->tahun;
        $smartIndikator->delete();
        $this->recordAudit($request, 'DELETE', 'smart_indikator', '', $tahun, 'Menghapus indikator SMART: ' . $nama);

        return $this->backWithTab($request, 'smart', 'Indikator SMART berhasil dihapus.');
    }

    // ==================== 3. NILAI IKPA CRUD ====================

    public function saveIkpaHeader(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'  => ['required', 'exists:satuan_kerja,id'],
            'tahun'      => ['required', 'integer', 'min:2000', 'max:2100'],
            'bulan'      => ['required', 'string', 'max:20'],
            'skor_total' => ['required', 'numeric', 'min:0', 'max:200'],
        ]);

        NilaiIkpa::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun'], 'bulan' => $data['bulan']],
            ['skor_total' => $data['skor_total']]
        );

        $this->recordAudit($request, 'UPSERT', 'nilai_ikpa', '', (int) $data['tahun'], 'Menyimpan header Nilai IKPA ' . $data['bulan']);

        return $this->backWithTab($request, 'ikpa', 'Header Nilai IKPA berhasil disimpan.');
    }

    public function storeIkpaIndikator(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'      => ['required', 'exists:satuan_kerja,id'],
            'tahun'          => ['required', 'integer', 'min:2000', 'max:2100'],
            'bulan'          => ['required', 'string', 'max:20'],
            'nama_indikator' => ['required', 'string', 'max:100'],
            'nilai'          => ['required', 'numeric', 'min:0', 'max:200'],
            'urutan'         => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        IkpaIndikator::create($data);
        $this->recordAudit($request, 'CREATE', 'ikpa_indikator', '', (int) $data['tahun'], 'Menambah indikator IKPA: ' . $data['nama_indikator']);

        return $this->backWithTab($request, 'ikpa', 'Indikator IKPA berhasil ditambahkan.');
    }

    public function updateIkpaIndikator(Request $request, IkpaIndikator $ikpaIndikator): RedirectResponse
    {
        $data = $request->validate([
            'nama_indikator' => ['required', 'string', 'max:100'],
            'nilai'          => ['required', 'numeric', 'min:0', 'max:200'],
            'urutan'         => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $ikpaIndikator->update($data);
        $this->recordAudit($request, 'UPDATE', 'ikpa_indikator', '', (int) $ikpaIndikator->tahun, 'Mengubah indikator IKPA: ' . $ikpaIndikator->nama_indikator);

        return $this->backWithTab($request, 'ikpa', 'Indikator IKPA berhasil diperbarui.');
    }

    public function destroyIkpaIndikator(Request $request, IkpaIndikator $ikpaIndikator): RedirectResponse
    {
        $nama = $ikpaIndikator->nama_indikator;
        $tahun = (int) $ikpaIndikator->tahun;
        $ikpaIndikator->delete();
        $this->recordAudit($request, 'DELETE', 'ikpa_indikator', '', $tahun, 'Menghapus indikator IKPA: ' . $nama);

        return $this->backWithTab($request, 'ikpa', 'Indikator IKPA berhasil dihapus.');
    }

    // ==================== 4. PAGU & PENYERAPAN CRUD ====================

    public function storePagu(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'        => ['required', 'exists:satuan_kerja,id'],
            'tahun_data'       => ['required', 'integer', 'min:2000', 'max:2100'],
            'pagu_miliar'      => ['required', 'numeric', 'min:0'],
            'realisasi_miliar' => ['required', 'numeric', 'min:0'],
        ]);

        PaguRealisasiTahunan::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun_data']],
            ['pagu_miliar' => $data['pagu_miliar'], 'realisasi_miliar' => $data['realisasi_miliar']]
        );

        $this->recordAudit($request, 'UPSERT', 'pagu_realisasi', '', (int) $data['tahun_data'], 'Menyimpan Pagu & Realisasi tahun ' . $data['tahun_data']);

        return $this->backWithTab($request, 'anggaran', 'Data Pagu & Realisasi tahunan berhasil disimpan.');
    }

    public function updatePagu(Request $request, PaguRealisasiTahunan $pagu): RedirectResponse
    {
        $data = $request->validate([
            'tahun_data'       => ['required', 'integer', 'min:2000', 'max:2100'],
            'pagu_miliar'      => ['required', 'numeric', 'min:0'],
            'realisasi_miliar' => ['required', 'numeric', 'min:0'],
        ]);

        $pagu->update([
            'tahun'            => $data['tahun_data'],
            'pagu_miliar'      => $data['pagu_miliar'],
            'realisasi_miliar' => $data['realisasi_miliar'],
        ]);

        $this->recordAudit($request, 'UPDATE', 'pagu_realisasi', '', (int) $pagu->tahun, 'Mengubah Pagu tahun ' . $pagu->tahun);

        return $this->backWithTab($request, 'anggaran', 'Data Pagu & Realisasi berhasil diperbarui.');
    }

    public function destroyPagu(Request $request, PaguRealisasiTahunan $pagu): RedirectResponse
    {
        $tahun = (int) $pagu->tahun;
        $pagu->delete();
        $this->recordAudit($request, 'DELETE', 'pagu_realisasi', '', $tahun, 'Menghapus Pagu tahun ' . $tahun);

        return $this->backWithTab($request, 'anggaran', 'Data Pagu & Realisasi berhasil dihapus.');
    }

    public function storePenyerapan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'              => ['required', 'exists:satuan_kerja,id'],
            'tahun'                  => ['required', 'integer', 'min:2000', 'max:2100'],
            'bulan_ke'               => ['required', 'integer', 'min:1', 'max:12'],
            'nama_bulan'             => ['required', 'string', 'max:20'],
            'rencana_awal_triliun'   => ['required', 'numeric', 'min:0'],
            'realisasi_triliun'      => ['required', 'numeric', 'min:0'],
            'rencana_revisi_triliun' => ['required', 'numeric', 'min:0'],
        ]);

        PenyerapanBulanan::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun'], 'bulan_ke' => $data['bulan_ke']],
            [
                'nama_bulan'             => $data['nama_bulan'],
                'rencana_awal_triliun'   => $data['rencana_awal_triliun'],
                'realisasi_triliun'      => $data['realisasi_triliun'],
                'rencana_revisi_triliun' => $data['rencana_revisi_triliun'],
            ]
        );

        $this->recordAudit($request, 'UPSERT', 'penyerapan_bulanan', '', (int) $data['tahun'], 'Menyimpan Penyerapan ' . $data['nama_bulan']);

        return $this->backWithTab($request, 'anggaran', 'Data Penyerapan Bulanan berhasil disimpan.');
    }

    public function updatePenyerapan(Request $request, PenyerapanBulanan $penyerapan): RedirectResponse
    {
        $data = $request->validate([
            'bulan_ke'               => ['required', 'integer', 'min:1', 'max:12'],
            'nama_bulan'             => ['required', 'string', 'max:20'],
            'rencana_awal_triliun'   => ['required', 'numeric', 'min:0'],
            'realisasi_triliun'      => ['required', 'numeric', 'min:0'],
            'rencana_revisi_triliun' => ['required', 'numeric', 'min:0'],
        ]);

        $penyerapan->update($data);
        $this->recordAudit($request, 'UPDATE', 'penyerapan_bulanan', '', (int) $penyerapan->tahun, 'Mengubah Penyerapan ' . $penyerapan->nama_bulan);

        return $this->backWithTab($request, 'anggaran', 'Data Penyerapan Bulanan berhasil diperbarui.');
    }

    public function destroyPenyerapan(Request $request, PenyerapanBulanan $penyerapan): RedirectResponse
    {
        $nama = $penyerapan->nama_bulan;
        $tahun = (int) $penyerapan->tahun;
        $penyerapan->delete();
        $this->recordAudit($request, 'DELETE', 'penyerapan_bulanan', '', $tahun, 'Menghapus Penyerapan ' . $nama);

        return $this->backWithTab($request, 'anggaran', 'Data Penyerapan Bulanan berhasil dihapus.');
    }

    // ==================== 5. KOMPOSISI AKUN & VOLUME RO CRUD ====================

    public function saveVolumeRo(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id'  => ['required', 'exists:satuan_kerja,id'],
            'tahun'      => ['required', 'integer', 'min:2000', 'max:2100'],
            'persentase' => ['required', 'numeric', 'min:0', 'max:300'],
            'keterangan' => ['required', 'string', 'max:120'],
        ]);

        VolumeRo::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun']],
            ['persentase' => $data['persentase'], 'keterangan' => $data['keterangan']]
        );

        $this->recordAudit($request, 'UPSERT', 'volume_ro', '', (int) $data['tahun'], 'Menyimpan Volume RO ' . $data['persentase'] . '%');

        return $this->backWithTab($request, 'komposisi', 'Persentase Volume RO berhasil disimpan.');
    }

    public function storeKomposisi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id' => ['required', 'exists:satuan_kerja,id'],
            'tahun'     => ['required', 'integer', 'min:2000', 'max:2100'],
            'kode_akun' => ['required', 'string', 'max:10'],
            'nama_akun' => ['required', 'string', 'max:100'],
            'alokasi'   => ['required', 'integer', 'min:0'],
            'realisasi' => ['required', 'integer', 'min:0'],
            'warna'     => ['nullable', 'string', 'max:20'],
            'urutan'    => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $data['warna'] = $data['warna'] ?: '#2563eb';

        KomposisiAkun::create($data);
        $this->recordAudit($request, 'CREATE', 'komposisi_akun', '', (int) $data['tahun'], 'Menambah akun ' . $data['nama_akun']);

        return $this->backWithTab($request, 'komposisi', 'Komposisi Akun berhasil ditambahkan.');
    }

    public function updateKomposisi(Request $request, KomposisiAkun $komposisi): RedirectResponse
    {
        $data = $request->validate([
            'kode_akun' => ['required', 'string', 'max:10'],
            'nama_akun' => ['required', 'string', 'max:100'],
            'alokasi'   => ['required', 'integer', 'min:0'],
            'realisasi' => ['required', 'integer', 'min:0'],
            'warna'     => ['nullable', 'string', 'max:20'],
            'urutan'    => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $komposisi->update($data);
        $this->recordAudit($request, 'UPDATE', 'komposisi_akun', '', (int) $komposisi->tahun, 'Mengubah akun ' . $komposisi->nama_akun);

        return $this->backWithTab($request, 'komposisi', 'Komposisi Akun berhasil diperbarui.');
    }

    public function destroyKomposisi(Request $request, KomposisiAkun $komposisi): RedirectResponse
    {
        $nama = $komposisi->nama_akun;
        $tahun = (int) $komposisi->tahun;
        $komposisi->delete();
        $this->recordAudit($request, 'DELETE', 'komposisi_akun', '', $tahun, 'Menghapus akun ' . $nama);

        return $this->backWithTab($request, 'komposisi', 'Komposisi Akun berhasil dihapus.');
    }

    // ==================== 6. PARTISIPASI SATKER CRUD ====================

    public function savePartisipasi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'satker_id' => ['required', 'exists:satuan_kerja,id'],
            'tahun'     => ['required', 'integer', 'min:2000', 'max:2100'],
        ]);

        $months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'ags', 'sep', 'okt', 'nov', 'des'];
        $flags = [];
        foreach ($months as $m) {
            $flags[$m] = $request->boolean($m) ? 1 : 0;
        }

        PartisipasiSatker::updateOrCreate(
            ['satker_id' => $data['satker_id'], 'tahun' => $data['tahun']],
            $flags
        );

        $this->recordAudit($request, 'UPSERT', 'partisipasi_satker', '', (int) $data['tahun'], 'Menyimpan Partisipasi Satker');

        return $this->backWithTab($request, 'partisipasi', 'Data Partisipasi Satker berhasil disimpan.');
    }

    public function destroyPartisipasi(Request $request, PartisipasiSatker $partisipasi): RedirectResponse
    {
        $tahun = (int) $partisipasi->tahun;
        $partisipasi->delete();
        $this->recordAudit($request, 'DELETE', 'partisipasi_satker', '', $tahun, 'Menghapus baris Partisipasi Satker');

        return $this->backWithTab($request, 'partisipasi', 'Data Partisipasi Satker berhasil dihapus.');
    }

    // ==================== 7. USERS CRUD ====================

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username'     => ['required', 'string', 'max:60', 'unique:users,username'],
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'role'         => ['required', Rule::in(['admin', 'petugas', 'viewer'])],
            'password'     => ['required', 'string', 'min:5', 'max:100'],
        ]);

        $user = User::create([
            'username'      => trim($data['username']),
            'nama_lengkap'  => trim($data['nama_lengkap']),
            'role'          => $data['role'],
            'password_hash' => Hash::make($data['password']),
        ]);

        $this->recordAudit($request, 'CREATE', 'users', '', null, 'Menambah user ' . $user->username);

        return $this->backWithTab($request, 'users', 'Akun pengguna berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'role'         => ['required', Rule::in(['admin', 'petugas', 'viewer'])],
            'password'     => ['nullable', 'string', 'min:5', 'max:100'],
        ]);

        $updates = [
            'nama_lengkap' => trim($data['nama_lengkap']),
            'role'         => $data['role'],
        ];
        if (! empty($data['password'])) {
            $updates['password_hash'] = Hash::make($data['password']);
        }

        $user->update($updates);
        $this->recordAudit($request, 'UPDATE', 'users', '', null, 'Memperbarui user ' . $user->username);

        return $this->backWithTab($request, 'users', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return $this->backWithTab($request, 'users', null)->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $uname = $user->username;
        $user->delete();
        $this->recordAudit($request, 'DELETE', 'users', '', null, 'Menghapus user ' . $uname);

        return $this->backWithTab($request, 'users', 'Akun pengguna berhasil dihapus.');
    }

    // ==================== 8. BANK SAMPAH INTERNAL KANTOR BAPPERIDA ====================

    private function bankRedirect(Request $request, string $message, array $extra = []): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(array_merge([
                'status'  => 'success',
                'message' => $message,
            ], $extra));
        }

        if ($request->input('redirect_to') === 'bank-sampah') {
            return redirect()->route('bank-sampah')->with('success', $message);
        }

        return $this->backWithTab($request, 'bank_sampah', $message);
    }

    private function generateUniqueNoBuku(): string
    {
        $seq = BankSampahNasabah::count() + 1;
        do {
            $candidate = 'BS-BAP-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $seq++;
        } while (BankSampahNasabah::where('no_buku', $candidate)->exists());

        return $candidate;
    }

    private function generateUniqueNoTransaksi(): string
    {
        $seq = BankSampahSetoran::count() + 1;
        $yr = date('Y');
        do {
            $candidate = 'STR-' . $yr . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $seq++;
        } while (BankSampahSetoran::where('no_transaksi', $candidate)->exists());

        return $candidate;
    }

    public function storeBankNasabah(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'no_buku'            => ['nullable', 'string', 'max:30', 'unique:bank_sampah_nasabah,no_buku'],
            'nama_pegawai'       => ['required', 'string', 'max:120'],
            'nip'                => ['nullable', 'string', 'max:40'],
            'bidang'             => ['required', 'string', 'max:100'],
            'jabatan'            => ['nullable', 'string', 'max:120'],
            'posisi_bidang'      => ['nullable', 'string', 'max:120'],
            'telepon'            => ['nullable', 'string', 'max:40'],
            'status_keanggotaan' => ['required', Rule::in(['Aktif', 'Cuti/Nonaktif'])],
        ]);

        $data['no_buku'] = trim((string) ($data['no_buku'] ?? '')) ?: $this->generateUniqueNoBuku();
        $data['nip'] = $data['nip'] ?? '';
        $data['jabatan'] = $data['jabatan'] ?? '';
        $data['posisi_bidang'] = $data['posisi_bidang'] ?? '';
        $data['telepon'] = $data['telepon'] ?? '';

        $n = BankSampahNasabah::create($data);
        $this->recordAudit($request, 'CREATE', 'bank_sampah_nasabah', '', null, 'Menambah penyetor internal: ' . $n->nama_pegawai . ' (' . $n->no_buku . ')');

        return $this->bankRedirect($request, 'Identitas penyetor "' . $n->nama_pegawai . '" (' . $n->no_buku . ') berhasil didaftarkan.', ['nasabah' => $n]);
    }

    public function updateBankNasabah(Request $request, BankSampahNasabah $nasabah): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'no_buku'            => ['required', 'string', 'max:30', Rule::unique('bank_sampah_nasabah', 'no_buku')->ignore($nasabah->id)],
            'nama_pegawai'       => ['required', 'string', 'max:120'],
            'nip'                => ['nullable', 'string', 'max:40'],
            'bidang'             => ['required', 'string', 'max:100'],
            'jabatan'            => ['nullable', 'string', 'max:120'],
            'posisi_bidang'      => ['nullable', 'string', 'max:120'],
            'telepon'            => ['nullable', 'string', 'max:40'],
            'status_keanggotaan' => ['required', Rule::in(['Aktif', 'Cuti/Nonaktif'])],
        ]);

        $data['nip'] = $data['nip'] ?? '';
        $data['jabatan'] = $data['jabatan'] ?? '';
        $data['posisi_bidang'] = $data['posisi_bidang'] ?? '';
        $data['telepon'] = $data['telepon'] ?? '';

        $nasabah->update($data);
        $this->recordAudit($request, 'UPDATE', 'bank_sampah_nasabah', '', null, 'Memutakhirkan penyetor: ' . $nasabah->nama_pegawai);

        return $this->bankRedirect($request, 'Data penyetor "' . $nasabah->nama_pegawai . '" berhasil dimutakhirkan.', ['nasabah' => $nasabah]);
    }

    public function destroyBankNasabah(Request $request, BankSampahNasabah $nasabah): RedirectResponse|JsonResponse
    {
        $nama = $nasabah->nama_pegawai;
        $nasabah->delete();
        $this->recordAudit($request, 'DELETE', 'bank_sampah_nasabah', '', null, 'Menghapus penyetor internal: ' . $nama);

        return $this->bankRedirect($request, 'Data penyetor "' . $nama . '" beserta riwayat setorannya telah dihapus.');
    }

    public function storeBankSetoran(Request $request): RedirectResponse|JsonResponse
    {
        $nasabahRaw = (string) $request->input('nasabah_id', '');
        $isNewNasabah = ($nasabahRaw === '__NEW__' || $nasabahRaw === '');

        $rules = [
            'no_transaksi'     => ['nullable', 'string', 'max:40', 'unique:bank_sampah_setoran,no_transaksi'],
            'tanggal_setor'    => ['required', 'date'],
            'jenis_sampah'     => ['required', 'string', 'max:80'],
            'berat_kg'         => ['required', 'numeric', 'min:0.01'],
            'harga_per_kg'     => ['required', 'integer', 'min:0'],
            'nilai_rp_manual'  => ['nullable', 'integer', 'min:0'],
            'petugas_pencatat' => ['nullable', 'string', 'max:100'],
            'status_buku'      => ['required', Rule::in(['Tercatat', 'Tervalidasi', 'Disalurkan'])],
            'keterangan'       => ['nullable', 'string', 'max:255'],
        ];

        if ($isNewNasabah) {
            $rules['nama_pegawai_baru']  = ['required', 'string', 'max:120'];
            $rules['bidang_baru']        = ['required', 'string', 'max:100'];
            $rules['jabatan_baru']       = ['nullable', 'string', 'max:120'];
            $rules['posisi_bidang_baru'] = ['nullable', 'string', 'max:120'];
            $rules['nip_baru']           = ['nullable', 'string', 'max:40'];
            $rules['telepon_baru']       = ['nullable', 'string', 'max:40'];
        } else {
            $rules['nasabah_id'] = ['required', 'exists:bank_sampah_nasabah,id'];
        }

        $data = $request->validate($rules);

        if ($isNewNasabah) {
            $nasabah = $this->findOrCreateNasabahByName(
                (string) $data['nama_pegawai_baru'],
                (string) $data['bidang_baru'],
                (string) ($data['nip_baru'] ?? ''),
                (string) ($data['telepon_baru'] ?? ''),
                (string) ($data['jabatan_baru'] ?? ''),
                (string) ($data['posisi_bidang_baru'] ?? '')
            );
            $nasabahId = (int) $nasabah->id;
        } else {
            $nasabahId = (int) $data['nasabah_id'];
        }

        $manualNilai = $request->input('manual_nilai') === '1' && $request->filled('nilai_rp_manual');
        $nilaiRp = $manualNilai
            ? (int) $data['nilai_rp_manual']
            : (int) round((float) $data['berat_kg'] * (int) $data['harga_per_kg']);

        $payload = [
            'nasabah_id'       => $nasabahId,
            'no_transaksi'     => trim((string) ($data['no_transaksi'] ?? '')) ?: $this->generateUniqueNoTransaksi(),
            'jenis_transaksi'  => 'Setor',
            'tanggal_setor'    => $data['tanggal_setor'],
            'jenis_sampah'     => trim((string) $data['jenis_sampah']),
            'berat_kg'         => (float) $data['berat_kg'],
            'harga_per_kg'     => (int) $data['harga_per_kg'],
            'nilai_rp'         => $nilaiRp,
            'petugas_pencatat' => trim((string) ($data['petugas_pencatat'] ?? '')) ?: 'Tim Bank Sampah BAPPERIDA',
            'status_buku'      => $data['status_buku'],
            'keterangan'       => trim((string) ($data['keterangan'] ?? '')),
        ];

        $st = BankSampahSetoran::create($payload);
        $this->recordAudit($request, 'CREATE', 'bank_sampah_setoran', '', null, 'Mencatat setoran ' . $st->no_transaksi . ' (' . $st->berat_kg . ' kg)');

        return $this->bankRedirect($request, 'Setoran "' . $st->no_transaksi . '" (' . number_format($st->berat_kg, 2, ',', '.') . ' kg) berhasil disimpan online ke database.', ['setoran' => $st->load('nasabah')]);
    }

    public function updateBankSetoran(Request $request, BankSampahSetoran $setoran): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nasabah_id'       => ['required', 'exists:bank_sampah_nasabah,id'],
            'no_transaksi'     => ['required', 'string', 'max:40', Rule::unique('bank_sampah_setoran', 'no_transaksi')->ignore($setoran->id)],
            'tanggal_setor'    => ['required', 'date'],
            'jenis_sampah'     => ['required', 'string', 'max:80'],
            'berat_kg'         => ['required', 'numeric', 'min:0.01'],
            'harga_per_kg'     => ['required', 'integer', 'min:0'],
            'nilai_rp_manual'  => ['nullable', 'integer', 'min:0'],
            'petugas_pencatat' => ['nullable', 'string', 'max:100'],
            'status_buku'      => ['required', Rule::in(['Tercatat', 'Tervalidasi', 'Disalurkan'])],
            'keterangan'       => ['nullable', 'string', 'max:255'],
        ]);

        $manualNilai = $request->input('manual_nilai') === '1' && $request->filled('nilai_rp_manual');
        $data['nilai_rp'] = $manualNilai
            ? (int) $data['nilai_rp_manual']
            : (int) round((float) $data['berat_kg'] * (int) $data['harga_per_kg']);
        unset($data['nilai_rp_manual']);
        $data['petugas_pencatat'] = ($data['petugas_pencatat'] ?? '') ?: 'Tim Bank Sampah BAPPERIDA';
        $data['keterangan'] = $data['keterangan'] ?? '';

        $setoran->update($data);
        $this->recordAudit($request, 'UPDATE', 'bank_sampah_setoran', '', null, 'Memutakhirkan setoran ' . $setoran->no_transaksi);

        return $this->bankRedirect($request, 'Catatan setoran "' . $setoran->no_transaksi . '" berhasil dimutakhirkan.', ['setoran' => $setoran->load('nasabah')]);
    }

    private function findOrCreateNasabahByName(string $nama, string $bidang, string $nip = '', string $telepon = '', string $jabatan = '', string $posisiBidang = ''): BankSampahNasabah
    {
        $namaClean = trim($nama);
        $bidangClean = trim($bidang) ?: 'Bidang INFRASWIL';
        $existing = BankSampahNasabah::where('nama_pegawai', $namaClean)
            ->where('bidang', $bidangClean)
            ->first();

        if ($existing) {
            $updates = [];
            if (trim($jabatan) !== '' && $existing->jabatan === '') {
                $updates['jabatan'] = trim($jabatan);
            }
            if (trim($posisiBidang) !== '' && $existing->posisi_bidang === '') {
                $updates['posisi_bidang'] = trim($posisiBidang);
            }
            if (! empty($updates)) {
                $existing->update($updates);
            }

            return $existing;
        }

        return BankSampahNasabah::create([
            'no_buku'            => $this->generateUniqueNoBuku(),
            'nama_pegawai'       => $namaClean,
            'nip'                => trim($nip),
            'bidang'             => $bidangClean,
            'jabatan'            => trim($jabatan) ?: 'Pegawai / Penyetor BAPPERIDA',
            'posisi_bidang'      => trim($posisiBidang) ?: 'Anggota ' . $bidangClean,
            'telepon'            => trim($telepon),
            'status_keanggotaan' => 'Aktif',
        ]);
    }

    public function destroyBankSetoran(Request $request, BankSampahSetoran $setoran): RedirectResponse|JsonResponse
    {
        $noTrx = $setoran->no_transaksi;
        $setoran->delete();
        $this->recordAudit($request, 'DELETE', 'bank_sampah_setoran', '', null, 'Menghapus catatan setoran ' . $noTrx);

        return $this->bankRedirect($request, 'Catatan setoran "' . $noTrx . '" berhasil dihapus.');
    }

    public function storePublicBankSetoran(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_pegawai'  => ['required', 'string', 'max:120'],
            'bidang'        => ['required', 'string', 'max:100'],
            'jabatan'       => ['nullable', 'string', 'max:120'],
            'posisi_bidang' => ['nullable', 'string', 'max:120'],
            'nip'           => ['nullable', 'string', 'max:40'],
            'telepon'       => ['nullable', 'string', 'max:40'],
            'tanggal_setor' => ['required', 'date'],
            'jenis_sampah'  => ['required', 'string', 'max:80'],
            'berat_kg'      => ['required', 'numeric', 'min:0.01'],
            'harga_per_kg'  => ['required', 'integer', 'min:0'],
            'keterangan'    => ['nullable', 'string', 'max:255'],
        ]);

        $nasabah = $this->findOrCreateNasabahByName(
            $data['nama_pegawai'],
            $data['bidang'],
            (string) ($data['nip'] ?? ''),
            (string) ($data['telepon'] ?? ''),
            (string) ($data['jabatan'] ?? ''),
            (string) ($data['posisi_bidang'] ?? '')
        );

        $berat = (float) $data['berat_kg'];
        $harga = (int) $data['harga_per_kg'];
        $nilaiRp = (int) round($berat * $harga);

        $st = BankSampahSetoran::create([
            'nasabah_id'       => $nasabah->id,
            'no_transaksi'     => $this->generateUniqueNoTransaksi(),
            'tanggal_setor'    => $data['tanggal_setor'],
            'jenis_sampah'     => trim($data['jenis_sampah']),
            'berat_kg'         => $berat,
            'harga_per_kg'     => $harga,
            'nilai_rp'         => $nilaiRp,
            'petugas_pencatat' => 'Form Online Pegawai',
            'status_buku'      => 'Tercatat',
            'keterangan'       => trim((string) ($data['keterangan'] ?? '')),
        ]);

        AuditLog::create([
            'user_id'     => $request->user()?->id,
            'username'    => $request->user()?->username ?? 'online-form',
            'action'      => 'ONLINE_FORM',
            'section'     => 'bank_sampah_setoran',
            'satker_kode' => '',
            'tahun'       => null,
            'detail'      => mb_substr('Form Online ' . $nasabah->nama_pegawai . ' (' . $st->berat_kg . ' kg)', 0, 250),
        ]);

        return redirect()->route('bank-sampah.online')->with('online_receipt', [
            'no_transaksi' => $st->no_transaksi,
            'no_buku'      => $nasabah->no_buku,
            'nama_pegawai' => $nasabah->nama_pegawai,
            'bidang'       => $nasabah->bidang,
            'jenis_sampah' => $st->jenis_sampah,
            'berat_kg'     => $st->berat_kg,
            'nilai_rp'     => $st->nilai_rp,
        ]);
    }

    public function importBankSetoranOnline(Request $request): JsonResponse
    {
        $rows = $request->input('rows', []);
        if (! is_array($rows) || empty($rows)) {
            return response()->json(['status' => 'error', 'message' => 'Data baris setoran kosong.'], 422);
        }

        $imported = 0;
        DB::transaction(function () use ($rows, &$imported): void {
            foreach ($rows as $row) {
                $nama = trim((string) ($row['nama_pegawai'] ?? ''));
                $berat = $this->parseDecimal($row['berat_kg'] ?? 0);
                if ($nama === '' || $berat <= 0) {
                    continue;
                }

                $bidang = trim((string) ($row['bidang'] ?? '')) ?: 'Bidang INFRASWIL';
                $jabatan = trim((string) ($row['jabatan'] ?? ''));
                $posisi = trim((string) ($row['posisi_bidang'] ?? ''));
                $nasabah = $this->findOrCreateNasabahByName($nama, $bidang, '', '', $jabatan, $posisi);
                $harga = $this->parseIntAmount($row['harga_per_kg'] ?? 2500);
                $nilaiRp = $this->parseIntAmount($row['nilai_rp'] ?? 0);
                if ($nilaiRp <= 0) {
                    $nilaiRp = (int) round($berat * $harga);
                }

                $tglRaw = trim((string) ($row['tanggal_setor'] ?? ''));
                $tgl = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglRaw) ? $tglRaw : date('Y-m-d');
                $jenis = trim((string) ($row['jenis_sampah'] ?? '')) ?: 'Sampah Terpilah';
                $statusRaw = trim((string) ($row['status_buku'] ?? 'Tercatat'));
                $status = in_array($statusRaw, ['Tercatat', 'Tervalidasi', 'Disalurkan'], true) ? $statusRaw : 'Tercatat';

                BankSampahSetoran::create([
                    'nasabah_id'       => $nasabah->id,
                    'no_transaksi'     => $this->generateUniqueNoTransaksi(),
                    'tanggal_setor'    => $tgl,
                    'jenis_sampah'     => mb_substr($jenis, 0, 80),
                    'berat_kg'         => $berat,
                    'harga_per_kg'     => $harga,
                    'nilai_rp'         => $nilaiRp,
                    'petugas_pencatat' => trim((string) ($row['petugas_pencatat'] ?? '')) ?: 'Impor Online',
                    'status_buku'      => $status,
                    'keterangan'       => mb_substr(trim((string) ($row['keterangan'] ?? 'Impor Spreadsheet Online')), 0, 255),
                ]);
                $imported++;
            }
        });

        if ($imported === 0) {
            return response()->json(['status' => 'error', 'message' => 'Tidak ada baris valid yang dapat diimpor. Pastikan kolom Nama Penyetor & Berat (kg) terisi.'], 422);
        }

        $this->recordAudit($request, 'IMPORT_ONLINE', 'bank_sampah_setoran', '', null, 'Impor online ' . $imported . ' setoran bank sampah');

        return response()->json([
            'status'  => 'success',
            'message' => 'Berhasil mengimpor ' . $imported . ' transaksi setoran secara online ke database.',
            'count'   => $imported,
        ]);
    }

    public function fetchGoogleSheetCsv(Request $request): JsonResponse
    {
        $url = trim((string) $request->input('sheet_url', ''));
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($scheme !== 'https' || $host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'URL online harus menggunakan alamat HTTPS publik (Google Sheets, CSV online, atau JSON API).',
            ], 422);
        }

        $ips = @gethostbynamel($host);
        if (is_array($ips)) {
            foreach ($ips as $ip) {
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Alamat tujuan tidak diizinkan (jaringan lokal/privat).',
                    ], 422);
                }
            }
        }

        if (in_array($host, ['docs.google.com', 'spreadsheets.google.com'], true)
            && preg_match('#/spreadsheets/d/([a-zA-Z0-9_-]+)#', (string) ($parts['path'] ?? ''), $m)
            && ! str_contains($url, 'output=csv')
            && ! str_contains($url, 'format=csv')) {
            $gid = '0';
            if (preg_match('/gid=(\d+)/', $url, $gm)) {
                $gid = $gm[1];
            }
            $url = 'https://docs.google.com/spreadsheets/d/' . $m[1] . '/export?format=csv&gid=' . $gid;
        }

        try {
            $res = Http::timeout(12)->get($url);
            if (! $res->successful()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Gagal mengambil data online (HTTP ' . $res->status() . '). Pastikan link publik / dapat diakses tanpa login.',
                ], 422);
            }

            $body = trim((string) $res->body());
            if ($body === '' || str_starts_with(ltrim($body), '<!DOCTYPE html') || str_starts_with(ltrim($body), '<html')) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Tautan masih bersifat privat/HTML (meminta login). Pastikan akses link diset publik (Anyone with the link / CSV / JSON).',
                ], 422);
            }

            if (str_starts_with($body, '[') || str_starts_with($body, '{')) {
                $decoded = json_decode($body, true);
                if (is_array($decoded)) {
                    $rows = isset($decoded['data']) && is_array($decoded['data'])
                        ? $decoded['data']
                        : (array_is_list($decoded) ? $decoded : [$decoded]);

                    return response()->json([
                        'status' => 'success',
                        'format' => 'json',
                        'rows'   => array_values(array_filter($rows, 'is_array')),
                    ]);
                }
            }

            return response()->json([
                'status' => 'success',
                'format' => 'csv',
                'csv'    => $body,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tidak dapat menghubungi sumber online tersebut (periksa URL dan koneksi internet).',
            ], 422);
        }
    }

    public function validateBankSetoran(Request $request, BankSampahSetoran $setoran): RedirectResponse|JsonResponse
    {
        $setoran->update(['status_buku' => 'Tervalidasi']);
        $this->recordAudit($request, 'VALIDATE', 'bank_sampah_setoran', '', null, 'Validasi ACC setoran ' . $setoran->no_transaksi);

        return $this->bankRedirect($request, 'Transaksi "' . $setoran->no_transaksi . '" telah divalidasi (ACC).', ['setoran' => $setoran->load('nasabah')]);
    }

    public function tarikSaldoBank(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nasabah_id'       => ['required', 'exists:bank_sampah_nasabah,id'],
            'nominal_rp'       => ['required', 'integer', 'min:500'],
            'tanggal_tarik'    => ['required', 'date'],
            'petugas_pencatat' => ['nullable', 'string', 'max:100'],
            'keterangan'       => ['nullable', 'string', 'max:255'],
        ]);

        $nasabah = BankSampahNasabah::with('setoran')->findOrFail($data['nasabah_id']);
        $masuk = (int) $nasabah->setoran->where('jenis_transaksi', '!=', 'Tarik')->sum('nilai_rp');
        $keluar = (int) $nasabah->setoran->where('jenis_transaksi', 'Tarik')->sum('nilai_rp');
        $saldo = $masuk - $keluar;

        if ((int) $data['nominal_rp'] > $saldo) {
            $msg = 'Saldo tabungan ' . $nasabah->nama_pegawai . ' tidak mencukupi (tersedia Rp ' . number_format($saldo, 0, ',', '.') . ').';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return redirect()->route('bank-sampah')->with('error', $msg);
        }

        $seq = BankSampahSetoran::where('jenis_transaksi', 'Tarik')->count() + 1;
        do {
            $noTrx = 'TRK-' . date('Y') . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
            $seq++;
        } while (BankSampahSetoran::where('no_transaksi', $noTrx)->exists());

        $st = BankSampahSetoran::create([
            'nasabah_id'       => $nasabah->id,
            'no_transaksi'     => $noTrx,
            'jenis_transaksi'  => 'Tarik',
            'tanggal_setor'    => $data['tanggal_tarik'],
            'jenis_sampah'     => 'Penarikan Saldo Tabungan',
            'berat_kg'         => 0,
            'harga_per_kg'     => 0,
            'nilai_rp'         => (int) $data['nominal_rp'],
            'petugas_pencatat' => trim((string) ($data['petugas_pencatat'] ?? '')) ?: ($request->user()?->nama_lengkap ?? 'Petugas Bank Sampah'),
            'status_buku'      => 'Disalurkan',
            'keterangan'       => trim((string) ($data['keterangan'] ?? '')) ?: 'Pencairan saldo tabungan sampah',
        ]);

        $this->recordAudit($request, 'WITHDRAW', 'bank_sampah_setoran', '', null, 'Penarikan saldo ' . $nasabah->nama_pegawai . ' Rp ' . number_format($st->nilai_rp, 0, ',', '.'));

        return $this->bankRedirect($request, 'Penarikan saldo ' . $nasabah->nama_pegawai . ' sebesar Rp ' . number_format($st->nilai_rp, 0, ',', '.') . ' berhasil dicatat (' . $noTrx . ').', ['setoran' => $st->load('nasabah')]);
    }

    public function saveBankTarif(Request $request): RedirectResponse|JsonResponse
    {
        $names = $request->input('jenis_nama', []);
        $prices = $request->input('harga_rp', []);
        $clean = [];
        if (is_array($names)) {
            foreach ($names as $idx => $rawName) {
                $nm = trim((string) $rawName);
                if ($nm !== '') {
                    $clean[$nm] = max(0, (int) ($prices[$idx] ?? 0));
                }
            }
        }
        if (empty($clean)) {
            $msg = 'Minimal harus ada 1 kategori sampah beserta tarif harga.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return $this->backWithTab($request, 'bank_sampah', $msg);
        }

        $path = storage_path('app/bank_sampah_tarif.json');
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->recordAudit($request, 'UPDATE', 'bank_sampah_tarif', '', null, 'Memperbarui ' . count($clean) . ' tarif harga Bank Sampah');

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Daftar tarif harga sampah diperbarui.', 'tarif' => $clean]);
        }
        if ($request->input('redirect_to') === 'bank') {
            return redirect()->route('bank-sampah')->with('success', 'Tarif harga Bank Sampah berhasil diperbarui.');
        }

        return $this->backWithTab($request, 'bank_sampah', 'Tarif harga Bank Sampah berhasil diperbarui.');
    }

    public function storeInfraTitik(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_titik'     => ['required', 'string', 'max:160'],
            'kategori'       => ['required', 'string', 'max:80'],
            'kecamatan'      => ['required', 'string', 'max:80'],
            'latitude'       => ['required', 'numeric', 'between:-90,90'],
            'longitude'      => ['required', 'numeric', 'between:-180,180'],
            'status_proyek'  => ['required', 'string', 'max:60'],
            'opd_pelaksana'  => ['nullable', 'string', 'max:140'],
            'tahun_anggaran' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'pagu_miliar'    => ['nullable', 'numeric', 'min:0'],
            'keterangan'     => ['nullable', 'string', 'max:255'],
        ]);
        $data['keterangan'] = $data['keterangan'] ?? '';
        $data['opd_pelaksana'] = $data['opd_pelaksana'] ?? '';
        $data['tahun_anggaran'] = $data['tahun_anggaran'] ?: null;
        $data['pagu_miliar'] = ($data['pagu_miliar'] !== null && $data['pagu_miliar'] !== '') ? (float) $data['pagu_miliar'] : null;

        $titik = InfrastrukturTitik::create($data);
        $this->recordAudit($request, 'CREATE', 'infrastruktur_titik', '', null, 'Menambah titik peta INFRASWIL: ' . $titik->nama_titik);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Titik infrastruktur "' . $titik->nama_titik . '" disimpan ke peta.', 'titik' => $titik]);
        }
        if ($request->boolean('from_crud')) {
            return $this->backWithTab($request, 'peta_gedung', 'Titik infrastruktur "' . $titik->nama_titik . '" berhasil ditambahkan.');
        }

        return redirect()->route('peta')->with('success', 'Titik infrastruktur "' . $titik->nama_titik . '" berhasil disimpan.');
    }

    public function updateInfraTitik(Request $request, InfrastrukturTitik $titik): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_titik'     => ['required', 'string', 'max:160'],
            'kategori'       => ['required', 'string', 'max:80'],
            'kecamatan'      => ['required', 'string', 'max:80'],
            'latitude'       => ['required', 'numeric', 'between:-90,90'],
            'longitude'      => ['required', 'numeric', 'between:-180,180'],
            'status_proyek'  => ['required', 'string', 'max:60'],
            'opd_pelaksana'  => ['nullable', 'string', 'max:140'],
            'tahun_anggaran' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'pagu_miliar'    => ['nullable', 'numeric', 'min:0'],
            'keterangan'     => ['nullable', 'string', 'max:255'],
        ]);
        $data['keterangan'] = $data['keterangan'] ?? '';
        $data['opd_pelaksana'] = $data['opd_pelaksana'] ?? '';
        $data['tahun_anggaran'] = $data['tahun_anggaran'] ?: null;
        $data['pagu_miliar'] = ($data['pagu_miliar'] !== null && $data['pagu_miliar'] !== '') ? (float) $data['pagu_miliar'] : null;

        $titik->update($data);
        $this->recordAudit($request, 'UPDATE', 'infrastruktur_titik', '', null, 'Mengubah titik peta: ' . $titik->nama_titik);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Titik infrastruktur diperbarui.', 'titik' => $titik]);
        }
        if ($request->boolean('from_crud')) {
            return $this->backWithTab($request, 'peta_gedung', 'Titik infrastruktur "' . $titik->nama_titik . '" diperbarui.');
        }

        return redirect()->route('peta')->with('success', 'Titik infrastruktur "' . $titik->nama_titik . '" diperbarui.');
    }

    public function destroyInfraTitik(Request $request, InfrastrukturTitik $titik): RedirectResponse|JsonResponse
    {
        $nama = $titik->nama_titik;
        $titik->delete();
        $this->recordAudit($request, 'DELETE', 'infrastruktur_titik', '', null, 'Menghapus titik peta: ' . $nama);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Titik "' . $nama . '" dihapus dari peta.']);
        }
        if ($request->boolean('from_crud')) {
            return $this->backWithTab($request, 'peta_gedung', 'Titik "' . $nama . '" dihapus.');
        }

        return redirect()->route('peta')->with('success', 'Titik "' . $nama . '" dihapus.');
    }

    public function saveProfilGedung(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_lembaga'  => ['required', 'string', 'max:180'],
            'deskripsi'     => ['required', 'string', 'max:800'],
            'alamat'        => ['required', 'string', 'max:255'],
            'telepon'       => ['required', 'string', 'max:60'],
            'email'         => ['required', 'string', 'max:120'],
            'website'       => ['required', 'string', 'max:120'],
            'kabid_nama'    => ['required', 'string', 'max:140'],
            'kabid_tugas'   => ['required', 'string', 'max:500'],
            'subbid1_judul' => ['required', 'string', 'max:120'],
            'subbid1_ket'   => ['required', 'string', 'max:400'],
            'subbid2_judul' => ['required', 'string', 'max:120'],
            'subbid2_ket'   => ['required', 'string', 'max:400'],
        ]);

        $path = storage_path('app/profil_gedung.json');
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->recordAudit($request, 'UPDATE', 'profil_gedung', '', null, 'Memperbarui Profil Gedung & Bidang INFRASWIL');

        if ($request->input('redirect_to') === 'gedung') {
            return redirect()->route('gedung')->with('success', 'Profil Gedung BAPPERIDA & Bidang INFRASWIL berhasil diperbarui.');
        }

        return $this->backWithTab($request, 'peta_gedung', 'Profil Gedung BAPPERIDA & Bidang INFRASWIL berhasil diperbarui.');
    }

    public function savePdfSignature(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kota'         => ['required', 'string', 'max:80'],
            'jabatan'      => ['required', 'string', 'max:150'],
            'nama_pejabat' => ['nullable', 'string', 'max:120'],
            'nip'          => ['nullable', 'string', 'max:60'],
        ]);

        $payload = [
            'kota'         => trim($data['kota']),
            'jabatan'      => trim($data['jabatan']),
            'nama_pejabat' => trim((string) ($data['nama_pejabat'] ?? '')),
            'nip'          => trim((string) ($data['nip'] ?? '')),
        ];

        $path = storage_path('app/pdf_signature.json');
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->recordAudit($request, 'UPDATE', 'pdf_signature', '', null, 'Mengatur penandatangan PDF: ' . $payload['jabatan']);

        return $this->backWithTab($request, 'users', 'Pengaturan penandatangan laporan PDF berhasil disimpan.');
    }

    private function readPdfSignature(): array
    {
        $defaults = [
            'kota'         => 'Jombang',
            'jabatan'      => 'Kepala BAPPERIDA Kabupaten Jombang',
            'nama_pejabat' => '',
            'nip'          => '....................................................',
        ];
        $path = storage_path('app/pdf_signature.json');
        if (! is_file($path)) {
            return $defaults;
        }
        $raw = json_decode((string) file_get_contents($path), true);

        return is_array($raw) ? array_merge($defaults, array_filter($raw, fn ($v) => $v !== null)) : $defaults;
    }

    public function backupDatabase(Request $request): Response
    {
        $payload = [
            'exported_at'            => now('Asia/Jakarta')->toIso8601String(),
            'satuan_kerja'           => SatuanKerja::orderBy('id')->get()->toArray(),
            'nilai_smart'            => NilaiSmart::orderBy('id')->get()->toArray(),
            'smart_indikator'        => SmartIndikator::orderBy('id')->get()->toArray(),
            'nilai_ikpa'             => NilaiIkpa::orderBy('id')->get()->toArray(),
            'ikpa_indikator'         => IkpaIndikator::orderBy('id')->get()->toArray(),
            'pagu_realisasi_tahunan' => PaguRealisasiTahunan::orderBy('id')->get()->toArray(),
            'penyerapan_bulanan'     => PenyerapanBulanan::orderBy('id')->get()->toArray(),
            'volume_ro'              => VolumeRo::orderBy('id')->get()->toArray(),
            'komposisi_akun'         => KomposisiAkun::orderBy('id')->get()->toArray(),
            'partisipasi_satker'     => PartisipasiSatker::orderBy('id')->get()->toArray(),
            'bank_sampah_nasabah'    => BankSampahNasabah::orderBy('id')->get()->toArray(),
            'bank_sampah_setoran'    => BankSampahSetoran::orderBy('id')->get()->toArray(),
            'infrastruktur_titik'    => InfrastrukturTitik::orderBy('id')->get()->toArray(),
            'profil_gedung'          => DashboardController::readProfilGedung(),
            'bank_sampah_tarif'      => DashboardController::readBankTarif(),
            'users'                  => User::orderBy('id')->get(['id', 'username', 'nama_lengkap', 'role', 'created_at'])->toArray(),
        ];

        $this->recordAudit($request, 'BACKUP', 'database', '', null, 'Mengunduh backup JSON database');
        $fileName = 'Backup_INFRASWIL_BAPPERIDA_' . now('Asia/Jakarta')->format('Ymd_His') . '.json';

        return response(
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            200,
            [
                'Content-Type'        => 'application/json; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]
        );
    }

    // ==================== 8. IMPORT EXCEL (.xlsx / .csv) ====================

    public function importExcel(Request $request): JsonResponse
    {
        $satkerId = (int) $request->input('satker_id', 0);
        $satker   = $satkerId > 0 ? SatuanKerja::find($satkerId) : SatuanKerja::orderBy('id')->first();
        if (! $satker) {
            return response()->json(['status' => 'error', 'message' => 'Satuan kerja tidak ditemukan.'], 404);
        }

        $tahun   = max(2000, (int) $request->input('tahun', $satker->tahun_aktif));
        $bulan   = trim((string) $request->input('bulan', 'Desember')) ?: 'Desember';
        $payload = $request->input('data', []);
        if (! is_array($payload) || empty($payload)) {
            return response()->json(['status' => 'error', 'message' => 'Payload data Excel kosong.'], 422);
        }

        $updated = [];

        DB::transaction(function () use ($satker, &$tahun, $bulan, $payload, &$updated): void {
            if (! empty($payload['satker']) && is_array($payload['satker'])) {
                $s = $payload['satker'];
                $kode = trim((string) ($s['kode_satker'] ?? ''));
                $nama = trim((string) ($s['nama_satker'] ?? ''));
                $kemen = trim((string) ($s['kementerian'] ?? 'PEMERINTAH KABUPATEN JOMBANG'));
                $tahunAktif = max(2000, (int) ($s['tahun_aktif'] ?? $tahun));
                if ($kode !== '' && $nama !== '') {
                    $satker->update([
                        'kode_satker' => $kode,
                        'nama_satker' => $nama,
                        'kementerian' => $kemen !== '' ? $kemen : 'PEMERINTAH KABUPATEN JOMBANG',
                        'tahun_aktif' => $tahunAktif,
                    ]);
                    $tahun = $tahunAktif;
                    $updated[] = 'Identitas Satker';
                }
            }

            if (! empty($payload['smart']) && is_array($payload['smart'])) {
                $sm = $payload['smart'];
                $smartIndRows = is_array($sm['indikator'] ?? null) ? array_values($sm['indikator']) : [];
                $smartSkor = $this->parseDecimal($sm['skor_total'] ?? 0);
                if ($smartSkor <= 0 && ! empty($smartIndRows)) {
                    $vals = array_values(array_filter(array_map(fn ($r) => $this->parseDecimal($r['nilai'] ?? 0), $smartIndRows), fn ($v) => $v > 0));
                    if (! empty($vals)) {
                        $smartSkor = round(array_sum($vals) / count($vals), 2);
                    }
                }
                $predikat = trim((string) ($sm['predikat'] ?? ''));
                if ($predikat === '') {
                    $predikat = $smartSkor >= 90 ? 'Sangat Baik' : ($smartSkor >= 80 ? 'Baik' : ($smartSkor >= 60 ? 'Cukup' : 'Kurang'));
                }
                NilaiSmart::updateOrCreate(
                    ['satker_id' => $satker->id, 'tahun' => $tahun],
                    [
                        'skor_total' => $smartSkor,
                        'predikat'   => $predikat,
                    ]
                );
                if (! empty($smartIndRows)) {
                    SmartIndikator::where('satker_id', $satker->id)->where('tahun', $tahun)->delete();
                    $palette = ['#7cb5ec', '#434348', '#90ed7d', '#f7a35c', '#8085e9'];
                    foreach ($smartIndRows as $idx => $row) {
                        $nama = trim((string) ($row['nama_indikator'] ?? ''));
                        if ($nama === '') {
                            continue;
                        }
                        SmartIndikator::create([
                            'satker_id'      => $satker->id,
                            'tahun'          => $tahun,
                            'urutan'         => $idx + 1,
                            'nama_indikator' => $nama,
                            'nilai'          => $this->parseDecimal($row['nilai'] ?? 0),
                            'warna'          => trim((string) ($row['warna'] ?? '')) ?: $palette[$idx % count($palette)],
                        ]);
                    }
                }
                $updated[] = 'Nilai SMART';
            }

            if (! empty($payload['ikpa']) && is_array($payload['ikpa'])) {
                $ik = $payload['ikpa'];
                $bln = trim((string) ($ik['bulan'] ?? $bulan)) ?: $bulan;
                $ikpaIndRows = is_array($ik['indikator'] ?? null) ? array_values($ik['indikator']) : [];
                $ikpaSkor = $this->parseDecimal($ik['skor_total'] ?? 0);
                if ($ikpaSkor <= 0 && ! empty($ikpaIndRows)) {
                    $vals = array_values(array_filter(array_map(fn ($r) => $this->parseDecimal($r['nilai'] ?? 0), $ikpaIndRows), fn ($v) => $v > 0));
                    if (! empty($vals)) {
                        $ikpaSkor = round(array_sum($vals) / count($vals), 2);
                    }
                }
                NilaiIkpa::updateOrCreate(
                    ['satker_id' => $satker->id, 'tahun' => $tahun, 'bulan' => $bln],
                    ['skor_total' => $ikpaSkor]
                );
                if (! empty($ikpaIndRows)) {
                    IkpaIndikator::where('satker_id', $satker->id)->where('tahun', $tahun)->where('bulan', $bln)->delete();
                    foreach ($ikpaIndRows as $idx => $row) {
                        $nama = trim((string) ($row['nama_indikator'] ?? ''));
                        if ($nama === '') {
                            continue;
                        }
                        IkpaIndikator::create([
                            'satker_id'      => $satker->id,
                            'tahun'          => $tahun,
                            'bulan'          => $bln,
                            'urutan'         => $idx + 1,
                            'nama_indikator' => $nama,
                            'nilai'          => $this->parseDecimal($row['nilai'] ?? 0),
                        ]);
                    }
                }
                $updated[] = 'Nilai IKPA';
            }

            if (! empty($payload['pagu_realisasi_tahunan']) && is_array($payload['pagu_realisasi_tahunan'])) {
                foreach ($payload['pagu_realisasi_tahunan'] as $row) {
                    $yr = (int) ($row['tahun'] ?? 0);
                    if ($yr < 2000 || $yr > 2100) {
                        continue;
                    }
                    PaguRealisasiTahunan::updateOrCreate(
                        ['satker_id' => $satker->id, 'tahun' => $yr],
                        [
                            'pagu_miliar'      => $this->parseDecimal($row['pagu_miliar'] ?? 0),
                            'realisasi_miliar' => $this->parseDecimal($row['realisasi_miliar'] ?? 0),
                        ]
                    );
                }
                $updated[] = 'Pagu & Realisasi Tahunan';
            }

            if (! empty($payload['penyerapan_bulanan']) && is_array($payload['penyerapan_bulanan'])) {
                foreach (array_values($payload['penyerapan_bulanan']) as $idx => $row) {
                    $bulanKe = max(1, min(12, (int) ($row['bulan_ke'] ?? ($idx + 1))));
                    $namaBulan = trim((string) ($row['nama_bulan'] ?? ''));
                    if ($namaBulan === '') {
                        continue;
                    }
                    PenyerapanBulanan::updateOrCreate(
                        ['satker_id' => $satker->id, 'tahun' => $tahun, 'bulan_ke' => $bulanKe],
                        [
                            'nama_bulan'             => $namaBulan,
                            'rencana_awal_triliun'   => $this->parseDecimal($row['rencana_awal_triliun'] ?? 0),
                            'realisasi_triliun'      => $this->parseDecimal($row['realisasi_triliun'] ?? 0),
                            'rencana_revisi_triliun' => $this->parseDecimal($row['rencana_revisi_triliun'] ?? 0),
                        ]
                    );
                }
                $updated[] = 'Penyerapan Bulanan';
            }

            if (! empty($payload['volume_ro']) && is_array($payload['volume_ro'])) {
                $vr = $payload['volume_ro'];
                VolumeRo::updateOrCreate(
                    ['satker_id' => $satker->id, 'tahun' => $tahun],
                    [
                        'persentase' => $this->parseDecimal($vr['persentase'] ?? 0),
                        'keterangan' => trim((string) ($vr['keterangan'] ?? 'Realisasi Volume RO / Target Volume RO')) ?: 'Realisasi Volume RO / Target Volume RO',
                    ]
                );
                $updated[] = 'Volume RO';
            }

            if (! empty($payload['komposisi_akun']) && is_array($payload['komposisi_akun'])) {
                KomposisiAkun::where('satker_id', $satker->id)->where('tahun', $tahun)->delete();
                $colors = ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'];
                foreach (array_values($payload['komposisi_akun']) as $idx => $row) {
                    $kode = trim((string) ($row['kode_akun'] ?? ''));
                    $nama = trim((string) ($row['nama_akun'] ?? ''));
                    if ($kode === '' && $nama === '') {
                        continue;
                    }
                    KomposisiAkun::create([
                        'satker_id' => $satker->id,
                        'tahun'     => $tahun,
                        'urutan'    => $idx + 1,
                        'kode_akun' => $kode ?: (string) (50 + $idx),
                        'nama_akun' => $nama ?: $kode,
                        'alokasi'   => $this->parseIntAmount($row['alokasi'] ?? 0),
                        'realisasi' => $this->parseIntAmount($row['realisasi'] ?? 0),
                        'warna'     => trim((string) ($row['warna'] ?? '')) ?: $colors[$idx % count($colors)],
                    ]);
                }
                $updated[] = 'Komposisi Akun';
            }

            if (! empty($payload['partisipasi_satker']) && is_array($payload['partisipasi_satker'])) {
                $months = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'ags', 'sep', 'okt', 'nov', 'des'];
                foreach ($payload['partisipasi_satker'] as $row) {
                    $kode = trim((string) ($row['kode_satker'] ?? ''));
                    if ($kode === '') {
                        continue;
                    }
                    $targetSatker = SatuanKerja::firstOrCreate(
                        ['kode_satker' => $kode],
                        [
                            'nama_satker' => trim((string) ($row['nama_satker'] ?? $kode)) ?: $kode,
                            'kementerian' => 'PEMERINTAH KABUPATEN JOMBANG',
                            'tahun_aktif' => $tahun,
                        ]
                    );
                    $monthVals = [];
                    foreach ($months as $m) {
                        $monthVals[$m] = $this->parseFlag($row[$m] ?? 0);
                    }
                    PartisipasiSatker::updateOrCreate(
                        ['satker_id' => $targetSatker->id, 'tahun' => $tahun],
                        $monthVals
                    );
                }
                $updated[] = 'Partisipasi Satker';
            }
        });

        if (empty($updated)) {
            return response()->json(['status' => 'error', 'message' => 'Tidak ada sheet/data yang cocok untuk diimpor.'], 422);
        }

        $summary = implode(', ', $updated);
        $this->recordAudit($request, 'IMPORT', 'excel', $satker->kode_satker, $tahun, 'Impor Excel: ' . $summary);

        return response()->json([
            'status'  => 'success',
            'message' => 'Berhasil mengimpor dari Excel: ' . $summary . '.',
        ]);
    }

    // ==================== HELPERS ====================

    private function parseDecimal(mixed $value): float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        $str = str_replace([' ', '%'], '', trim((string) $value));
        if ($str === '') {
            return 0.0;
        }
        if (str_contains($str, '.') && str_contains($str, ',')) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } elseif (str_contains($str, ',')) {
            $str = str_replace(',', '.', $str);
        }

        return is_numeric($str) ? (float) $str : 0.0;
    }

    private function parseIntAmount(mixed $value): int
    {
        if (is_int($value)) {
            return max(0, $value);
        }
        if (is_float($value)) {
            return max(0, (int) round($value));
        }
        $digits = preg_replace('/[^\d]/', '', trim((string) $value));

        return $digits !== '' ? (int) $digits : 0;
    }

    private function parseFlag(mixed $value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        $v = strtolower(trim((string) $value));

        return in_array($v, ['1', 'ya', 'yes', 'true', 'v', 'ok', 'sudah'], true) ? 1 : 0;
    }

    private function backWithTab(Request $request, string $tab, ?string $message = null, ?int $overrideSatkerId = null): RedirectResponse
    {
        $params = [
            'satker_id' => $overrideSatkerId ?? $request->input('satker_id', $request->query('satker_id', 1)),
            'tahun'     => $request->input('tahun', $request->query('tahun', 2025)),
            'bulan'     => $request->input('bulan', $request->query('bulan', 'Desember')),
            'tab'       => $tab,
        ];

        $redirect = redirect()->route('crud.index', $params);

        return $message !== null ? $redirect->with('success', $message) : $redirect;
    }

    private function recordAudit(Request $request, string $action, string $section, string $satkerKode, ?int $tahun, string $detail): void
    {
        $user = $request->user();
        AuditLog::create([
            'user_id'     => $user?->id,
            'username'    => $user?->username ?? 'system',
            'action'      => $action,
            'section'     => $section,
            'satker_kode' => $satkerKode,
            'tahun'       => $tahun,
            'detail'      => mb_substr($detail, 0, 250),
        ]);
    }
}
