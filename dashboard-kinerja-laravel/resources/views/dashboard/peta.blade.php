@extends('layouts.app', [
    'activePage'  => 'peta',
    'breadcrumb'  => 'Peta Spasial INFRASWIL',
    'heading'     => 'PETA SPASIAL & DETEKTOR TITIK INFRASWIL',
    'subtitle'    => 'Peta Open-Source Gratis (Leaflet & OpenStreetMap) — Pemetaan 21 Kecamatan, Simpul Infrastruktur & Deteksi Koordinat Bebas',
    'showFilters' => false,
])

@section('content')
@php
    $boundaryPath = $mapData['boundaryPath'] ?? '';
    $isAdmin = auth()->user()?->isAdmin() ?? false;

    $kecamatans = [
        ['name' => 'Jombang (Kantor BAPPERIDA / INFRASWIL)', 'short' => 'Jombang', 'lat' => -7.5558, 'lon' => 112.2329, 'desa' => 20, 'zona' => 'Pusat Kota', 'sektor' => 'Pusat Pemerintahan, Infrastruktur Perkotaan & INFRASWIL', 'main' => true],
        ['name' => 'Bandar Kedungmulyo', 'short' => 'Bandar Kdm', 'lat' => -7.5520, 'lon' => 112.1320, 'desa' => 11, 'zona' => 'Barat', 'sektor' => 'Gerbang Tol Barat & Infrastruktur Pertanian'],
        ['name' => 'Perak', 'short' => 'Perak', 'lat' => -7.5810, 'lon' => 112.1640, 'desa' => 13, 'zona' => 'Barat', 'sektor' => 'Koridor Jalan Arteri Nasional & Sanitasi Desa'],
        ['name' => 'Gudo', 'short' => 'Gudo', 'lat' => -7.6250, 'lon' => 112.1850, 'desa' => 18, 'zona' => 'Barat Daya', 'sektor' => 'Jaringan Irigasi & Agribisnis Padi'],
        ['name' => 'Diwek', 'short' => 'Diwek', 'lat' => -7.6010, 'lon' => 112.2240, 'desa' => 20, 'zona' => 'Tengah-Selatan', 'sektor' => 'Kawasan Pendidikan Pesantren & Bank Sampah Unit'],
        ['name' => 'Ngoro', 'short' => 'Ngoro', 'lat' => -7.6840, 'lon' => 112.2660, 'desa' => 13, 'zona' => 'Selatan', 'sektor' => 'Koridor Industri Selatan & Penataan Kawasan'],
        ['name' => 'Mojowarno', 'short' => 'Mojowarno', 'lat' => -7.6380, 'lon' => 112.3130, 'desa' => 19, 'zona' => 'Tenggara', 'sektor' => 'Infrastruktur Pedesaan & Hortikultura'],
        ['name' => 'Bareng', 'short' => 'Bareng', 'lat' => -7.6740, 'lon' => 112.3130, 'desa' => 13, 'zona' => 'Selatan', 'sektor' => 'Jalan Penghubung Lereng Selatan & Air Bersih'],
        ['name' => 'Wonosalam', 'short' => 'Wonosalam', 'lat' => -7.7160, 'lon' => 112.3710, 'desa' => 9,  'zona' => 'Pegunungan Anjasmoro', 'sektor' => 'Konservasi Lahan, Agrowisata & Pengelolaan Sampah'],
        ['name' => 'Mojoagung', 'short' => 'Mojoagung', 'lat' => -7.5680, 'lon' => 112.3530, 'desa' => 18, 'zona' => 'Timur', 'sektor' => 'TPS3R Kawasan Timur & Simpul Jalan Nasional'],
        ['name' => 'Sumobito', 'short' => 'Sumobito', 'lat' => -7.5150, 'lon' => 112.3230, 'desa' => 21, 'zona' => 'Timur', 'sektor' => 'Infrastruktur Pangan & Bank Sampah Tani'],
        ['name' => 'Jogoroto', 'short' => 'Jogoroto', 'lat' => -7.5790, 'lon' => 112.2690, 'desa' => 11, 'zona' => 'Tengah', 'sektor' => 'Permukiman Perkotaan & Drainase Lingkungan'],
        ['name' => 'Peterongan', 'short' => 'Peterongan', 'lat' => -7.5420, 'lon' => 112.2820, 'desa' => 14, 'zona' => 'Tengah-Timur', 'sektor' => 'Koridor Tol Trans-Jawa & Pengelolaan Persampahan'],
        ['name' => 'Megaluh', 'short' => 'Megaluh', 'lat' => -7.4950, 'lon' => 112.1820, 'desa' => 13, 'zona' => 'Tengah-Barat', 'sektor' => 'Tanggul Sungai Brantas & Irigasi'],
        ['name' => 'Tembelang', 'short' => 'Tembelang', 'lat' => -7.4980, 'lon' => 112.2380, 'desa' => 15, 'zona' => 'Tengah', 'sektor' => 'Simpul Exit Tol Tembelang & TPS3R'],
        ['name' => 'Kesamben', 'short' => 'Kesamben', 'lat' => -7.4790, 'lon' => 112.3450, 'desa' => 14, 'zona' => 'Timur Laut', 'sektor' => 'Pengendalian Banjir Kali Konto & Irigasi'],
        ['name' => 'Ploso', 'short' => 'Ploso', 'lat' => -7.4520, 'lon' => 112.2260, 'desa' => 13, 'zona' => 'Utara Brantas', 'sektor' => 'Jembatan Ploso Baru & Pusat Jasa Utara Brantas'],
        ['name' => 'Plandaan', 'short' => 'Plandaan', 'lat' => -7.4350, 'lon' => 112.1600, 'desa' => 13, 'zona' => 'Barat Laut', 'sektor' => 'Waduk, Jalan Lingkar Utara & Kehutanan'],
        ['name' => 'Kabuh', 'short' => 'Kabuh', 'lat' => -7.3920, 'lon' => 112.1980, 'desa' => 16, 'zona' => 'Utara', 'sektor' => 'Kawasan Strategis Industri Utara & Perbatasan'],
        ['name' => 'Kudu', 'short' => 'Kudu', 'lat' => -7.4340, 'lon' => 112.2810, 'desa' => 11, 'zona' => 'Utara', 'sektor' => 'Infrastruktur Jalan Poros Utara & Air Baku'],
        ['name' => 'Ngusikan', 'short' => 'Ngusikan', 'lat' => -7.4050, 'lon' => 112.3050, 'desa' => 11, 'zona' => 'Utara', 'sektor' => 'Wilayah Penyangga Utara & Kehutanan'],
    ];

    $infraPayload = ($infraList ?? collect())->map(function ($inf) {
        return [
            'id'             => $inf->id,
            'name'           => $inf->nama_titik,
            'kat'            => $inf->kategori,
            'kecamatan'      => $inf->kecamatan,
            'lat'            => (float) $inf->latitude,
            'lon'            => (float) $inf->longitude,
            'status_proyek'  => $inf->status_proyek,
            'opd_pelaksana'  => $inf->opd_pelaksana ?? '',
            'tahun_anggaran' => $inf->tahun_anggaran,
            'pagu_miliar'    => $inf->pagu_miliar,
            'ket'            => $inf->keterangan ?: $inf->status_proyek,
        ];
    })->values();
