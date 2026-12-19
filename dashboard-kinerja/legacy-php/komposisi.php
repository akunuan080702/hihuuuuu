<?php
declare(strict_types=1);

$pageConfig = [
    'id'         => 'komposisi',
    'docTitle'   => 'Komposisi Belanja & Volume RO - BAPPERIDA Jombang',
    'heading'    => 'BAPPERIDA KABUPATEN JOMBANG',
    'subtitle'   => 'Persentase Volume Rincian Output (RO) dan Komposisi Belanja 2 Digit',
    'breadcrumb' => 'Komposisi & Volume RO',
];

require __DIR__ . '/includes/layout_start.php';
?>

<!-- Row 1: Volume RO & Table -->
<section class="row g-3 mb-3">
    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Persentase Volume RO</div>
                <div class="gauge-wrapper">
                    <div id="chartVolumeRo"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Komposisi Alokasi dan Realisasi Anggaran</div>
                <div class="table-responsive">
                    <table id="tableKomposisi" class="table table-bordered table-smart">
                        <thead>
                            <tr>
                                <th>Akun 2 Digit</th>
                                <th class="text-end">Alokasi Anggaran</th>
                                <th class="text-end">Realisasi Anggaran</th>
                                <th class="text-end">Persentase</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th>Total</th>
                                <th id="kompTotalAlokasi" class="text-end">0</th>
                                <th id="kompTotalRealisasi" class="text-end">0</th>
                                <th id="kompTotalPersentase" class="text-end">0.00 %</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Row 2: Pie Charts -->
<section class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Komposisi Alokasi Anggaran</div>
                <div id="chartPieAlokasi" class="chart-box"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dash-card">
            <div class="dash-card-body">
                <div class="chart-heading mb-2">Komposisi Realisasi Anggaran</div>
                <div id="chartPieRealisasi" class="chart-box"></div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
