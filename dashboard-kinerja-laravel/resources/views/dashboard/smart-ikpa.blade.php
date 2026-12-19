@extends('layouts.app', [
    'activePage'  => 'smart-ikpa',
    'breadcrumb'  => 'Nilai SMART & IKPA',
    'heading'     => 'NILAI SMART & IKPA',
    'subtitle'    => 'Evaluasi Kinerja Pelaksanaan Anggaran berdasarkan Indikator SMART & 13 Indikator IKPA',
    'showFilters' => true,
])

@section('content')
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

<!-- Early Warning Box -->
<section class="row g-3 mt-1 no-print">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-bell-fill text-warning me-1"></i>Peringatan Dini &amp; Rekomendasi Tindak Lanjut (Skor &lt; 80)</span>
                <span class="header-period">Evaluasi Otomatis</span>
            </div>
            <div class="dash-card-body">
                <div id="earlyWarningBox" class="d-flex flex-column gap-2">
                    <div class="text-muted small">Mengevaluasi indikator SMART &amp; IKPA...</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