@endphp

<link href="{{ asset('assets/vendor/leaflet/leaflet.css') }}" rel="stylesheet">

<style>
    .leaflet-map-frame {
        position: relative;
        height: 580px;
        width: 100%;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        z-index: 1;
    }

    .detector-bar {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 12px 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }

    .peta-tool-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .peta-filter-group,
    .peta-action-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .peta-act-btn,
    .detector-filter-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 34px;
        padding: 0 13px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        border: 1px solid var(--border-color);
        background: var(--bg-surface-alt);
        color: var(--text-secondary);
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.18s ease, background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
    }

    .peta-act-btn:hover,
    .detector-filter-pill:hover {
        transform: translateY(-1px);
        border-color: #38bdf8;
        color: var(--text-main);
    }

    .detector-filter-pill.active {
        background: linear-gradient(135deg, #2563eb, #0284c7);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
    }

    .peta-act-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }
    .peta-act-primary:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
    }

    .peta-search-btn {
        height: 36px;
        border-radius: 0 10px 10px 0 !important;
        padding: 0 16px;
        font-size: 12.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .gis-search-group .form-control,
    .gis-search-group .input-group-text {
        height: 36px;
        font-size: 12.5px;
    }

    html[data-theme="dark"] .leaflet-map-frame {
        background: #141923;
    }
    html[data-theme="amoled"] .leaflet-map-frame {
        background: #030712;
    }

    .leaflet-marker-pulse {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(245, 158, 11, 0.92);
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.75);
        animation: lfPulse 1.5s infinite;
    }

    .leaflet-marker-bank {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #10b981;
        border: 2.5px solid #ffffff;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.45);
    }

    .leaflet-marker-kec {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #0284c7;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.45);
    }

    .leaflet-marker-infra {
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: #8b5cf6;
        border: 2px solid #ffffff;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        box-shadow: 0 3px 10px rgba(139, 92, 246, 0.45);
    }

    @keyframes lfPulse {
        0%   { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.75); }
        70%  { box-shadow: 0 0 0 18px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    .kec-list-scroll {
        max-height: 315px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .kec-list-item {
        width: 100%;
        text-align: left;
        border: 1px solid var(--border-soft);
        background: var(--bg-surface-alt);
        border-radius: 10px;
        padding: 8px 11px;
        margin-bottom: 6px;
        transition: all 0.16s ease;
        color: var(--text-main);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .kec-list-item:hover,
    .kec-list-item.active {
        border-color: var(--accent-primary);
        background: rgba(37, 99, 235, 0.12);
    }

    .gis-brand-panel {
        border-radius: 14px;
        padding: 10px 12px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.96) 0%, rgba(30, 58, 138, 0.9) 55%, rgba(4, 120, 87, 0.88) 100%);
        border: 1px solid rgba(56, 189, 248, 0.35);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.18);
    }

    .gis-brand-logos {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .gis-brand-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        padding: 4px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gis-brand-badge img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .gis-brand-title {
        font-size: 13px;
        font-weight: 800;
        line-height: 1.15;
        background: linear-gradient(120deg, #ffffff 0%, #7dd3fc 58%, #6ee7b7 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .gis-brand-panel.has-lit .gis-brand-title {
        filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.45));
    }

    .gis-map-thumb {
        width: 44px;
        height: 38px;
        border-radius: 9px;
        object-fit: cover;
        border: 1px solid rgba(56, 189, 248, 0.45);
        flex-shrink: 0;
    }

    .gis-search-group .input-group-text,
    .gis-search-group .form-control {
        background-color: var(--input-bg);
        border-color: var(--input-border);
        color: var(--text-main);
    }

    .gis-search-group .form-control::placeholder {
        color: var(--text-muted);
        opacity: 0.85;
    }

    .gis-map-legend {
        position: absolute;
        left: 14px;
        bottom: 18px;
        z-index: 450;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 11px;
        color: var(--text-main);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        max-width: 225px;
        opacity: 0.94;
    }
    .gis-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    @media print {
        .detector-bar, .no-print { display: none !important; }
        .leaflet-map-frame { height: 480px !important; }
    }
</style>

<!-- KPI Summary Strip -->
<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Cakupan Kecamatan</div>
                <div class="kpi-strip-value">21 Kecamatan</div>
                <div class="kpi-strip-sub">306 Desa/Kel &bull; Kab. Jombang</div>
            </div>
            <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-map-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Total Wilayah Desa/Kel</div>
                <div class="kpi-strip-value">306 Wilayah</div>
                <div class="kpi-strip-sub">Cakupan Tata Ruang INFRASWIL</div>
            </div>
            <div class="kpi-icon-box kpi-icon-emerald"><i class="bi bi-compass-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Titik Infrastruktur</div>
                <div class="kpi-strip-value"><span id="kpiInfraCount">{{ count($infraPayload) }}</span> Simpul</div>
                <div class="kpi-strip-sub">Tol, Jembatan, RTH, RSUD &amp; TPA</div>
            </div>
            <div class="kpi-icon-box kpi-icon-indigo"><i class="bi bi-signpost-split-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Engine Peta Open-Source</div>
                <div class="fw-bold fs-6 mt-1" style="color: var(--text-main);">Leaflet + OSM Gratis</div>
                <div class="kpi-strip-sub">Deteksi tempat/koordinat bebas</div>
            </div>
            <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-crosshair"></i></div>
        </div>
    </div>
</section>

<!-- Detektor Titik Apa Saja (Universal Search & Filter) -->
<section class="detector-bar mb-3 no-print">
    <form id="detektorForm" class="d-flex flex-column gap-2">
        <div class="input-group gis-search-group">
            <span class="input-group-text" style="border-radius: 10px 0 0 10px;"><i class="bi bi-crosshair text-warning"></i></span>
            <input type="text" id="detektorQuery" class="form-control"
                   placeholder="Deteksi apa saja: 'Pasar Legi', 'Cukir', 'Tol Tembelang', atau koordinat '-7.55, 112.23'...">
            <button type="submit" id="btnDeteksiTitik" class="btn btn-primary peta-search-btn">
                <i class="bi bi-search"></i><span>Deteksi</span>
            </button>
        </div>
        <div class="peta-tool-strip">
            <div class="peta-filter-group">
                <button type="button" class="detector-filter-pill active" data-layer-filter="all">
                    <i class="bi bi-layers-fill"></i><span>Semua Layer</span>
                </button>
                <button type="button" class="detector-filter-pill" data-layer-filter="area">
                    <i class="bi bi-bounding-box"></i><span>Poligon 21 Kec</span>
                </button>
                <button type="button" class="detector-filter-pill" data-layer-filter="kec">
                    <i class="bi bi-geo-alt"></i><span>21 Kecamatan</span>
                </button>
                <button type="button" class="detector-filter-pill" data-layer-filter="infra">
                    <i class="bi bi-signpost-split"></i><span>Infrastruktur (<span id="pillInfraCount">{{ count($infraPayload) }}</span>)</span>
                </button>
            </div>
            <div class="peta-action-group">
                @if ($isAdmin)
                    <button type="button" id="btnAddInfraManual" class="peta-act-btn peta-act-primary">
                        <i class="bi bi-plus-circle-fill"></i><span>Tambah Titik</span>
                    </button>
                @endif
                <button type="button" id="btnResetMapCenter" class="peta-act-btn">
                    <i class="bi bi-arrows-angle-expand"></i><span>Reset Peta</span>
                </button>
            </div>
        </div>
    </form>
    <div id="detektorStatus" class="small text-muted mt-2 d-none"></div>
