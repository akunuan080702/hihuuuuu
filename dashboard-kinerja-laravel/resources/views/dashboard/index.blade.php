@extends('layouts.app', [
    'activePage'  => 'overview',
    'breadcrumb'  => 'Ringkasan Dashboard',
    'heading'     => 'BIDANG INFRASWIL — BAPPERIDA JOMBANG',
    'subtitle'    => 'Sistem Monitoring Kinerja, Anggaran & Spasial Infrastruktur Kewilayahan (Bidang INFRASWIL) Kabupaten Jombang',
    'showFilters' => true,
])

@section('content')
@php
    $ex = $execSummary ?? ['bank_orang' => 0, 'bank_kg' => 0, 'bank_rp' => 0, 'infra_count' => 0, 'unit_count' => 3, 'tahun_aktif' => now()->year];
    $bankKgFmt = number_format((float) $ex['bank_kg'], 2, ',', '.');
    $bankRpFmt = number_format((int) $ex['bank_rp'], 0, ',', '.');
@endphp

<!-- Pita Informasi Eksekutif Berjalan -->
<section class="exec-ticker-bar mb-3 no-print" aria-label="Ringkasan Informasi Terkini">
    <span class="exec-ticker-badge"><i class="bi bi-broadcast"></i>Info Live</span>
    <div class="exec-ticker-viewport">
        <div class="exec-ticker-track">
            @for ($dup = 0; $dup < 2; $dup++)
                <span class="exec-ticker-item">
                    <i class="bi bi-recycle text-success"></i>
                    <span>Bank Sampah BAPPERIDA:</span>
                    <strong><span class="js-exec-bank-kg">{{ $bankKgFmt }} kg</span> Terpilah (<span class="js-exec-bank-orang">{{ $ex['bank_orang'] }}</span> Penyetor)</strong>
                </span>
                <span class="exec-ticker-item">
                    <i class="bi bi-wallet2 text-warning"></i>
                    <span>Saldo Buku Tabungan:</span>
                    <strong class="js-exec-bank-rp">Rp {{ $bankRpFmt }}</strong>
                </span>
                <span class="exec-ticker-item">
                    <i class="bi bi-geo-alt-fill text-info"></i>
                    <span>Peta GIS INFRASWIL:</span>
                    <strong>21 Kecamatan &bull; <span class="js-exec-infra-count">{{ $ex['infra_count'] }}</span> Simpul Infrastruktur</strong>
                </span>
                <span class="exec-ticker-item">
                    <i class="bi bi-buildings text-primary"></i>
                    <span>Unit Terpantau:</span>
                    <strong><span class="js-exec-unit-count">{{ $ex['unit_count'] }}</span> Unit INFRASWIL (TA <span class="js-exec-tahun">{{ $ex['tahun_aktif'] ?? now()->year }}</span>)</strong>
                </span>
                <span class="exec-ticker-item">
                    <i class="bi bi-building-check text-success"></i>
                    <span>Kantor:</span>
                    <strong>BAPPERIDA Kab. Jombang &bull; Jl. KH. Wahid Hasyim No. 141</strong>
                </span>
            @endfor
        </div>
    </div>
</section>

<!-- Top KPI Summary Strip -->
<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('smart-ikpa') }}" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div class="flex-grow-1">
                    <div class="kpi-strip-label">Nilai SMART</div>
                    <div id="stripSmartVal" class="kpi-strip-value">--</div>
                    <div id="stripSmartSub" class="kpi-strip-sub">Predikat: -</div>
                    <div class="kpi-progress"><div id="barSmart" class="kpi-progress-bar bg-primary" style="width: 0%;"></div></div>
                </div>
                <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-award-fill"></i></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('smart-ikpa') }}" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div class="flex-grow-1">
                    <div class="kpi-strip-label">Nilai IKPA</div>
                    <div id="stripIkpaVal" class="kpi-strip-value">--</div>
                    <div id="stripIkpaSub" class="kpi-strip-sub">Periode: -</div>
                    <div class="kpi-progress"><div id="barIkpa" class="kpi-progress-bar bg-info" style="width: 0%;"></div></div>
                </div>
                <div class="kpi-icon-box kpi-icon-indigo"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('anggaran') }}" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div class="flex-grow-1">
                    <div class="kpi-strip-label">Realisasi Anggaran</div>
                    <div id="stripRealisasiVal" class="kpi-strip-value">--</div>
                    <div id="stripRealisasiSub" class="kpi-strip-sub">Dari Pagu: -</div>
                    <div class="kpi-progress"><div id="barRealisasi" class="kpi-progress-bar bg-success" style="width: 0%;"></div></div>
                </div>
                <div class="kpi-icon-box kpi-icon-emerald"><i class="bi bi-cash-stack"></i></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('komposisi') }}" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div class="flex-grow-1">
                    <div class="kpi-strip-label">Volume RO</div>
                    <div id="stripVolumeRoVal" class="kpi-strip-value">--</div>
                    <div class="kpi-strip-sub">Realisasi / Target RO</div>
                    <div class="kpi-progress"><div id="barVolumeRo" class="kpi-progress-bar bg-warning" style="width: 0%;"></div></div>
                </div>
                <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-speedometer"></i></div>
            </div>
        </a>
    </div>
