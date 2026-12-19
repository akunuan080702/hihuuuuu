<?php
declare(strict_types=1);

$pageConfig = [
    'id'         => 'smart-ikpa',
    'docTitle'   => 'Nilai SMART & IKPA - BAPPERIDA Jombang',
    'heading'    => 'BAPPERIDA KABUPATEN JOMBANG',
    'subtitle'   => 'Evaluasi Kinerja Pelaksanaan Anggaran (SMART & IKPA)',
    'breadcrumb' => 'Nilai SMART & IKPA',
];

require __DIR__ . '/includes/layout_start.php';
?>

<!-- Charts Row -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="emonev-badge" title="e-Monev SMART">e</span>
                <span class="header-period">Evaluasi SMART</span>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Nilai SMART</div>
                <div id="smartScore" class="kpi-score">--</div>
                <div id="smartRating" class="kpi-rating">--</div>
                <div id="chartSmart" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="emonev-badge" title="e-Monev IKPA">e</span>
                <span id="ikpaMonthLabel" class="header-period">Desember</span>
            </div>
            <div class="dash-card-body">
                <div class="chart-heading">Nilai IKPA</div>
                <div id="ikpaScore" class="kpi-score">--</div>
                <div id="chartIkpa" class="chart-box mt-2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Detail Tables Row -->
<section class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Rincian Indikator SMART</div>
                <div class="table-responsive">
                    <table id="tableSmartDetail" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Indikator SMART</th>
                                <th class="text-end">Nilai</th>
                                <th class="text-center">Kategori</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Rincian 13 Indikator IKPA</div>
                <div class="table-responsive">
                    <table id="tableIkpaDetail" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Indikator IKPA</th>
                                <th class="text-end">Skor</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