</section>

<!-- Main Interactive Leaflet Map + Inspector Directory -->
<section class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="dash-card h-100">
            <div class="dash-card-header flex-wrap gap-2">
                <span class="fw-semibold small d-inline-flex align-items-center gap-2">
                    <span class="hero-live-dot"></span>
                    <span>Peta Interaktif Open-Source Kabupaten Jombang (Klik di mana saja untuk deteksi GPS)</span>
                </span>
                <div class="d-flex align-items-center gap-2">
                    <select id="basemapSelect" class="form-select form-select-sm no-print" style="width: auto; font-size: 11.5px;">
                        <option value="osm">Mode Terang (OpenStreetMap)</option>
                        <option value="dark">Mode Malam (Esri Dark Slate)</option>
                        <option value="amoled">Mode AMOLED (Satelit + Label)</option>
                        <option value="light">Peta Bersih (Esri Light Gray)</option>
                        <option value="satelit">Satelit Udara (Esri Imagery)</option>
                        <option value="topo">Topografi &amp; Kontur (Esri)</option>
                    </select>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-soft-secondary no-print py-1 px-2">
                        <i class="bi bi-printer-fill"></i><span>PDF</span>
                    </button>
                </div>
            </div>
            <div class="dash-card-body p-2">
                <div style="position: relative;">
                    <div id="leafletMap" class="leaflet-map-frame"></div>
                    <div class="gis-map-legend no-print" aria-label="Legenda Peta INFRASWIL">
                        <div class="fw-bold mb-1" style="font-size:11.5px;"><i class="bi bi-layers-fill text-primary me-1"></i>Legenda Peta</div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="gis-legend-dot" style="background:#f59e0b; box-shadow:0 0 0 3px rgba(245,158,11,.28);"></span>
                            <span>Titik BAPPERIDA / Terdeteksi</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="gis-legend-dot" style="background:#8b5cf6; border:1.5px solid #fff; border-radius:3px;"></span>
                            <span>Simpul Infrastruktur (DB)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="gis-legend-dot" style="background:#0284c7; border:1.5px solid #fff;"></span>
                            <span>Titik Pusat 21 Kecamatan</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="gis-legend-dot" style="background:linear-gradient(135deg,#3b82f6,#10b981,#f59e0b); border-radius:3px;"></span>
                            <span>Area Poligon 21 Kecamatan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-compass-fill text-info me-1"></i>Hasil Deteksi &amp; Direktori Wilayah</span>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-link p-0 small text-decoration-none fw-semibold no-print">Ringkasan INFRASWIL &rarr;</a>
            </div>
            <div class="dash-card-body">
                <div class="gis-brand-panel" title="Peta Kinerja INFRASWIL - BAPPERIDA Kab. Jombang">
                    <div class="d-flex align-items-center gap-2 min-width-0">
                        <div class="gis-brand-logos">
                            <button type="button" class="gis-brand-badge js-glow-logo logo-jombang" aria-pressed="false" title="Klik logo untuk menyalakan cahaya">
                                <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang">
                            </button>
                            <button type="button" class="gis-brand-badge js-glow-logo logo-infraswil" aria-pressed="false" title="Klik logo untuk menyalakan cahaya">
                                <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL">
                            </button>
                        </div>
                        <div class="min-width-0">
                            <div class="gis-brand-title">Peta Spasial INFRASWIL</div>
                            <div class="text-white-50" style="font-size: 10.5px;">21 Kecamatan &bull; BAPPERIDA Jombang</div>
                        </div>
                    </div>
                    <img src="{{ asset('assets/img/peta-jombang-3d.jpg') }}?v=20261207" alt="Pratinjau Peta 3D Jombang" class="gis-map-thumb">
                </div>

                <!-- Card Detail Titik Terdeteksi / Dipilih -->
                <div class="p-3 rounded-3 mb-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span id="inspBadgeLeft" class="badge bg-success-subtle text-success rounded-pill">Pusat INFRASWIL</span>
                        <span id="inspBadgeRight" class="small fw-semibold text-primary">0.0 km</span>
                    </div>
                    <h2 id="inspTitle" class="h6 fw-bold mb-1" style="color: var(--text-main);">Kantor BAPPERIDA / INFRASWIL</h2>
                    <p id="inspDesc" class="small text-muted mb-2">Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang</p>
                    <div class="small text-muted d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span><i class="bi bi-geo-alt-fill text-warning me-1"></i><span id="inspCoord">-7.5558, 112.2329</span></span>
                        <div class="d-flex gap-1 no-print">
                            @if ($isAdmin)
                                <button type="button" id="btnSaveInspAsInfra" class="btn btn-sm btn-soft-success py-0 px-2 rounded-pill">
                                    <i class="bi bi-pin-map-fill me-1"></i>Simpan ke Peta
                                </button>
                            @endif
                            <button type="button" id="btnCopyCoord" class="btn btn-sm btn-soft-primary py-0 px-2 rounded-pill">
                                <i class="bi bi-clipboard me-1"></i>Salin GPS
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabbed Directory: 21 Kecamatan | Simpul Infrastruktur -->
                <ul class="nav nav-pills nav-fill gap-1 mb-2" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#dirKecTab" type="button">
                            <i class="bi bi-geo me-1"></i>21 Kecamatan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-1 small fw-semibold" data-bs-toggle="pill" data-bs-target="#dirInfraTab" type="button">
                            <i class="bi bi-signpost-split me-1"></i>Infrastruktur (<span id="tabInfraCount">{{ count($infraPayload) }}</span>)
                        </button>
                    </li>
                </ul>

                <div class="input-group input-group-sm mb-2 gis-search-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" id="dirSearchInput" class="form-control" placeholder="Filter kecamatan atau simpul infrastruktur...">
                </div>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="dirKecTab">
                        <div class="kec-list-scroll" id="dirKecList">
                            @foreach ($kecamatans as $idx => $km)
                                <button type="button"
                                        class="kec-list-item js-dir-item"
                                        data-kind="kec"
                                        data-id="{{ $idx }}"
                                        data-search="{{ strtolower($km['name'] . ' ' . $km['zona'] . ' ' . $km['sektor']) }}">
                                    <div>
                                        <div class="fw-semibold" style="font-size: 12.5px;">{{ $km['name'] }}</div>
                                        <div class="text-muted" style="font-size: 11px;">{{ $km['zona'] }} &bull; {{ $km['desa'] }} Desa/Kel</div>
                                    </div>
                                    <i class="bi bi-chevron-right small text-muted"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <div class="tab-pane fade" id="dirInfraTab">
                        <div class="kec-list-scroll" id="dirInfraList">
                            @foreach ($infraPayload as $idx => $inf)
                                <div class="kec-list-item js-dir-item align-items-center gap-2"
                                     data-kind="infra"
                                     data-id="{{ $idx }}"
                                     data-infra-id="{{ $inf['id'] }}"
                                     data-search="{{ strtolower($inf['name'] . ' ' . $inf['kat'] . ' ' . $inf['kecamatan'] . ' ' . $inf['status_proyek'] . ' ' . $inf['ket']) }}"
                                     style="cursor: pointer;">
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold" style="font-size: 12.5px;">{{ $inf['name'] }}</div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <span class="badge bg-primary-subtle text-primary me-1">{{ $inf['kat'] }}</span>
                                            <span class="badge bg-secondary-subtle text-secondary me-1">{{ $inf['status_proyek'] }}</span>
                                            {{ $inf['kecamatan'] }} &bull; {{ $inf['ket'] }}
                                        </div>
                                    </div>
                                    @if ($isAdmin)
                                        <div class="d-flex gap-1 no-print flex-shrink-0">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-1 js-edit-infra" data-id="{{ $inf['id'] }}" title="Edit titik"><i class="bi bi-pencil"></i></button>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 js-del-infra" data-id="{{ $inf['id'] }}" data-name="{{ $inf['name'] }}" title="Hapus titik"><i class="bi bi-trash"></i></button>
                                        </div>
                                    @else
                                        <i class="bi bi-crosshair text-primary"></i>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($isAdmin)