</section>

<!-- Pintasan Modul Utama Bidang INFRASWIL -->
<section class="row g-3 mb-3 no-print">
    <div class="col-12 col-lg-4">
        <a href="{{ route('bank-sampah') }}" class="spotlight-nav-card h-100" style="border-left: 4px solid #10b981;">
            <div class="spotlight-icon-tile">
                <i class="bi bi-recycle"></i>
            </div>
            <div class="min-width-0">
                <div class="kpi-strip-label text-success fw-bold mb-1">Bank Sampah Kantor BAPPERIDA</div>
                <div class="fw-bold small lh-sm" style="color: var(--text-main);">Tabungan Sampah Pegawai, Validasi &amp; Setor Online</div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    <span class="badge bg-success-subtle text-success rounded-pill"><span class="js-exec-bank-kg">{{ $bankKgFmt }} kg</span></span>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><span class="js-exec-bank-rp">Rp {{ $bankRpFmt }}</span></span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill"><span class="js-exec-bank-orang">{{ $ex['bank_orang'] }}</span> Pegawai</span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('peta') }}" class="spotlight-nav-card h-100" style="border-left: 4px solid #0ea5e9;">
            <img src="{{ asset('assets/img/peta-jombang-3d.jpg') }}?v=20261207" alt="Pratinjau Peta 3D Kabupaten Jombang" class="spotlight-thumb">
            <div class="min-width-0">
                <div class="kpi-strip-label text-primary fw-bold mb-1">Peta GIS &amp; Detektor INFRASWIL</div>
                <div class="fw-bold small lh-sm" style="color: var(--text-main);">Poligon 21 Kecamatan &amp; Simpul Infrastruktur</div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    <span class="badge bg-info-subtle text-info rounded-pill">21 Kecamatan</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill"><span class="js-exec-infra-count">{{ $ex['infra_count'] }}</span> Simpul</span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="{{ route('gedung') }}" class="spotlight-nav-card h-100" style="border-left: 4px solid #f59e0b;">
            <img src="{{ asset('assets/img/gedung-bapperida-jombang.jpg') }}?v=20261217b" alt="Foto Gedung BAPPERIDA Kab. Jombang" class="spotlight-thumb">
            <div class="min-width-0">
                <div class="kpi-strip-label text-warning fw-bold mb-1">Gedung Kantor BAPPERIDA</div>
                <div class="fw-bold small lh-sm" style="color: var(--text-main);">Profil Kantor Utama &amp; Direktori INFRASWIL</div>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><i class="bi bi-building-check me-1"></i>Kantor Utama</span>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Kepanjen, Jombang</span>
                </div>
            </div>
        </a>
    </div>
</section>

