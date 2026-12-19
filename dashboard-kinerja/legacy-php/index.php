<?php
declare(strict_types=1);

$pageConfig = [
    'id'         => 'overview',
    'docTitle'   => 'Ringkasan Dashboard - BAPPERIDA Jombang',
    'heading'    => 'BAPPERIDA KABUPATEN JOMBANG',
    'subtitle'   => 'Ringkasan Eksekutif Kinerja & Anggaran — Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah',
    'breadcrumb' => 'Ringkasan Dashboard',
];

require __DIR__ . '/includes/layout_start.php';
?>

<!-- Top KPI Summary Strip -->
<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="smart-ikpa.php" class="text-decoration-none">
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
        <a href="smart-ikpa.php" class="text-decoration-none">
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
        <a href="anggaran.php" class="text-decoration-none">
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
        <a href="komposisi.php" class="text-decoration-none">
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

<!-- Row 1: Nilai SMART & Nilai IKPA -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="emonev-badge" title="e-Monev SMART">e</span>
                <a href="smart-ikpa.php" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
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
                    <a href="smart-ikpa.php" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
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
                <a href="anggaran.php" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
                    Lihat Penyerapan &amp; Tabel <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Pagu dan Realisasi Anggaran</div>
                <div id="paguSubtitle" class="chart-subheading">Tahun Anggaran 2011 s.d. 2021</div>
                <div id="chartPaguRealisasi" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-speedometer2 me-1 text-warning"></i>Capaian Output</span>
                <a href="komposisi.php" class="btn btn-sm btn-link text-decoration-none p-0 small fw-semibold">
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

<!-- Quick Links to Dedicated Pages -->
<section class="row g-3 no-print">
    <div class="col-12 col-md-4">
        <a href="peta.php" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div>
                    <div class="kpi-strip-label">Menu Wilayah</div>
                    <div class="fw-bold fs-6" style="color: var(--text-main);">Peta Kab. Jombang</div>
                    <div class="kpi-strip-sub">Buka halaman peta wilayah beranimasi</div>
                </div>
                <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-geo-alt-fill"></i></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a href="gedung.php" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div>
                    <div class="kpi-strip-label">Menu Profil Kantor</div>
                    <div class="fw-bold fs-6" style="color: var(--text-main);">Gedung BAPPERIDA</div>
                    <div class="kpi-strip-sub">Buka halaman gedung &amp; alamat kantor</div>
                </div>
                <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-building-check"></i></div>
            </div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a href="partisipasi.php" class="text-decoration-none">
            <div class="kpi-strip-card">
                <div>
                    <div class="kpi-strip-label">Menu Partisipasi</div>
                    <div class="fw-bold fs-6" style="color: var(--text-main);">Partisipasi Satker</div>
                    <div class="kpi-strip-sub">Status kepatuhan pelaporan tiap satker</div>
                </div>
                <div class="kpi-icon-box kpi-icon-emerald"><i class="bi bi-check2-all"></i></div>
            </div>
        </a>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