<!-- Modal Tambah / Edit Titik Infrastruktur INFRASWIL -->
<div class="modal fade no-print" id="modalInfraTitik" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formInfraTitikModal" method="POST" action="{{ route('crud.peta_titik.store') }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
            @csrf
            <input type="hidden" id="infraMethodSpoof" name="_method" value="POST" disabled>
            <div class="modal-header">
                <h5 id="modalInfraTitle" class="modal-title fs-6 fw-bold"><i class="bi bi-pin-map-fill text-primary me-1"></i>Tambah Titik Infrastruktur INFRASWIL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Titik / Lokasi Proyek <span class="text-danger">*</span></label>
                        <input id="inpInfraNama" type="text" name="nama_titik" class="form-control form-control-sm" required placeholder="Contoh: Jembatan Ploso Baru / TPS3R Mojoagung">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kategori Sektor <span class="text-danger">*</span></label>
                        <select id="inpInfraKategori" name="kategori" class="form-select form-select-sm" required>
                            <option value="Infrastruktur Tol">Infrastruktur Tol</option>
                            <option value="Jembatan Strategis">Jembatan Strategis</option>
                            <option value="Jalan & Drainase">Jalan &amp; Drainase</option>
                            <option value="Sumber Daya Air">Sumber Daya Air</option>
                            <option value="Persampahan & TPA">Persampahan &amp; TPA</option>
                            <option value="Ruang Terbuka Hijau">Ruang Terbuka Hijau</option>
                            <option value="Fasilitas Kesehatan">Fasilitas Kesehatan</option>
                            <option value="Simpul Transportasi">Simpul Transportasi</option>
                            <option value="Fasilitas Pemerintahan">Fasilitas Pemerintahan</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                        <select id="inpInfraKec" name="kecamatan" class="form-select form-select-sm" required>
                            @foreach ($kecamatans as $km)
                                <option value="{{ $km['short'] }}">{{ $km['short'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Latitude <span class="text-danger">*</span></label>
                        <input id="inpInfraLat" type="number" step="0.000001" name="latitude" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Longitude <span class="text-danger">*</span></label>
                        <input id="inpInfraLon" type="number" step="0.000001" name="longitude" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Status Proyek <span class="text-danger">*</span></label>
                        <select id="inpInfraStatus" name="status_proyek" class="form-select form-select-sm" required>
                            <option value="Operasional">Operasional</option>
                            <option value="Berfungsi">Berfungsi</option>
                            <option value="Prioritas">Prioritas</option>
                            <option value="Konstruksi">Konstruksi</option>
                            <option value="Perencanaan">Perencanaan</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <label class="form-label small fw-semibold">OPD Pelaksana</label>
                        <input id="inpInfraOpd" type="text" name="opd_pelaksana" class="form-control form-control-sm" placeholder="Contoh: Dinas PUPR / DLH">
                    </div>
                    <div class="col-3">
                        <label class="form-label small fw-semibold">Tahun</label>
                        <input id="inpInfraTahun" type="number" min="2000" max="2100" name="tahun_anggaran" class="form-control form-control-sm" value="2025">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Pagu (Miliar Rp)</label>
                        <input id="inpInfraPagu" type="number" step="0.001" min="0" name="pagu_miliar" class="form-control form-control-sm" placeholder="Contoh: 12.50">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Keterangan Infrastruktur</label>
                        <input id="inpInfraKet" type="text" name="keterangan" class="form-control form-control-sm" placeholder="Deskripsi singkat simpul atau catatan lapangan">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-save me-1"></i>Simpan Titik</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/leaflet/leaflet.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boundarySvgPath = @json($boundaryPath);
    const kecList = @json($kecamatans);
    let infraList = @json($infraPayload);
    const isAdmin = @json($isAdmin);
    const baseInfraUrl = @json(url('/kelola-crud/peta/titik'));
    const apiPetaUrl = @json(route('api.peta_titik'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const escHtml = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const CENTER_LAT = -7.5558;
    const CENTER_LON = 112.2329;

    // Initialize Open-Source Leaflet Map
    const map = L.map('leafletMap', {
        center: [CENTER_LAT, CENTER_LON],
        zoom: 11,
        zoomControl: true
    });

    const tileLayers = {
        osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }),
        dark: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19,
                attribution: 'Esri Dark Gray Canvas'
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19
            })
        ]),
        amoled: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 17,
                maxZoom: 19,
                attribution: 'Esri World Imagery'
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19
            })
        ]),
        light: L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19,
                attribution: 'Esri Light Gray Canvas'
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Reference/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 16,
                maxZoom: 19
            })
        ]),
        satelit: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 17,
            maxZoom: 19,
            attribution: 'Esri World Imagery'
        }),
        topo: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 17,
            maxZoom: 19,
            attribution: 'Esri World Topo'
        })
    };

    const themeToBasemap = (th) => (th === 'amoled' ? 'amoled' : (th === 'dark' ? 'dark' : 'osm'));
    let activeBase = themeToBasemap(document.documentElement.getAttribute('data-theme'));
    const basemapSel = document.getElementById('basemapSelect');

    function setActiveBasemap(nextKey) {
        if (!tileLayers[nextKey]) return;
        if (tileLayers[activeBase] && map.hasLayer(tileLayers[activeBase])) {
            map.removeLayer(tileLayers[activeBase]);
        }
        activeBase = nextKey;
        tileLayers[activeBase].addTo(map);
        if (basemapSel && basemapSel.value !== activeBase) {
            basemapSel.value = activeBase;
        }
    }

    tileLayers[activeBase].addTo(map);
    if (basemapSel) {
        basemapSel.value = activeBase;
        basemapSel.addEventListener('change', () => setActiveBasemap(basemapSel.value));
    }

    // Sinkronisasi otomatis basemap peta saat pengguna mengganti 3 mode tema (Terang / Malam / AMOLED)
    new MutationObserver((mutations) => {
        for (const m of mutations) {
            if (m.attributeName === 'data-theme') {
                setActiveBasemap(themeToBasemap(document.documentElement.getAttribute('data-theme')));
                break;
            }
        }
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });

    // Parse Kabupaten Jombang official outer boundary polygon from shapefile SVG path
    const outerBoundaryCoords = [];
    let outerBoundaryLayer = null;
    if (boundarySvgPath) {
        const tokens = boundarySvgPath.match(/[ML]\s*[0-9.]+,[0-9.]+/g) || [];
        tokens.forEach((tok) => {
            const parts = tok.replace(/[ML]/g, '').trim().split(',');
            if (parts.length === 2) {
                const sx = parseFloat(parts[0]);
                const sy = parseFloat(parts[1]);
                const lon = 112.2329 + (sx - 364.5) / 1348.04;
                const lat = -7.5558 - (sy - 352.3) / 1360.66;
                outerBoundaryCoords.push([lat, lon]);
            }
        });
        if (outerBoundaryCoords.length > 3) {
            outerBoundaryLayer = L.polygon(outerBoundaryCoords, {
                color: '#38bdf8',
                weight: 2.5,
                dashArray: '6 4',
                fillColor: '#2563eb',
                fillOpacity: 0.04,
                interactive: false
            }).addTo(map);
            map.fitBounds(outerBoundaryLayer.getBounds(), { padding: [22, 22] });
        }
    }

    const layerKecArea = L.layerGroup().addTo(map);
    const layerKec = L.layerGroup().addTo(map);
    const layerInfra = L.layerGroup().addTo(map);
    const layerDetect = L.layerGroup().addTo(map);

    // Clip simple non-convex ring against Voronoi half-plane (splits disjoint bays cleanly with zero bridge spikes)
    const LON_SCALE = 0.991;
    function halfPlaneDist(pt, a, b) {
        const da = (pt[0] - a.lat) ** 2 + ((pt[1] - a.lon) * LON_SCALE) ** 2;
        const db = (pt[0] - b.lat) ** 2 + ((pt[1] - b.lon) * LON_SCALE) ** 2;
        return da - db; // <= 0 means closer to a
    }
    function clipRingNonConvex(ring, a, b) {
        if (ring.length < 3) return [];
        const dists = ring.map((p) => halfPlaneDist(p, a, b));
        if (dists.every((d) => d <= 1e-13)) return [ring];
        if (dists.every((d) => d > -1e-13)) return [];

        const n = ring.length;
        const tx = (b.lat - a.lat);
        const ty = -(b.lon - a.lon) * LON_SCALE;
        const proj = (p) => p[0] * ty + p[1] * LON_SCALE * tx;

        const nodes = [];
        for (let i = 0; i < n; i++) {
            const s = ring[i], e = ring[(i + 1) % n];
            const dS = dists[i], dE = dists[(i + 1) % n];
            const inS = dS <= 0, inE = dE <= 0;
            nodes.push({ pt: s, type: 'orig' });
            if (inS !== inE) {
                const t = dS / (dS - dE);
                const ip = [s[0] + t * (e[0] - s[0]), s[1] + t * (e[1] - s[1])];
                nodes.push({ pt: ip, type: inS ? 'exit' : 'entry', tProj: proj(ip) });
            }
        }

        const entries = [];
        nodes.forEach((nd, idx) => { if (nd.type === 'entry') entries.push(idx); });
        if (!entries.length) return [];

        const inters = nodes
            .map((nd, idx) => ({ nd, idx }))
            .filter((x) => x.nd.type === 'entry' || x.nd.type === 'exit')
            .sort((x, y) => x.nd.tProj - y.nd.tProj);

        const pairNext = new Map();
        for (let k = 0; k + 1 < inters.length; k += 2) {
            const u = inters[k], v = inters[k + 1];
            if (u.nd.type === 'exit') pairNext.set(u.idx, v.idx);
            else pairNext.set(v.idx, u.idx);
        }

        const visited = new Set();
        const outRings = [];
        for (const startIdx of entries) {
            if (visited.has(startIdx)) continue;
            const out = [];
            let cur = startIdx;
            let guard = 0;
            while (guard++ < nodes.length * 2) {
                visited.add(cur);
                const nd = nodes[cur];
                out.push(nd.pt);
                if (nd.type === 'exit') {
                    const nxt = pairNext.get(cur);
                    if (nxt === undefined || nxt === startIdx) break;
                    cur = nxt;
                } else {
                    cur = (cur + 1) % nodes.length;
                    if (cur === startIdx) break;
                }
            }
            if (out.length >= 3) outRings.push(out);
        }
        return outRings;
    }

    const kecAreaColors = [
        '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6', '#6366f1',
        '#06b6d4', '#84cc16', '#ef4444', '#a855f7', '#0ea5e9', '#22c55e', '#f97316',
        '#d946ef', '#2dd4bf', '#60a5fa', '#34d399', '#fbbf24', '#818cf8', '#fb7185'
    ];
    let activeKecPoly = null;
    const kecPolygons = {};
    if (outerBoundaryCoords.length > 3) {
        let baseRing = outerBoundaryCoords.slice();
        const first = baseRing[0];
        const last = baseRing[baseRing.length - 1];
        if (Math.abs(first[0] - last[0]) < 1e-6 && Math.abs(first[1] - last[1]) < 1e-6) {
            baseRing.pop();
        }
        kecList.forEach((km, idx) => {
            let rings = [baseRing.slice()];
            for (let j = 0; j < kecList.length; j++) {
                if (j === idx) continue;
                rings = rings.flatMap((r) => clipRingNonConvex(r, km, kecList[j]));
                if (!rings.length) break;
            }
            if (rings.length) {
                const col = kecAreaColors[idx % kecAreaColors.length];
                const polyLayer = L.polygon(rings.length === 1 ? rings[0] : rings, {
                    color: col,
                    weight: 1.4,
                    opacity: 0.78,
                    fillColor: col,
                    fillOpacity: 0.22
                }).addTo(layerKecArea);
                const desc = `${km.zona} (${km.desa} Desa/Kel) — ${km.sektor}`;
                polyLayer.bindTooltip(`Wilayah Kec. ${km.short} (${km.desa} Desa)`, { sticky: true });
                polyLayer.on('mouseover', () => {
                    if (activeKecPoly !== polyLayer) polyLayer.setStyle({ fillOpacity: 0.42, weight: 2.3 });
                });
                polyLayer.on('mouseout', () => {
                    if (activeKecPoly !== polyLayer) polyLayer.setStyle({ fillOpacity: 0.22, weight: 1.4 });
                });
                polyLayer.on('click', (ev) => {
                    L.DomEvent.stopPropagation(ev);
                    if (activeKecPoly && activeKecPoly !== polyLayer) {
                        activeKecPoly.setStyle({ fillOpacity: 0.22, weight: 1.4 });
                    }
                    activeKecPoly = polyLayer;
                    polyLayer.setStyle({ fillOpacity: 0.46, weight: 2.8 });
                    setInspector('Area Kecamatan', km.name, desc, km.lat, km.lon, km.short);
                });
                kecPolygons[idx] = polyLayer;
            }
        });
    }

    function haversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
        return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function findNearestKecamatan(lat, lon) {
        let best = kecList[0];
        let bestDist = Infinity;
        kecList.forEach((k) => {
            const d = haversineKm(lat, lon, k.lat, k.lon);
            if (d < bestDist) {
                bestDist = d;
                best = k;
            }
        });
        return best;
    }

    let flightLine = null;
    let lastSelectedPoint = { lat: CENTER_LAT, lon: CENTER_LON, title: 'Kantor BAPPERIDA / INFRASWIL', kec: 'Jombang', ket: '' };
    function setInspector(badgeLeft, title, desc, lat, lon, kecHint = null) {
        const dist = haversineKm(CENTER_LAT, CENTER_LON, lat, lon);
        const nearKec = kecHint || findNearestKecamatan(lat, lon).short;
        lastSelectedPoint = { lat: Number(lat), lon: Number(lon), title, kec: nearKec, ket: desc };
        document.getElementById('inspBadgeLeft').textContent = badgeLeft;
        document.getElementById('inspBadgeRight').textContent = dist.toFixed(1) + ' km dari BAPPERIDA';
        document.getElementById('inspTitle').textContent = title;
        document.getElementById('inspDesc').textContent = desc;
        document.getElementById('inspCoord').textContent = `${Number(lat).toFixed(5)}, ${Number(lon).toFixed(5)}`;

        if (flightLine) map.removeLayer(flightLine);
        if (dist > 0.2) {
            flightLine = L.polyline([[CENTER_LAT, CENTER_LON], [lat, lon]], {
                color: '#f59e0b',
                weight: 2.5,
                dashArray: '6 5',
                opacity: 0.85
            }).addTo(map);
        }
    }

    document.getElementById('btnCopyCoord')?.addEventListener('click', async () => {
        const txt = document.getElementById('inspCoord')?.textContent?.trim() || '';
        if (!txt) return;
        try {
            await navigator.clipboard.writeText(txt);
            const btn = document.getElementById('btnCopyCoord');
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Tersalin';
            setTimeout(() => { btn.innerHTML = orig; }, 1600);
        } catch (_) {}
    });

    function focusDetectedPoint(lat, lon, title, desc, badge = 'Titik Terdeteksi') {
        layerDetect.clearLayers();
        const pulseIcon = L.divIcon({ className: '', html: '<div class="leaflet-marker-pulse"></div>', iconSize: [22, 22], iconAnchor: [11, 11] });
        const marker = L.marker([lat, lon], { icon: pulseIcon }).addTo(layerDetect);
        marker.bindPopup(`<div style="min-width:190px;"><strong>${title}</strong><br><small>${desc}</small><br><span class="text-primary small">GPS: ${Number(lat).toFixed(5)}, ${Number(lon).toFixed(5)}</span></div>`).openPopup();
        map.flyTo([lat, lon], 14, { duration: 1.2 });
        setInspector(badge, title, desc, lat, lon);
    }

    // Plot 21 Kecamatan markers
    const kecMarkers = {};
    kecList.forEach((km, idx) => {
        const isMain = Boolean(km.main);
        const icon = L.divIcon({
            className: '',
            html: isMain ? '<div class="leaflet-marker-pulse"></div>' : '<div class="leaflet-marker-kec"></div>',
            iconSize: isMain ? [22, 22] : [14, 14],
            iconAnchor: isMain ? [11, 11] : [7, 7]
        });
        const m = L.marker([km.lat, km.lon], { icon }).addTo(layerKec);
        m.bindTooltip(km.short, { direction: 'top', offset: [0, -6] });
        const desc = `${km.zona} (${km.desa} Desa/Kel) — ${km.sektor}`;
        m.bindPopup(`<div><strong>${km.name}</strong><br><small>${desc}</small></div>`);
        m.on('click', () => {
            setInspector('Kecamatan', km.name, desc, km.lat, km.lon);
        });
        kecMarkers[idx] = { marker: m, data: km, desc };
    });

    // Plot Infrastruktur markers & directory dynamically (mendukung auto-sync real-time)
    let infraMarkers = {};
    let lastInfraSig = JSON.stringify(infraList);

    function applyDirSearchFilter() {
        const q = (document.getElementById('dirSearchInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.js-dir-item').forEach((el) => {
            const hay = el.getAttribute('data-search') || '';
            el.style.display = (q === '' || hay.includes(q)) ? 'flex' : 'none';
        });
    }

    function renderInfraMarkersAndList() {
        layerInfra.clearLayers();
        infraMarkers = {};
        infraList.forEach((inf, idx) => {
            const icon = L.divIcon({
                className: '',
                html: '<div class="leaflet-marker-infra"><i class="bi bi-signpost-split-fill"></i></div>',
                iconSize: [22, 22],
                iconAnchor: [11, 11]
            });
            const m = L.marker([inf.lat, inf.lon], { icon }).addTo(layerInfra);
            const metaLine = [
                inf.opd_pelaksana ? escHtml(inf.opd_pelaksana) : '',
                inf.tahun_anggaran ? `TA ${inf.tahun_anggaran}` : '',
                (inf.pagu_miliar !== null && inf.pagu_miliar !== undefined && inf.pagu_miliar !== '') ? `Pagu Rp ${Number(inf.pagu_miliar).toLocaleString('id-ID', { maximumFractionDigits: 2 })} M` : ''
            ].filter(Boolean).join(' &bull; ');
            const adminPopup = isAdmin
                ? `<div class="mt-2 d-flex gap-1"><button type="button" class="btn btn-sm btn-primary py-0 px-2 js-popup-edit-infra" data-id="${inf.id}">Edit</button><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 js-popup-del-infra" data-id="${inf.id}" data-name="${escHtml(inf.name)}">Hapus</button></div>`
                : '';
            m.bindPopup(`<div><strong>${escHtml(inf.name)}</strong><br><span class="badge bg-primary-subtle text-primary me-1">${escHtml(inf.kat)}</span><span class="badge bg-success-subtle text-success">${escHtml(inf.status_proyek || 'Operasional')}</span>${metaLine ? `<div class="small text-primary fw-semibold mt-1">${metaLine}</div>` : ''}<br><small>Kec. ${escHtml(inf.kecamatan || '-')} — ${escHtml(inf.ket)}</small>${adminPopup}</div>`);
            m.on('click', () => {
                const detailTxt = `Kec. ${inf.kecamatan || '-'}${metaLine ? ' • ' + metaLine.replace(/&bull;/g, '•') : ''} — ${inf.ket}`;
                setInspector(`${inf.kat} (${inf.status_proyek || 'Operasional'})`, inf.name, detailTxt, inf.lat, inf.lon, inf.kecamatan);
            });
            infraMarkers[idx] = { marker: m, data: inf };
        });

        ['kpiInfraCount', 'pillInfraCount', 'tabInfraCount'].forEach((elId) => {
            const el = document.getElementById(elId);
            if (el) el.textContent = infraList.length;
        });

        const dirInfraEl = document.getElementById('dirInfraList');
        if (dirInfraEl) {
            dirInfraEl.innerHTML = infraList.map((inf, idx) => {
                const hay = `${inf.name} ${inf.kat} ${inf.kecamatan} ${inf.status_proyek} ${inf.opd_pelaksana || ''} ${inf.ket}`.toLowerCase();
                const paguChip = (inf.pagu_miliar !== null && inf.pagu_miliar !== undefined && inf.pagu_miliar !== '')
                    ? `<span class="badge bg-warning-subtle text-warning-emphasis me-1">Rp ${Number(inf.pagu_miliar).toLocaleString('id-ID', { maximumFractionDigits: 2 })} M</span>`
                    : '';
                const rightCtrl = isAdmin
                    ? `<div class="d-flex gap-1 no-print flex-shrink-0">
                           <button type="button" class="btn btn-sm btn-soft-primary py-0 px-1 js-edit-infra" data-id="${inf.id}" title="Edit titik"><i class="bi bi-pencil"></i></button>
                           <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 js-del-infra" data-id="${inf.id}" data-name="${escHtml(inf.name)}" title="Hapus titik"><i class="bi bi-trash"></i></button>
                       </div>`
                    : '<i class="bi bi-crosshair text-primary"></i>';
                return `<div class="kec-list-item js-dir-item align-items-center gap-2" data-kind="infra" data-id="${idx}" data-infra-id="${inf.id}" data-search="${escHtml(hay)}" style="cursor: pointer;">
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size: 12.5px;">${escHtml(inf.name)}</div>
                        <div class="text-muted" style="font-size: 11px;">
                            <span class="badge bg-primary-subtle text-primary me-1">${escHtml(inf.kat)}</span>
                            <span class="badge bg-secondary-subtle text-secondary me-1">${escHtml(inf.status_proyek)}</span>
                            ${paguChip}
                            ${escHtml(inf.kecamatan)}${inf.opd_pelaksana ? ' &bull; ' + escHtml(inf.opd_pelaksana) : ''} &bull; ${escHtml(inf.ket)}
                        </div>
                    </div>
                    ${rightCtrl}
                </div>`;
            }).join('') || '<div class="small text-muted p-2">Belum ada simpul infrastruktur.</div>';
            applyDirSearchFilter();
        }
    }
    renderInfraMarkersAndList();

    async function refreshLivePetaTitik(isSilent = false) {
        try {
            const res = await fetch(apiPetaUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const json = await res.json();
            if (json && json.status === 'success' && Array.isArray(json.titik)) {
                const sig = JSON.stringify(json.titik);
                if (sig !== lastInfraSig) {
                    lastInfraSig = sig;
                    infraList = json.titik;
                    renderInfraMarkersAndList();
                    if (isSilent) {
                        setDetStatus(`<span class="text-success"><i class="bi bi-broadcast me-1"></i>Titik infrastruktur peta diperbarui otomatis (${infraList.length} simpul).</span>`);
                    }
                }
            }
        } catch (_e) {}
    }

    function openInfraModal(mode, prefill = {}) {
        const form = document.getElementById('formInfraTitikModal');
        const methodEl = document.getElementById('infraMethodSpoof');
        const titleEl = document.getElementById('modalInfraTitle');
        if (!form) return;
        if (mode === 'edit' && prefill.id) {
            form.action = `${baseInfraUrl}/${prefill.id}`;
            if (methodEl) { methodEl.disabled = false; methodEl.value = 'PUT'; }
            if (titleEl) titleEl.innerHTML = '<i class="bi bi-pencil-square text-primary me-1"></i>Edit Titik Infrastruktur';
        } else {
            form.action = baseInfraUrl;
            if (methodEl) { methodEl.disabled = true; methodEl.value = 'POST'; }
            if (titleEl) titleEl.innerHTML = '<i class="bi bi-pin-map-fill text-primary me-1"></i>Tambah Titik Infrastruktur INFRASWIL';
        }
        document.getElementById('inpInfraNama').value = prefill.name || '';
        if (prefill.kat) document.getElementById('inpInfraKategori').value = prefill.kat;
        if (prefill.kecamatan) document.getElementById('inpInfraKec').value = prefill.kecamatan;
        document.getElementById('inpInfraLat').value = Number(prefill.lat ?? lastSelectedPoint.lat).toFixed(6);
        document.getElementById('inpInfraLon').value = Number(prefill.lon ?? lastSelectedPoint.lon).toFixed(6);
        if (prefill.status_proyek) document.getElementById('inpInfraStatus').value = prefill.status_proyek;
        if (document.getElementById('inpInfraOpd')) document.getElementById('inpInfraOpd').value = prefill.opd_pelaksana || '';
        if (document.getElementById('inpInfraTahun')) document.getElementById('inpInfraTahun').value = prefill.tahun_anggaran || 2025;
        if (document.getElementById('inpInfraPagu')) document.getElementById('inpInfraPagu').value = (prefill.pagu_miliar ?? '') !== null ? (prefill.pagu_miliar ?? '') : '';
        document.getElementById('inpInfraKet').value = prefill.ket || '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalInfraTitik')).show();
    }

    document.getElementById('formInfraTitikModal')?.addEventListener('submit', async function (ev) {
        ev.preventDefault();
        const fd = new FormData(this);
        const res = await fetch(this.action, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken }, body: fd });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) {
            alert(json?.message || 'Gagal menyimpan titik infrastruktur.');
            return;
        }
        bootstrap.Modal.getInstance(document.getElementById('modalInfraTitik'))?.hide();
        setDetStatus(`<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>${escHtml(json?.message || 'Titik peta tersimpan.')}</span>`);
        await refreshLivePetaTitik(false);
    });

    async function deleteInfraById(id, name) {
        if (!confirm(`Hapus titik infrastruktur "${name}" dari peta?`)) return;
        const fd = new FormData();
        fd.append('_token', csrfToken);
        fd.append('_method', 'DELETE');
        const res = await fetch(`${baseInfraUrl}/${id}`, { method: 'POST', headers: { Accept: 'application/json' }, body: fd });
        if (res.ok) {
            setDetStatus(`<span class="text-success"><i class="bi bi-trash me-1"></i>Titik "${escHtml(name)}" dihapus.</span>`);
            await refreshLivePetaTitik(false);
        } else {
            alert('Gagal menghapus titik infrastruktur.');
        }
    }

    document.getElementById('btnAddInfraManual')?.addEventListener('click', () => {
        openInfraModal('create', { lat: lastSelectedPoint.lat, lon: lastSelectedPoint.lon, kecamatan: lastSelectedPoint.kec });
    });
    document.getElementById('btnSaveInspAsInfra')?.addEventListener('click', () => {
        openInfraModal('create', {
            name: lastSelectedPoint.title === 'Titik Pilihan Peta (GPS)' ? '' : lastSelectedPoint.title,
            lat: lastSelectedPoint.lat,
            lon: lastSelectedPoint.lon,
            kecamatan: lastSelectedPoint.kec,
            ket: lastSelectedPoint.ket
        });
    });
    document.addEventListener('click', (ev) => {
        const editBtn = ev.target.closest('.js-edit-infra, .js-popup-edit-infra');
        if (editBtn) {
            ev.stopPropagation();
            const id = editBtn.getAttribute('data-id');
            const inf = infraList.find((x) => String(x.id) === String(id));
            if (inf) openInfraModal('edit', inf);
            return;
        }
        const delBtn = ev.target.closest('.js-del-infra, .js-popup-del-infra');
        if (delBtn) {
            ev.stopPropagation();
            deleteInfraById(delBtn.getAttribute('data-id'), delBtn.getAttribute('data-name'));
        }
    });

    // Click anywhere on map -> detect coordinate + nearest Kecamatan
    map.on('click', (e) => {
        const { lat, lng } = e.latlng;
        const near = findNearestKecamatan(lat, lng);
        focusDetectedPoint(
            lat,
            lng,
            'Titik Pilihan Peta (GPS)',
            `Berada di dekat Kec. ${near.short} (${near.zona}).`,
            'Deteksi Klik Peta'
        );
    });

    // Universal Point Detector Form (Local DB + GPS Coordinates + Free Nominatim OSM Geocoder)
    const detektorForm = document.getElementById('detektorForm');
    const detektorQuery = document.getElementById('detektorQuery');
    const detektorStatus = document.getElementById('detektorStatus');

    function setDetStatus(html) {
        if (!detektorStatus) return;
        detektorStatus.innerHTML = html;
        detektorStatus.classList.remove('d-none');
    }

    if (detektorForm) {
        detektorForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const qRaw = (detektorQuery?.value || '').trim();
            if (!qRaw) return;

            // 1. Direct GPS Lat, Lon input detection
            const coordMatch = qRaw.match(/^\s*(-?\d+(?:\.\d+)?)\s*[,;\s]\s*(-?\d+(?:\.\d+)?)\s*$/);
            if (coordMatch) {
                const lat = parseFloat(coordMatch[1]);
                const lon = parseFloat(coordMatch[2]);
                const near = findNearestKecamatan(lat, lon);
                setDetStatus(`<span class="text-success"><i class="bi bi-check-circle me-1"></i>Koordinat GPS terdeteksi dekat Kec. ${near.short}.</span>`);
                focusDetectedPoint(lat, lon, `Titik Koordinat (${lat.toFixed(4)}, ${lon.toFixed(4)})`, `Wilayah terdekat: Kec. ${near.short} (${near.zona})`, 'Koordinat GPS');
                return;
            }

            const qLow = qRaw.toLowerCase();

            // 2. Match 21 Kecamatan or Infraswil facilities
            const hitKecIdx = kecList.findIndex((k) => (`${k.name} ${k.short}`).toLowerCase().includes(qLow));
            if (hitKecIdx >= 0 && kecMarkers[hitKecIdx]) {
                const km = kecList[hitKecIdx];
                map.flyTo([km.lat, km.lon], 13, { duration: 1.2 });
                kecMarkers[hitKecIdx].marker.openPopup();
                setInspector('Kecamatan', km.name, kecMarkers[hitKecIdx].desc, km.lat, km.lon);
                setDetStatus(`<span class="text-info"><i class="bi bi-geo-alt me-1"></i>Ditemukan wilayah kecamatan: <strong>${km.name}</strong>.</span>`);
                return;
            }

            const hitInfra = infraList.find((i) => (`${i.name} ${i.kat} ${i.ket}`).toLowerCase().includes(qLow));
            if (hitInfra) {
                focusDetectedPoint(hitInfra.lat, hitInfra.lon, hitInfra.name, `${hitInfra.kat}: ${hitInfra.ket}`, hitInfra.kat);
                setDetStatus(`<span class="text-primary"><i class="bi bi-signpost-split me-1"></i>Ditemukan fasilitas INFRASWIL: <strong>${hitInfra.name}</strong>.</span>`);
                return;
            }

            // 3. Query Open-Source Nominatim OpenStreetMap API scoped to Kab. Jombang
            setDetStatus(`<span class="text-primary"><span class="spinner-border spinner-border-sm me-1"></span>Mendeteksi lokasi "${qRaw}" via OpenStreetMap...</span>`);
            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&limit=5&viewbox=112.04,-7.33,112.48,-7.80&bounded=1&q=${encodeURIComponent(qRaw + ' Jombang')}`;
                const res = await fetch(url, { headers: { Accept: 'application/json' } });
                const hits = await res.json();
                if (!Array.isArray(hits) || hits.length === 0) {
                    setDetStatus(`<span class="text-warning"><i class="bi bi-exclamation-circle me-1"></i>Lokasi "${qRaw}" tidak ditemukan di OpenStreetMap Jombang. Coba klik langsung di peta!</span>`);
                    return;
                }
                const top = hits[0];
                const lat = parseFloat(top.lat);
                const lon = parseFloat(top.lon);
                focusDetectedPoint(lat, lon, top.display_name.split(',')[0], top.display_name, 'OpenStreetMap Detektor');
                setDetStatus(`<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Terdeteksi via OSM: <strong>${top.display_name}</strong></span>`);
            } catch (_err) {
                setDetStatus(`<span class="text-danger"><i class="bi bi-wifi-off me-1"></i>Pencarian online OpenStreetMap butuh koneksi internet. Titik lokal &amp; klik peta tetap aktif offline.</span>`);
            }
        });
    }

    // Layer Filter Pills
    document.querySelectorAll('.detector-filter-pill[data-layer-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.detector-filter-pill').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const mode = btn.getAttribute('data-layer-filter');
            [layerKecArea, layerKec, layerInfra].forEach((lg) => map.removeLayer(lg));
            if (mode === 'all') {
                layerKecArea.addTo(map); layerKec.addTo(map); layerInfra.addTo(map);
            } else if (mode === 'area') {
                layerKecArea.addTo(map);
            } else if (mode === 'kec') {
                layerKecArea.addTo(map); layerKec.addTo(map);
            } else if (mode === 'infra') {
                layerInfra.addTo(map);
            }
        });
    });

    // Reset button
    document.getElementById('btnResetMapCenter')?.addEventListener('click', () => {
        layerDetect.clearLayers();
        if (flightLine) map.removeLayer(flightLine);
        if (outerBoundaryLayer) {
            map.flyToBounds(outerBoundaryLayer.getBounds(), { padding: [22, 22], duration: 0.9 });
        } else {
            map.flyTo([CENTER_LAT, CENTER_LON], 11, { duration: 1.0 });
        }
        setInspector('Pusat INFRASWIL', 'Kantor BAPPERIDA / INFRASWIL', 'Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang', CENTER_LAT, CENTER_LON);
    });

    // Directory item clicks (event delegation agar tetap aktif setelah auto-sync)
    document.addEventListener('click', (ev) => {
        if (ev.target.closest('.js-edit-infra, .js-del-infra')) return;
        const btn = ev.target.closest('.js-dir-item');
        if (!btn) return;
        document.querySelectorAll('.js-dir-item').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        const kind = btn.getAttribute('data-kind');
        const id = btn.getAttribute('data-id');
        if (kind === 'kec' && kecMarkers[id]) {
            const { marker, data, desc } = kecMarkers[id];
            map.flyTo([data.lat, data.lon], 13, { duration: 1.2 });
            marker.openPopup();
            setInspector('Kecamatan', data.name, desc, data.lat, data.lon);
        } else if (kind === 'infra' && infraMarkers[id]) {
            const { marker, data } = infraMarkers[id];
            map.flyTo([data.lat, data.lon], 14, { duration: 1.2 });
            marker.openPopup();
            setInspector(data.kat, data.name, data.ket, data.lat, data.lon);
        }
    });

    // Directory search filter
    document.getElementById('dirSearchInput')?.addEventListener('input', applyDirSearchFilter);

    // Real-time auto-sync titik infrastruktur peta setiap 15 detik
    setInterval(() => {
        if (!document.hidden) {
            refreshLivePetaTitik(true);
        }
    }, 15000);
});
</script>
@endpush