<!-- Row 1: Nilai SMART & Nilai IKPA -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="emonev-badge" title="e-Monev SMART">e</span>
                <a href="{{ route('smart-ikpa') }}" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                    Detail SMART <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Nilai SMART</div>
                <div id="smartScore" class="kpi-score">--</div>
                <div id="smartRating" class="kpi-rating">--</div>
                <div id="chartSmart" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="emonev-badge" title="e-Monev IKPA">e</span>
                <div class="d-flex align-items-center gap-2">
                    <span id="ikpaMonthLabel" class="header-period">Desember</span>
                    <a href="{{ route('smart-ikpa') }}" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                        Detail IKPA <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Nilai IKPA</div>
                <div id="ikpaScore" class="kpi-score">--</div>
                <div id="chartIkpa" class="chart-box mt-2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Row 2: Pagu & Realisasi + Volume RO -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-7">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-bar-chart-steps me-1 text-primary"></i>Tren Anggaran</span>
                <a href="{{ route('anggaran') }}" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                    Lihat Penyerapan &amp; Tabel <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Pagu dan Realisasi Anggaran</div>
                <div id="paguSubtitle" class="chart-subheading">Tahun Anggaran 2021 s.d. 2025</div>
                <div id="chartPaguRealisasi" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-speedometer2 me-1 text-warning"></i>Capaian Output</span>
                <a href="{{ route('komposisi') }}" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                    Lihat Komposisi Akun <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Persentase Volume RO</div>
                <div class="gauge-wrapper">
                    <div id="chartVolumeRo"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Row 3: Analisis & Insight Otomatis + Rincian Komposisi Belanja -->
<section class="row g-3 mb-3 no-print">
    <div class="col-12 col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-stars text-warning me-1"></i>Analisis &amp; Insight Kinerja Otomatis</span>
                <span id="insightTahunBadge" class="header-period">TA {{ $ex['tahun_aktif'] ?? now()->year }}</span>
            </div>
            <div class="dash-card-body">
                <div id="executiveInsightList" class="d-flex flex-column gap-2">
                    <div class="text-muted small">Menganalisis indikator kinerja &amp; anggaran...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-wallet2 text-success me-1"></i>Proporsi Realisasi Jenis Belanja</span>
                <a href="{{ route('komposisi') }}" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                    Detail Komposisi <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="dash-card-body">
                <div id="overviewBelanjaList" class="d-flex flex-column gap-3">
                    <div class="text-muted small">Memuat proporsi belanja...</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Row 4: Peringkat & Perbandingan Kinerja Antar-OPD -->
<section class="row g-3 mb-3">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-trophy-fill text-warning me-1"></i>Peringkat &amp; Perbandingan Kinerja Unit INFRASWIL (Klik Baris untuk Memfilter)</span>
                <span id="rankingTahunBadge" class="header-period">TA {{ $ex['tahun_aktif'] ?? now()->year }}</span>
            </div>
            <div class="dash-card-body">
                <div class="table-responsive">
                    <table id="tablePerbandinganOpd" class="table table-hover table-bordered table-smart mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Satuan Kerja</th>
                                <th class="text-end">Nilai SMART</th>
                                <th class="text-end">Nilai IKPA</th>
                                <th class="text-end">Volume RO</th>
                                <th class="text-end">Realisasi / Pagu</th>
                                <th class="text-end">% Serap</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="7" class="text-center text-muted py-3">Memuat perbandingan...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const execUrl = @json(route('api.exec_summary'));
    async function pollExecSummary() {
        if (document.hidden) return;
        try {
            const res = await fetch(execUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const json = await res.json();
            const d = json?.data;
            if (!d) return;
            const kgStr = Number(d.bank_kg || 0).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' kg';
            const rpStr = 'Rp ' + Math.round(Number(d.bank_rp || 0)).toLocaleString('id-ID');
            document.querySelectorAll('.js-exec-bank-kg').forEach((el) => { el.textContent = kgStr; });
            document.querySelectorAll('.js-exec-bank-rp').forEach((el) => { el.textContent = rpStr; });
            document.querySelectorAll('.js-exec-bank-orang').forEach((el) => { el.textContent = d.bank_orang ?? 0; });
            document.querySelectorAll('.js-exec-infra-count').forEach((el) => { el.textContent = d.infra_count ?? 0; });
            document.querySelectorAll('.js-exec-unit-count').forEach((el) => { el.textContent = d.unit_count ?? 0; });
            if (d.tahun_aktif) {
                document.querySelectorAll('.js-exec-tahun').forEach((el) => { el.textContent = d.tahun_aktif; });
            }
        } catch (_e) {}
    }
    setInterval(pollExecSummary, 15000);
});
</script>
@endpush
