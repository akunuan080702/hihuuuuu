@extends('layouts.app', [
    'activePage'  => 'profil-infraswil',
    'breadcrumb'  => 'Tentang INFRASWIL & BAPPERIDA',
    'heading'     => 'MENGENAL BAPPERIDA & BIDANG INFRASWIL',
    'subtitle'    => 'Profil Interaktif Peran, Visi Kewilayahan, Riset Inovasi & Ekosistem Digital Kabupaten Jombang',
    'showFilters' => false,
])

@section('content')
@php
    $pg = $profilGedung ?? \App\Http\Controllers\DashboardController::readProfilGedung();
    $ex = $execSummary ?? ['bank_orang' => 0, 'bank_kg' => 0, 'bank_rp' => 0, 'infra_count' => 0, 'unit_count' => 3];
@endphp

<style>
    .story-hero-stage {
        position: relative;
        border-radius: 22px;
        overflow: hidden;
        padding: 28px;
        border: 1px solid rgba(56, 189, 248, 0.34);
        background: linear-gradient(135deg, #071329 0%, #0f2552 48%, #064e3b 100%);
        color: #f8fafc;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.24);
    }

    html[data-theme="amoled"] .story-hero-stage {
        background: linear-gradient(135deg, #02040a 0%, #081838 52%, #052e2b 100%);
        border-color: rgba(34, 211, 238, 0.38);
    }

    .story-aurora-blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(48px);
        opacity: 0.48;
        pointer-events: none;
        animation: storyAuroraDrift 14s ease-in-out infinite alternate;
    }

    .story-aurora-1 {
        width: 320px;
        height: 320px;
        top: -80px;
        left: -60px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.65), transparent 70%);
    }

    .story-aurora-2 {
        width: 360px;
        height: 360px;
        right: -70px;
        bottom: -90px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.62), transparent 70%);
        animation-delay: -5s;
    }

    .story-aurora-3 {
        width: 240px;
        height: 240px;
        top: 35%;
        left: 42%;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.32), transparent 70%);
        animation-delay: -9s;
    }

    @keyframes storyAuroraDrift {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        50%  { transform: translate3d(26px, -18px, 0) scale(1.1); }
        100% { transform: translate3d(-18px, 22px, 0) scale(0.95); }
    }

    .story-grid-overlay {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 36px 36px;
        pointer-events: none;
    }

    /* Orbiting Dual Emblem */
    .story-orbit-emblem {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 14px;
        padding: 10px 16px;
        border-radius: 18px;
        background: rgba(15, 23, 42, 0.56);
        border: 1px solid rgba(125, 211, 252, 0.32);
        backdrop-filter: blur(10px);
    }

    .story-orbit-ring {
        position: relative;
        width: 60px;
        height: 60px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .story-orbit-ring::before {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 16px;
        border: 1.5px dashed rgba(56, 189, 248, 0.55);
        animation: storyRingSpin 16s linear infinite;
        pointer-events: none;
    }

    .story-orbit-ring.ring-emerald::before {
        border-color: rgba(52, 211, 153, 0.65);
        animation-direction: reverse;
    }

    @keyframes storyRingSpin {
        0%   { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .story-emblem-btn {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        padding: 5px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .story-emblem-btn img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .story-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(52, 211, 153, 0.45);
        color: #a7f3d0;
        font-size: 12.5px;
        font-weight: 700;
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .story-role-pill.is-switching {
        opacity: 0;
        transform: translateY(-4px);
    }

    /* Floating Showcase Stat Tiles */
    .story-stat-tile {
        background: rgba(15, 23, 42, 0.56);
        border: 1px solid rgba(56, 189, 248, 0.28);
        border-radius: 16px;
        padding: 14px 16px;
        backdrop-filter: blur(8px);
        animation: storyFloatTile 5.5s ease-in-out infinite alternate;
    }

    .story-stat-tile:nth-child(2) { animation-delay: -1.4s; }
    .story-stat-tile:nth-child(3) { animation-delay: -2.8s; }
    .story-stat-tile:nth-child(4) { animation-delay: -4.2s; }

    @keyframes storyFloatTile {
        0%   { transform: translateY(0px); }
        100% { transform: translateY(-6px); }
    }

    /* Interactive Running Chapter Deck */
    .story-chapter-tab {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        text-align: left;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface-alt);
        color: var(--text-secondary);
        transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        cursor: pointer;
    }

    .story-chapter-tab:hover {
        transform: translateX(3px);
        border-color: rgba(56, 189, 248, 0.55);
    }

    .story-chapter-tab.is-active {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.14), rgba(16, 185, 129, 0.14));
        border-color: #38bdf8;
        color: var(--text-main);
        box-shadow: 0 8px 22px rgba(14, 165, 233, 0.15);
    }

    .story-chapter-num {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(37, 99, 235, 0.14);
        color: var(--accent-primary);
        font-weight: 800;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .story-chapter-tab.is-active .story-chapter-num {
        background: linear-gradient(135deg, #2563eb, #10b981);
        color: #ffffff;
    }

    .story-progress-track {
        height: 4px;
        width: 100%;
        border-radius: 999px;
        background: var(--border-soft);
        overflow: hidden;
    }

    .story-progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, #2563eb, #0ea5e9, #10b981);
        border-radius: 999px;
    }

    .story-stage-pane {
        transition: opacity 0.28s ease, transform 0.28s ease;
    }

    .story-stage-pane.is-fading {
        opacity: 0;
        transform: translateY(6px);
    }

    /* Animated Workflow SVG Path */
    .story-flow-path-base {
        fill: none;
        stroke: rgba(148, 163, 184, 0.28);
        stroke-width: 4;
        stroke-linecap: round;
    }

    .story-flow-path-beam {
        fill: none;
        stroke: url(#storyFlowGrad);
        stroke-width: 4.5;
        stroke-linecap: round;
        stroke-dasharray: 28 24;
        animation: storyFlowMove 2.4s linear infinite;
    }

    @keyframes storyFlowMove {
        0%   { stroke-dashoffset: 52; }
        100% { stroke-dashoffset: 0; }
    }

    .story-flow-step-card {
        border-radius: 16px;
        padding: 16px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface-alt);
        transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease;
    }

    .story-flow-step-card.is-pulse-step,
    .story-org-card.is-org-active {
        transform: translateY(-4px);
        border-color: #38bdf8 !important;
        box-shadow: 0 12px 26px rgba(14, 165, 233, 0.18);
    }

    .story-org-card {
        transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease;
    }

    /* Smooth Continuous Pillar Marquee */
    .story-marquee-wrap {
        overflow: hidden;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        padding: 10px 0;
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
        mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
    }

    .story-marquee-track {
        display: inline-flex;
        align-items: center;
        gap: 18px;
        white-space: nowrap;
        animation: storyMarqueeRun 28s linear infinite;
    }

    .story-marquee-wrap:hover .story-marquee-track {
        animation-play-state: paused;
    }

    @keyframes storyMarqueeRun {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    .story-visual-card-img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid rgba(56, 189, 248, 0.35);
    }

    /* Interactive 3D Mascot Guide Card */
    .story-mascot-box {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(6, 78, 59, 0.45));
        border: 1px solid rgba(52, 211, 153, 0.42);
        box-shadow: 0 14px 32px rgba(2, 6, 23, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.14);
        cursor: pointer;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .story-mascot-box:hover {
        transform: translateY(-2px);
        border-color: #fbbf24;
        box-shadow: 0 16px 36px rgba(16, 185, 129, 0.28);
    }

    .story-mascot-avatar-wrap {
        position: relative;
        width: 108px;
        height: 108px;
        border-radius: 16px;
        overflow: hidden;
        flex-shrink: 0;
        border: 2px solid rgba(56, 189, 248, 0.55);
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.36);
        background: #071329;
    }

    .story-mascot-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        animation: storyMascotBob 4.2s ease-in-out infinite alternate;
    }

    .story-mascot-box.is-greeting .story-mascot-img {
        animation: mascotWaveBounce 0.65s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes storyMascotBob {
        0%   { transform: translateY(2px) scale(1); }
        100% { transform: translateY(-4px) scale(1.03); }
    }

    @keyframes mascotWaveBounce {
        0%   { transform: scale(1) rotate(0deg); }
        35%  { transform: scale(1.1) rotate(-4deg); }
        70%  { transform: scale(1.06) rotate(4deg); }
        100% { transform: scale(1) rotate(0deg); }
    }

    .story-mascot-bubble {
        position: relative;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(125, 211, 252, 0.28);
        border-radius: 12px;
        padding: 8px 10px;
        font-size: 12px;
        line-height: 1.45;
        color: #f8fafc;
        transition: opacity 0.22s ease;
    }

    @media (prefers-reduced-motion: reduce) {
        .story-aurora-blob,
        .story-orbit-ring::before,
        .story-stat-tile,
        .story-mascot-img,
        .story-flow-path-beam,
        .story-marquee-track {
            animation: none !important;
        }
    }
</style>

<!-- 1. Hero Story Stage dengan Animasi Aurora, Orbit Logo & Statistik Berjalan -->
<section class="story-hero-stage mb-3">
    <div class="story-aurora-blob story-aurora-1" aria-hidden="true"></div>
    <div class="story-aurora-blob story-aurora-2" aria-hidden="true"></div>
    <div class="story-aurora-blob story-aurora-3" aria-hidden="true"></div>
    <div class="story-grid-overlay" aria-hidden="true"></div>

    <div class="row g-4 align-items-center position-relative" style="z-index: 2;">
        <div class="col-12 col-lg-7">
            <div class="story-orbit-emblem mb-3">
                <div class="story-orbit-ring">
                    <button type="button" class="story-emblem-btn js-glow-logo logo-jombang" aria-pressed="false" title="Klik untuk menyalakan cahaya logo">
                        <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang">
                    </button>
                </div>
                <div class="story-orbit-ring ring-emerald">
                    <button type="button" class="story-emblem-btn js-glow-logo logo-infraswil" aria-pressed="false" title="Klik untuk menyalakan cahaya logo" style="background: rgba(16, 185, 129, 0.22); border-color: rgba(52, 211, 153, 0.45);">
                        <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL">
                    </button>
                </div>
                <div>
                    <div class="text-uppercase fw-bold text-info" style="font-size: 11px; letter-spacing: 0.1em;">Pemerintah Kabupaten Jombang</div>
                    <div class="fw-bold fs-6 text-white">BAPPERIDA &bull; Bidang INFRASWIL</div>
                </div>
            </div>

            <div class="mb-2">
                <span id="storyRolePill" class="story-role-pill">
                    <span class="hero-live-dot"></span>
                    <span id="storyRoleText">Perencanaan Infrastruktur &amp; Kewilayahan Terpadu</span>
                </span>
            </div>

            <h2 class="h3 fw-bold text-white mb-2" style="letter-spacing: -0.02em;">
                Sinergi Perencanaan, Riset, &amp; Infrastruktur Wilayah Kab. Jombang
            </h2>
            <p class="text-light opacity-75 mb-3" style="max-width: 620px; line-height: 1.65;">
                <strong>{{ $pg['nama_lembaga'] }} (BAPPERIDA)</strong> berperan menyatukan perencanaan pembangunan daerah dengan riset dan inovasi. Di dalamnya, <strong>Bidang INFRASWIL</strong> mengawal konektivitas infrastruktur, penataan ruang 21 kecamatan, pengendalian kinerja SMART &amp; IKPA, hingga gerakan ekonomi sirkular Bank Sampah internal kantor.
            </p>

            <div class="d-flex flex-wrap gap-2 no-print">
                <button type="button" id="btnStoryPlayPause" class="btn btn-sm btn-warning fw-bold rounded-pill px-3">
                    <i class="bi bi-pause-fill me-1"></i><span>Jeda Animasi Cerita</span>
                </button>
                <a href="{{ route('peta') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="bi bi-geo-alt-fill text-info me-1"></i>Jelajahi Peta 21 Kec
                </a>
                <a href="{{ route('gedung') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="bi bi-building-check text-warning me-1"></i>Profil Gedung Kantor
                </a>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <!-- Maskot Resmi Bidang INFRASWIL: SI-SIGAP -->
            <div id="btnMascotCard" class="story-mascot-box mb-2" role="button" tabindex="0" title="Klik Maskot SI-SIGAP untuk sapaan interaktif">
                <div class="story-mascot-avatar-wrap">
                    <img src="{{ asset('assets/img/maskot-infraswil.jpg') }}?v=20261217d" alt="Maskot SI-SIGAP Bidang INFRASWIL BAPPERIDA Jombang" class="story-mascot-img">
                </div>
                <div class="min-width-0 flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">
                            <i class="bi bi-stars me-1"></i>Maskot SI-SIGAP INFRASWIL
                        </span>
                        <span class="text-warning" style="font-size: 10px;"><i class="bi bi-hand-index-thumb me-1"></i>Klik</span>
                    </div>
                    <div id="mascotSpeechText" class="story-mascot-bubble">
                        &ldquo;Halo! Saya SI-SIGAP, siap memandu Anda mengenal BAPPERIDA &amp; Bidang INFRASWIL Kab. Jombang!&rdquo;
                    </div>
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <div class="story-stat-tile">
                        <div class="small text-info fw-semibold mb-1"><i class="bi bi-map-fill me-1"></i>Cakupan Wilayah</div>
                        <div class="h3 fw-bold text-white mb-0"><span class="js-story-count" data-target="21">0</span> <span class="fs-6 fw-normal text-white-50">Kecamatan</span></div>
                        <div class="text-white-50" style="font-size: 11px;">306 Desa / Kelurahan</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="story-stat-tile">
                        <div class="small text-warning fw-semibold mb-1"><i class="bi bi-signpost-2-fill me-1"></i>Simpul Spasial</div>
                        <div class="h3 fw-bold text-white mb-0"><span class="js-story-count" data-target="{{ (int) ($ex['infra_count'] ?? 0) }}">0</span> <span class="fs-6 fw-normal text-white-50">Titik</span></div>
                        <div class="text-white-50" style="font-size: 11px;">Terpetakan di Peta GIS</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="story-stat-tile">
                        <div class="small text-primary fw-semibold mb-1"><i class="bi bi-buildings-fill me-1"></i>Unit Kinerja</div>
                        <div class="h3 fw-bold text-white mb-0"><span class="js-story-count" data-target="{{ (int) ($ex['unit_count'] ?? 3) }}">0</span> <span class="fs-6 fw-normal text-white-50">Unit</span></div>
                        <div class="text-white-50" style="font-size: 11px;">E-Monev SMART &amp; IKPA</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="story-stat-tile">
                        <div class="small text-success fw-semibold mb-1"><i class="bi bi-recycle me-1"></i>Bank Sampah</div>
                        <div class="h3 fw-bold text-white mb-0"><span class="js-story-count" data-target="{{ round((float) ($ex['bank_kg'] ?? 0), 1) }}" data-decimal="1">0</span> <span class="fs-6 fw-normal text-white-50">kg</span></div>
                        <div class="text-white-50" style="font-size: 11px;">{{ (int) ($ex['bank_orang'] ?? 0) }} Pegawai Penyetor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Kisah & Penjelasan Interaktif Berjalan (4 Bab tentang BAPPERIDA & Bidang INFRASWIL) -->
<section class="dash-card mb-3">
    <div class="dash-card-header flex-wrap gap-2">
        <span class="fw-semibold small"><i class="bi bi-play-circle-fill text-primary me-1"></i>Kisah &amp; Peran BAPPERIDA serta Bidang INFRASWIL (Otomatis Berjalan)</span>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" id="btnStoryPrev" class="btn btn-sm btn-soft-secondary py-0 px-2" title="Bab Sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <span id="storyChapterCounter" class="header-period">Bab 1 / 4</span>
            <button type="button" id="btnStoryNext" class="btn btn-sm btn-soft-secondary py-0 px-2" title="Bab Berikutnya"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>
    <div class="story-progress-track">
        <div id="storyProgressFill" class="story-progress-fill"></div>
    </div>
    <div class="dash-card-body">
        <div class="row g-3 align-items-stretch">
            <div class="col-12 col-lg-4 d-flex flex-column gap-2" id="storyTabList">
                <button type="button" class="story-chapter-tab is-active" data-step="0">
                    <span class="story-chapter-num">01</span>
                    <div>
                        <div class="fw-bold small">Lembaga Induk: BAPPERIDA</div>
                        <div class="text-muted" style="font-size: 11.5px;">Transformasi BAPPEDA &amp; Penguatan Riset</div>
                    </div>
                </button>
                <button type="button" class="story-chapter-tab" data-step="1">
                    <span class="story-chapter-num">02</span>
                    <div>
                        <div class="fw-bold small">Tentang Bidang INFRASWIL</div>
                        <div class="text-muted" style="font-size: 11.5px;">Konektivitas Infrastruktur &amp; Kewilayahan</div>
                    </div>
                </button>
                <button type="button" class="story-chapter-tab" data-step="2">
                    <span class="story-chapter-num">03</span>
                    <div>
                        <div class="fw-bold small">Tata Ruang, GIS &amp; Bank Sampah</div>
                        <div class="text-muted" style="font-size: 11.5px;">RTRW, Spasial 21 Kec &amp; Green Office</div>
                    </div>
                </button>
                <button type="button" class="story-chapter-tab" data-step="3">
                    <span class="story-chapter-num">04</span>
                    <div>
                        <div class="fw-bold small">Kendali Kinerja E-Monev</div>
                        <div class="text-muted" style="font-size: 11.5px;">SMART, IKPA, Pagu &amp; Volume RO</div>
                    </div>
                </button>
            </div>

            <div class="col-12 col-lg-8">
                <div id="storyStagePane" class="story-stage-pane p-3 rounded-4 border h-100 d-flex flex-column justify-content-between" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-md-7">
                            <span id="storyBadge" class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2">Bab 01 &bull; Lembaga Induk</span>
                            <h3 id="storyTitle" class="h5 fw-bold mb-2" style="color: var(--text-main);">Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah (BAPPERIDA)</h3>
                            <p id="storyBody" class="small mb-3" style="color: var(--text-secondary); line-height: 1.65;">
                                Berkantor di Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang, BAPPERIDA bertransformasi dari BAPPEDA untuk memadukan perencanaan pembangunan jangka panjang/menengah daerah (RPJPD, RPJMD, RKPD) dengan riset kebijakan dan inovasi terapan lintas perangkat daerah.
                            </p>
                            <div id="storyBullets" class="d-flex flex-wrap gap-2"></div>
                        </div>
                        <div class="col-12 col-md-5">
                            <img id="storyVisualImg" src="{{ asset('assets/img/gedung-bapperida-jombang.jpg') }}?v=20261217b" alt="Ilustrasi Bab Profil" class="story-visual-card-img shadow-sm">
                            <div id="storyVisualCaption" class="small text-muted text-center mt-2 fw-semibold">Gedung Utama BAPPERIDA Kab. Jombang</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Animasi Alur Kerja Berjalan (SVG Motion Flow) -->
<section class="dash-card mb-3">
    <div class="dash-card-header">
        <span class="fw-semibold small"><i class="bi bi-bezier2 text-info me-1"></i>Alur Kerja Berkelanjutan Bidang INFRASWIL &amp; BAPPERIDA</span>
        <span class="header-period">Siklus Terpadu</span>
    </div>
    <div class="dash-card-body">
        <div class="d-none d-lg-block mb-2" aria-hidden="true">
            <svg viewBox="0 0 1000 44" class="w-100" style="height: 44px;">
                <defs>
                    <linearGradient id="storyFlowGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#2563eb"/>
                        <stop offset="50%" stop-color="#38bdf8"/>
                        <stop offset="100%" stop-color="#10b981"/>
                    </linearGradient>
                </defs>
                <path class="story-flow-path-base" d="M 125 22 C 210 6, 290 38, 375 22 C 460 6, 540 38, 625 22 C 710 6, 790 38, 875 22"/>
                <path class="story-flow-path-beam" d="M 125 22 C 210 6, 290 38, 375 22 C 460 6, 540 38, 625 22 C 710 6, 790 38, 875 22"/>
                <circle cx="125" cy="22" r="7" fill="#2563eb" stroke="#ffffff" stroke-width="2"/>
                <circle cx="375" cy="22" r="7" fill="#0ea5e9" stroke="#ffffff" stroke-width="2"/>
                <circle cx="625" cy="22" r="7" fill="#06b6d4" stroke="#ffffff" stroke-width="2"/>
                <circle cx="875" cy="22" r="7" fill="#10b981" stroke="#ffffff" stroke-width="2"/>
            </svg>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="story-flow-step-card h-100 is-pulse-step" data-flow-step="0">
                    <div class="badge bg-primary-subtle text-primary rounded-pill mb-2">1 &bull; Perencanaan</div>
                    <h4 class="h6 fw-bold mb-1">RTRW &amp; RKPD Wilayah</h4>
                    <p class="small text-muted mb-0">Menyelaraskan tata ruang strategis, kawasan permukiman, serta prioritas infrastruktur antar-kecamatan.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="story-flow-step-card h-100" data-flow-step="1">
                    <div class="badge bg-info-subtle text-info rounded-pill mb-2">2 &bull; Riset &amp; Inovasi</div>
                    <h4 class="h6 fw-bold mb-1">Kajian &amp; Spasial GIS</h4>
                    <p class="small text-muted mb-0">Memetakan simpul jalan, irigasi, sanitasi, air minum, dan inovasi pengelolaan wilayah berbasis koordinat.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="story-flow-step-card h-100" data-flow-step="2">
                    <div class="badge bg-warning-subtle text-warning-emphasis rounded-pill mb-2">3 &bull; Pengendalian</div>
                    <h4 class="h6 fw-bold mb-1">E-Monev SMART &amp; IKPA</h4>
                    <p class="small text-muted mb-0">Memantau capaian output RO, kurva penyerapan anggaran bulanan, dan kepatuhan pelaporan unit kerja.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="story-flow-step-card h-100" data-flow-step="3">
                    <div class="badge bg-success-subtle text-success rounded-pill mb-2">4 &bull; Aksi Hijau</div>
                    <h4 class="h6 fw-bold mb-1">Bank Sampah Kantor</h4>
                    <p class="small text-muted mb-0">Mendorong budaya pilah sampah pegawai BAPPERIDA menjadi tabungan produktif yang tercatat otomatis.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Pimpinan, Subbidang INFRASWIL (Sorotan Berjalan) & Pita Pilar -->
<section class="dash-card mb-3">
    <div class="dash-card-header">
        <span class="fw-semibold small"><i class="bi bi-diagram-3-fill text-warning me-1"></i>Struktur Pelaksana Bidang INFRASWIL</span>
        <span class="header-period">Data Profil Aktif</span>
    </div>
    <div class="dash-card-body">
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="story-org-card p-3 rounded-3 border h-100 is-org-active" data-org-step="0" style="background: var(--bg-surface-alt); border-color: var(--border-color);">
                    <div class="badge bg-primary-subtle text-primary mb-2">Kepala Bidang INFRASWIL</div>
                    <h4 class="h6 fw-bold mb-1">{{ $pg['kabid_nama'] }}</h4>
                    <p class="small text-muted mb-0">{{ $pg['kabid_tugas'] }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="story-org-card p-3 rounded-3 border h-100" data-org-step="1" style="background: var(--bg-surface-alt); border-color: var(--border-color);">
                    <div class="badge bg-info-subtle text-info mb-2">Subbidang 1</div>
                    <h4 class="h6 fw-bold mb-1">{{ $pg['subbid1_judul'] }}</h4>
                    <p class="small text-muted mb-0">{{ $pg['subbid1_ket'] }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="story-org-card p-3 rounded-3 border h-100" data-org-step="2" style="background: var(--bg-surface-alt); border-color: var(--border-color);">
                    <div class="badge bg-success-subtle text-success mb-2">Subbidang 2</div>
                    <h4 class="h6 fw-bold mb-1">{{ $pg['subbid2_judul'] }}</h4>
                    <p class="small text-muted mb-0">{{ $pg['subbid2_ket'] }}</p>
                </div>
            </div>
        </div>

        <div class="story-marquee-wrap no-print" aria-label="Pilar Fokus Bidang INFRASWIL">
            <div class="story-marquee-track">
                @for ($i = 0; $i < 2; $i++)
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2"><i class="bi bi-signpost-2 me-1"></i>Jalan &amp; Jembatan Strategis</span>
                    <span class="badge rounded-pill bg-info-subtle text-info px-3 py-2"><i class="bi bi-water me-1"></i>Sumber Daya Air &amp; Irigasi</span>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2"><i class="bi bi-droplet-half me-1"></i>Air Minum &amp; Sanitasi Layak</span>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2"><i class="bi bi-compass me-1"></i>Penataan Ruang (RTRW / RDTR)</span>
                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2"><i class="bi bi-geo-alt-fill me-1"></i>Pemetaan Spasial 21 Kecamatan</span>
                    <span class="badge rounded-pill bg-info-subtle text-info px-3 py-2"><i class="bi bi-award-fill me-1"></i>Pengendalian Kinerja SMART &amp; IKPA</span>
                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2"><i class="bi bi-recycle me-1"></i>Bank Sampah Internal BAPPERIDA</span>
                @endfor
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Animated role tagline rotation
    const roles = [
        'Perencanaan Infrastruktur & Kewilayahan Terpadu',
        'Pusat Riset, Pengembangan & Inovasi Kab. Jombang',
        'Pemetaan Spasial Terbuka 21 Kecamatan (306 Desa/Kel)',
        'Kendali Mutu Anggaran: E-Monev SMART & 13 Indikator IKPA',
        'Penggerak Ekonomi Sirkular Bank Sampah BAPPERIDA'
    ];
    const rolePill = document.getElementById('storyRolePill');
    const roleText = document.getElementById('storyRoleText');
    let roleIdx = 0;

    // 2. Animated stat counters
    document.querySelectorAll('.js-story-count').forEach((el) => {
        const target = parseFloat(el.dataset.target || '0');
        const decimals = parseInt(el.dataset.decimal || '0', 10);
        const startTime = performance.now();
        const duration = 1100;
        const step = (now) => {
            const t = Math.min(1, (now - startTime) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            const val = target * eased;
            el.textContent = decimals > 0
                ? val.toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals })
                : Math.round(val).toLocaleString('id-ID');
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });

    // 3. 4-Chapter Interactive Running Narrative Deck
    const chapters = [
        {
            badge: 'Bab 01 \u2022 Lembaga Induk',
            badgeCls: 'badge bg-primary-subtle text-primary rounded-pill px-3 py-1 mb-2',
            title: 'Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah (BAPPERIDA)',
            body: 'Berkantor di Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang, BAPPERIDA bertransformasi dari BAPPEDA untuk memadukan perencanaan pembangunan jangka panjang/menengah daerah (RPJPD, RPJMD, RKPD) dengan riset kebijakan dan inovasi terapan lintas perangkat daerah.',
            bullets: ['Koordinasi RPJPD / RPJMD / RKPD', 'Riset & Inovasi Daerah', 'Evaluasi Kinerja Lintas OPD'],
            img: @json(asset('assets/img/gedung-bapperida-jombang.jpg') . '?v=20261217b'),
            caption: 'Gedung Utama BAPPERIDA Kab. Jombang'
        },
        {
            badge: 'Bab 02 \u2022 Bidang Teknis',
            badgeCls: 'badge bg-info-subtle text-info rounded-pill px-3 py-1 mb-2',
            title: 'Bidang Infrastruktur & Kewilayahan (Bidang INFRASWIL)',
            body: 'Dipimpin oleh ' + @json($pg['kabid_nama']) + ', Bidang INFRASWIL merumuskan perencanaan pembangunan sarana prasarana fisik, konektivitas jalan & jembatan strategis, jaringan irigasi/SDA, air bersih, serta sanitasi kawasan permukiman di Kabupaten Jombang.',
            bullets: ['Konektivitas Antar-Kecamatan', 'Irigasi & Sumber Daya Air', 'Air Minum & Permukiman'],
            img: @json(asset('assets/img/gedung-bappeda-3d.jpg') . '?v=20261207'),
            caption: 'Ilustrasi Arsitektur Kantor BAPPERIDA Jombang'
        },
        {
            badge: 'Bab 03 \u2022 Spasial & Lingkungan',
            badgeCls: 'badge bg-success-subtle text-success rounded-pill px-3 py-1 mb-2',
            title: 'Tata Ruang RTRW, Peta GIS 21 Kecamatan & Bank Sampah Kantor',
            body: 'Memastikan kesesuaian tata ruang (RTRW & RDTR), mendukung pemetaan simpul infrastruktur pada 21 kecamatan secara terbuka, dan membudayakan pilah sampah internal kantor melalui Bank Sampah BAPPERIDA dengan pencatatan tabungan transparan.',
            bullets: ['21 Kecamatan & 306 Desa/Kel', 'Peta GIS & Detektor Titik', 'Bank Sampah Internal Kantor'],
            img: @json(asset('assets/img/peta-jombang-3d.jpg') . '?v=20261207'),
            caption: 'Peta Spasial 21 Kecamatan Kabupaten Jombang'
        },
        {
            badge: 'Bab 04 \u2022 Pengendalian Digital',
            badgeCls: 'badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-1 mb-2',
            title: 'Monitoring Kinerja Anggaran: SMART, IKPA & Volume Output',
            body: 'Seluruh unit di bawah lingkup Bidang INFRASWIL dipantau capaian nilai SMART, 13 indikator IKPA, tren pagu multi-tahun, kurva penyerapan bulanan, komposisi akun belanja, hingga cetak laporan resmi ber-kop BAPPERIDA.',
            bullets: ['Nilai SMART & 13 Indikator IKPA', 'Kurva Serapan Bulanan', 'Ekspor Excel & Cetak PDF Resmi'],
            img: @json(asset('assets/img/peta-jombang-night.jpg') . '?v=20261207'),
            caption: 'Sistem Monitoring Kinerja & Spasial Terpadu'
        }
    ];

    const tabs = document.querySelectorAll('.story-chapter-tab');
    const stagePane = document.getElementById('storyStagePane');
    const badgeEl = document.getElementById('storyBadge');
    const titleEl = document.getElementById('storyTitle');
    const bodyEl = document.getElementById('storyBody');
    const bulletsEl = document.getElementById('storyBullets');
    const visualImg = document.getElementById('storyVisualImg');
    const captionEl = document.getElementById('storyVisualCaption');
    const counterEl = document.getElementById('storyChapterCounter');
    const progressFill = document.getElementById('storyProgressFill');
    const btnPlayPause = document.getElementById('btnStoryPlayPause');

    let currentStep = 0;
    let isPlaying = true;
    let elapsed = 0;
    const stepDurationMs = 6000;
    let lastTick = performance.now();

    function renderChapter(idx) {
        currentStep = (idx + chapters.length) % chapters.length;
        elapsed = 0;
        const ch = chapters[currentStep];
        tabs.forEach((btn, i) => btn.classList.toggle('is-active', i === currentStep));
        if (counterEl) counterEl.textContent = `Bab ${currentStep + 1} / ${chapters.length}`;

        if (stagePane) stagePane.classList.add('is-fading');
        window.setTimeout(() => {
            if (badgeEl) {
                badgeEl.className = ch.badgeCls;
                badgeEl.textContent = ch.badge;
            }
            const mascotTips = [
                '"BAPPERIDA menyatukan perencanaan daerah dengan riset & inovasi untuk kemajuan Kab. Jombang!"',
                '"Bidang INFRASWIL mengawal jalan, jembatan, irigasi, air bersih & infrastruktur antar-wilayah!"',
                '"Lewat Peta GIS 21 Kecamatan & Bank Sampah Kantor, tata ruang & aksi hijau berjalan beriringan!"',
                '"Semua capaian SMART, 13 indikator IKPA, & serapan anggaran terpantau akurat di E-Monev ini!"'
            ];
            const speechEl = document.getElementById('mascotSpeechText');
            if (speechEl && mascotTips[currentStep]) {
                speechEl.textContent = mascotTips[currentStep];
            }
            if (titleEl) titleEl.textContent = ch.title;
            if (bodyEl) bodyEl.textContent = ch.body;
            if (bulletsEl) {
                bulletsEl.innerHTML = '';
                ch.bullets.forEach((item) => {
                    const chip = document.createElement('span');
                    chip.className = 'badge rounded-pill bg-secondary-subtle text-body border px-2 py-1';
                    chip.innerHTML = '<i class="bi bi-check2-circle text-success me-1"></i>';
                    chip.appendChild(document.createTextNode(item));
                    bulletsEl.appendChild(chip);
                });
            }
            if (visualImg) visualImg.src = ch.img;
            if (captionEl) captionEl.textContent = ch.caption;
            if (stagePane) stagePane.classList.remove('is-fading');
        }, 170);
    }

    tabs.forEach((tabBtn) => {
        tabBtn.addEventListener('click', () => {
            renderChapter(Number(tabBtn.dataset.step || 0));
        });
    });

    document.getElementById('btnStoryPrev')?.addEventListener('click', () => renderChapter(currentStep - 1));
    document.getElementById('btnStoryNext')?.addEventListener('click', () => renderChapter(currentStep + 1));

    if (btnPlayPause) {
        btnPlayPause.addEventListener('click', () => {
            isPlaying = !isPlaying;
            btnPlayPause.innerHTML = isPlaying
                ? '<i class="bi bi-pause-fill me-1"></i><span>Jeda Animasi Cerita</span>'
                : '<i class="bi bi-play-fill me-1"></i><span>Lanjutkan Cerita</span>';
        });
    }

    // Smooth timer loop for chapters + sequential workflow pulse + org spotlight
    let flowIdx = 0;
    let orgIdx = 0;
    const flowCards = document.querySelectorAll('.story-flow-step-card');
    const orgCards = document.querySelectorAll('.story-org-card');

    window.setInterval(() => {
        if (!isPlaying || document.hidden) return;
        if (rolePill && roleText) {
            rolePill.classList.add('is-switching');
            window.setTimeout(() => {
                roleIdx = (roleIdx + 1) % roles.length;
                roleText.textContent = roles[roleIdx];
                rolePill.classList.remove('is-switching');
            }, 240);
        }
    }, 3400);

    window.setInterval(() => {
        if (!isPlaying || document.hidden) return;
        flowIdx = (flowIdx + 1) % Math.max(1, flowCards.length);
        flowCards.forEach((el, i) => el.classList.toggle('is-pulse-step', i === flowIdx));

        orgIdx = (orgIdx + 1) % Math.max(1, orgCards.length);
        orgCards.forEach((el, i) => el.classList.toggle('is-org-active', i === orgIdx));
    }, 2400);

    function tickProgress(now) {
        const dt = now - lastTick;
        lastTick = now;
        if (isPlaying && !document.hidden) {
            elapsed += dt;
            if (elapsed >= stepDurationMs) {
                renderChapter(currentStep + 1);
            }
            if (progressFill) {
                progressFill.style.width = `${Math.min(100, (elapsed / stepDurationMs) * 100).toFixed(1)}%`;
            }
        }
        requestAnimationFrame(tickProgress);
    }

    const mascotCard = document.getElementById('btnMascotCard');
    const mascotSpeechEl = document.getElementById('mascotSpeechText');
    const mascotExtraQuotes = [
        '"Klik tiap bab cerita di bawah atau jelajahi Peta Spasial 21 Kecamatan Kab. Jombang!"',
        '"Tahukah Anda? Pegawai BAPPERIDA juga aktif memilah sampah lewat Bank Sampah Kantor!"',
        '"Sinergi perencanaan infrastruktur & riset inovasi membuat pembangunan Jombang lebih tepat sasaran!"',
        '"Salam SIGAP! Mari pantau kinerja anggaran SMART & IKPA secara transparan!"'
    ];
    let mascotQuoteIdx = 0;
    if (mascotCard) {
        const triggerMascotGreet = () => {
            mascotCard.classList.remove('is-greeting');
            void mascotCard.offsetWidth;
            mascotCard.classList.add('is-greeting');
            if (mascotSpeechEl) {
                mascotSpeechEl.textContent = mascotExtraQuotes[mascotQuoteIdx % mascotExtraQuotes.length];
                mascotQuoteIdx++;
            }
        };
        mascotCard.addEventListener('click', triggerMascotGreet);
        mascotCard.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                triggerMascotGreet();
            }
        });
    }

    renderChapter(0);
    requestAnimationFrame(tickProgress);
});
</script>
@endpush
