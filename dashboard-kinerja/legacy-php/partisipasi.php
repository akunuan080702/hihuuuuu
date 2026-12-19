<?php
declare(strict_types=1);

$pageConfig = [
    'id'         => 'partisipasi',
    'docTitle'   => 'Partisipasi Satuan Kerja - BAPPERIDA Jombang',
    'heading'    => 'BAPPERIDA KABUPATEN JOMBANG',
    'subtitle'   => 'Monitoring Kepatuhan Pelaporan Bulanan Perangkat Daerah / Satuan Kerja',
    'breadcrumb' => 'Partisipasi Satker',
];

require __DIR__ . '/includes/layout_start.php';
?>

<!-- Participation Summary Strip (Interactive Filters & Compliance Modal) -->
<section class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card js-part-card" data-part-action="all" style="cursor:pointer;" role="button" tabindex="0">
            <div>
                <div class="kpi-strip-label">Total Satuan Kerja</div>
                <div id="partTotalSatker" class="kpi-strip-value">0</div>
                <div class="kpi-strip-sub">Klik untuk tampilkan semua satker &rarr;</div>
            </div>
            <div class="kpi-icon-box kpi-icon-blue">
                <i class="bi bi-buildings"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card js-part-card" data-part-action="desember" style="cursor:pointer;" role="button" tabindex="0">
            <div>
                <div class="kpi-strip-label">Lapor Bulan Desember</div>
                <div id="partDesemberCount" class="kpi-strip-value">0</div>
                <div class="kpi-strip-sub">Klik untuk filter satker lapor Des &rarr;</div>
            </div>
            <div class="kpi-icon-box kpi-icon-emerald">
                <i class="bi bi-check-circle-fill"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card js-part-card" data-part-action="compliance" style="cursor:pointer;" role="button" tabindex="0">
            <div>
                <div class="kpi-strip-label">Rata-rata Kepatuhan</div>
                <div id="partAvgCompliance" class="kpi-strip-value">0 %</div>
                <div class="kpi-strip-sub">Klik untuk lihat rincian kepatuhan &rarr;</div>
            </div>
            <div class="kpi-icon-box kpi-icon-amber">
                <i class="bi bi-clipboard-check"></i>
            </div>
        </div>
    </div>
</section>

<!-- Participation Table -->
<section class="row g-3">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="fw-semibold small"><i class="bi bi-table me-1 text-primary"></i>Partisipasi Satuan Kerja</div>
                <span id="partFilterBadge" class="header-period">Menampilkan: Semua Satker</span>
            </div>
            <div class="dash-card-body">
                <div class="table-responsive">
                    <table id="tablePartisipasi" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Kode Satuan Kerja</th>
                                <th>Satuan Kerja</th>
                                <th class="text-center">Jan</th>
                                <th class="text-center">Feb</th>
                                <th class="text-center">Mar</th>
                                <th class="text-center">Apr</th>
                                <th class="text-center">Mei</th>
                                <th class="text-center">Jun</th>
                                <th class="text-center">Jul</th>
                                <th class="text-center">Ags</th>
                                <th class="text-center">Sep</th>
                                <th class="text-center">Okt</th>
                                <th class="text-center">Nov</th>
                                <th class="text-center">Des</th>
                                <th class="text-center">Capaian</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Rincian Kepatuhan Satker -->
<div class="modal fade" id="complianceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-surface); color: var(--text-main); border-color: var(--border-color);">
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-clipboard-check me-2 text-warning"></i>Rincian Kepatuhan Pelaporan Satuan Kerja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-smart mb-0" id="tableComplianceModal">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Satuan Kerja</th>
                                <th class="text-center">Terlapor</th>
                                <th class="text-center">Persentase</th>
                                <th>Bulan Belum Lapor</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="border-top-color: var(--border-soft);">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
