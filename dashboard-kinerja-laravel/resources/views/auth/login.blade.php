@php
    $viewBox = $mapData['viewBox'] ?? '0 0 800 720';
    $boundaryPath = $mapData['boundaryPath'] ?? '';
    $brantasPath = $mapData['brantasPath'] ?? '';
    $landmarks = is_array($mapData['landmarks'] ?? null) ? $mapData['landmarks'] : [];
    $cx = 364.5;
    $cy = 352.3;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/img/favicon-infraswil.png') }}?v=20261207e">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=20261207e">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <title>Masuk - Portal Bidang INFRASWIL BAPPERIDA Kab. Jombang</title>

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}?v=20261209" rel="stylesheet">

    <style>
        .login-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 58px 16px 18px;
            position: relative;
            overflow-x: hidden;
            background: #071329;
        }

        .login-hero-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .login-hero-bg-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 44%;
            animation: heroBuildingPan 26s ease-in-out infinite alternate;
        }

        .login-hero-bg-scrim {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(960px circle at 50% 45%, rgba(15, 23, 42, 0.36), rgba(7, 17, 38, 0.72) 78%),
                linear-gradient(180deg, rgba(8, 17, 38, 0.42) 0%, rgba(8, 17, 38, 0.28) 50%, rgba(6, 15, 34, 0.82) 100%);
        }

        html[data-theme="dark"] .login-hero-bg-scrim {
            background:
                radial-gradient(960px circle at 50% 45%, rgba(6, 14, 32, 0.56), rgba(4, 9, 22, 0.84) 78%),
                linear-gradient(180deg, rgba(4, 9, 22, 0.58) 0%, rgba(4, 9, 22, 0.44) 50%, rgba(3, 7, 18, 0.90) 100%);
        }

        html[data-theme="amoled"] .login-hero-bg-scrim {
            background:
                radial-gradient(960px circle at 50% 45%, rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.90) 80%),
                linear-gradient(180deg, rgba(0, 0, 0, 0.68) 0%, rgba(0, 0, 0, 0.54) 50%, rgba(0, 0, 0, 0.94) 100%);
        }

        .login-bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(56, 189, 248, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 1;
        }

        .login-building-corner {
            position: fixed;
            top: 16px;
            left: 20px;
            z-index: 30;
        }

        .login-theme-corner {
            position: fixed;
            top: 16px;
            right: 20px;
            z-index: 30;
        }

        .login-stage {
            width: 100%;
            max-width: 920px;
            background-color: var(--bg-surface);
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 24px;
            box-shadow: 0 26px 70px rgba(2, 6, 23, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            overflow: hidden;
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: 1.02fr 0.98fr;
            min-height: 495px;
        }

        html[data-theme="dark"] .login-stage,
        html[data-theme="amoled"] .login-stage {
            box-shadow: 0 28px 75px rgba(0, 0, 0, 0.82), inset 0 1px 0 rgba(251, 191, 36, 0.16);
        }

        /* Kolom Kiri: Peta 3D Kab. Jombang Full-Height */
        .login-map-pane {
            position: relative;
            padding: 18px 14px;
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: stretch;
            overflow: hidden;
            border-right: 1px solid rgba(56, 189, 248, 0.25);
            background: #071329;
        }

        .login-map-backdrop-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: 0.34;
            filter: saturate(1.15) contrast(1.06);
        }

        .login-map-backdrop-scrim {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(380px circle at 50% 48%, rgba(14, 165, 233, 0.14), rgba(6, 15, 34, 0.84) 75%),
                linear-gradient(180deg, rgba(6, 15, 34, 0.72) 0%, rgba(6, 15, 34, 0.24) 45%, rgba(6, 15, 34, 0.82) 100%);
            pointer-events: none;
        }

        .login-map-canvas {
            position: relative;
            z-index: 2;
            flex: 1;
            min-height: 325px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -4px -10px;
            padding: 2px 0;
        }

        .login-map-3d-svg {
            width: 100%;
            height: 100%;
            max-height: 380px;
            shape-rendering: geometricPrecision;
            image-rendering: -webkit-optimize-contrast;
            filter: drop-shadow(0 12px 22px rgba(2, 132, 199, 0.44));
            animation: loginMapGentleFloat 5s ease-in-out infinite alternate;
        }
        .login-map-neighbor-label {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.6px;
            fill: rgba(148, 163, 184, 0.62);
        }
        .login-map-coord-label {
            font-size: 11px;
            font-weight: 600;
            fill: rgba(125, 211, 252, 0.55);
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
        .login-map-pin-label {
            font-size: 12.5px;
            font-weight: 700;
            fill: #f8fafc;
            paint-order: stroke;
            stroke: rgba(6, 16, 36, 0.92);
            stroke-width: 3.5px;
            stroke-linejoin: round;
        }
        .login-map-beam {
            fill: none;
            stroke: #fbbf24;
            stroke-width: 5.5;
            stroke-linecap: round;
            stroke-dasharray: 110 2400;
            animation: loginMapBeamOrbit 6s linear infinite;
        }
        .login-map-footer-pill {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            color: #cbd5e1;
            background: rgba(10, 20, 42, 0.78);
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 12px;
            padding: 8px 12px;
        }
        @keyframes loginMapGentleFloat {
            0%   { transform: translateY(2px); }
            100% { transform: translateY(-4px); }
        }
        @keyframes loginMapBeamOrbit {
            0%   { stroke-dashoffset: 2510; }
            100% { stroke-dashoffset: 0; }
        }

        @media (max-width: 860px) {
            .login-shell {
                justify-content: flex-start;
                padding: 14px 12px 20px;
            }
            .login-building-corner {
                display: none;
            }
            .login-theme-corner {
                position: static;
                align-self: flex-end;
                margin-bottom: 10px;
            }
            .login-stage {
                grid-template-columns: 1fr;
                max-width: 460px;
                min-height: auto;
                border-radius: 20px;
            }
            .login-form-pane {
                order: -1;
            }
            .login-map-pane {
                min-height: 265px;
                padding: 14px 12px;
                border-right: none;
                border-top: 1px solid rgba(56, 189, 248, 0.25);
            }
            .login-map-canvas {
                min-height: 195px;
            }
            .login-map-3d-svg {
                max-height: 225px;
            }
        }

        .showcase-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.56);
            border: 1px solid rgba(251, 191, 36, 0.35);
            backdrop-filter: blur(8px);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #f8fafc;
        }

        /* Right Form Panel */
        .login-form-pane {
            padding: 24px 28px 22px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: var(--bg-surface);
        }

        @media (max-width: 575.98px) {
            .login-form-pane {
                padding: 20px 18px;
            }
        }

        .login-brand-row {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .login-logos-pair {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .login-logo-badge {
            position: relative;
            width: 68px;
            height: 68px;
            padding: 8px;
            border-radius: 18px;
            background: linear-gradient(145deg, rgba(37, 99, 235, 0.14), rgba(14, 165, 233, 0.16));
            border: 1px solid rgba(56, 189, 248, 0.32);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            overflow: hidden;
            outline: none;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.28s ease,
                        border-color 0.28s ease,
                        background 0.28s ease;
        }

        .login-logo-badge::after {
            content: '';
            position: absolute;
            inset: -40%;
            background: linear-gradient(120deg, transparent 30%, rgba(255, 255, 255, 0.65) 50%, transparent 70%);
            transform: translateX(-130%) rotate(15deg);
            pointer-events: none;
            opacity: 0;
        }

        .login-logo-badge img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.24s ease, filter 0.28s ease;
        }

        .login-logo-badge:hover {
            transform: translateY(-2px) scale(1.04);
            border-color: rgba(56, 189, 248, 0.6);
        }

        .login-logo-badge:active {
            transform: scale(0.93);
        }

        .login-logo-badge.logo-infraswil {
            background: linear-gradient(145deg, rgba(16, 185, 129, 0.16), rgba(245, 158, 11, 0.12));
            border-color: rgba(16, 185, 129, 0.36);
        }

        .login-logo-badge.logo-infraswil:hover {
            border-color: rgba(52, 211, 153, 0.72);
        }

        .login-logo-badge.logo-jombang.is-lit,
        .login-logo-badge.logo-jombang:active {
            transform: translateY(-2px) scale(1.06);
            background: radial-gradient(circle at 50% 45%, rgba(251, 191, 36, 0.32), rgba(14, 165, 233, 0.32));
            border-color: #38bdf8;
            box-shadow:
                0 0 0 2px rgba(56, 189, 248, 0.42),
                0 0 18px rgba(56, 189, 248, 0.75),
                0 0 34px rgba(251, 191, 36, 0.45),
                inset 0 0 14px rgba(255, 255, 255, 0.35);
        }

        .login-logo-badge.logo-infraswil.is-lit,
        .login-logo-badge.logo-infraswil:active {
            transform: translateY(-2px) scale(1.06);
            background: radial-gradient(circle at 50% 45%, rgba(251, 191, 36, 0.28), rgba(16, 185, 129, 0.38));
            border-color: #34d399;
            box-shadow:
                0 0 0 2px rgba(52, 211, 153, 0.48),
                0 0 18px rgba(16, 185, 129, 0.8),
                0 0 34px rgba(245, 158, 11, 0.45),
                inset 0 0 14px rgba(255, 255, 255, 0.32);
        }

        .login-logo-badge.is-lit img,
        .login-logo-badge:active img {
            transform: scale(1.08);
            filter: brightness(1.24) contrast(1.08) drop-shadow(0 0 8px rgba(255, 255, 255, 0.65));
        }

        .login-logo-badge.is-pulsing::after {
            opacity: 1;
            animation: logoLightSweep 0.65s ease-out forwards;
        }

        @keyframes logoLightSweep {
            0% { transform: translateX(-130%) rotate(15deg); opacity: 0.95; }
            100% { transform: translateX(130%) rotate(15deg); opacity: 0; }
        }

        .login-brand-copy {
            min-width: 0;
        }

        .login-brand-eyebrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #0284c7;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        [data-theme="dark"] .login-brand-eyebrow,
        [data-theme="amoled"] .login-brand-eyebrow {
            color: #38bdf8;
        }

        .login-brand-title {
            font-size: clamp(1.26rem, 2vw, 1.44rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            margin: 0;
            white-space: nowrap;
            background: linear-gradient(120deg, #0f172a 0%, #0369a1 55%, #059669 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            transition: filter 0.3s ease;
        }

        [data-theme="dark"] .login-brand-title,
        [data-theme="amoled"] .login-brand-title {
            background: linear-gradient(120deg, #ffffff 0%, #7dd3fc 58%, #34d399 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .login-brand-row.has-lit .login-brand-title {
            filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.38));
        }

        .login-brand-subtitle {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-muted);
            line-height: 1.35;
            margin-top: 2px;
            letter-spacing: 0.005em;
        }

        @media (max-width: 440px) {
            .login-logo-badge {
                width: 60px;
                height: 60px;
                border-radius: 16px;
            }
            .login-brand-title {
                white-space: normal;
            }
        }

        .login-input-group .input-group-text {
            background-color: var(--bg-surface-alt);
            border-color: var(--border-color);
            color: var(--text-muted);
            border-top-left-radius: 11px;
            border-bottom-left-radius: 11px;
        }

        .login-input-group .form-control {
            background-color: var(--bg-surface-alt);
            border-color: var(--border-color);
            color: var(--text-main);
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 13.5px;
        }

        .login-input-group .form-control:focus {
            background-color: var(--bg-surface);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .login-submit-btn {
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
        }

        .login-submit-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.36);
        }

        .login-submit-btn:disabled {
            opacity: 0.78;
            cursor: not-allowed;
        }

        .demo-accordion {
            margin-top: 16px;
            border-radius: 12px;
            background-color: var(--bg-surface-alt);
            border: 1px solid var(--border-soft);
            padding: 8px 12px;
            font-size: 12px;
        }

        .demo-accordion summary {
            cursor: pointer;
            font-weight: 600;
            color: var(--text-muted);
            list-style: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .demo-accordion summary::-webkit-details-marker {
            display: none;
        }

        .demo-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 8px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-soft);
            margin-top: 8px;
        }
    </style>
</head>
<body>
<div class="login-shell">
    <!-- Latar Belakang Penuh: Gedung 3D BAPPERIDA Kab. Jombang -->
    <div class="login-hero-bg" aria-hidden="true">
        <img src="{{ asset('assets/img/gedung-bappeda-3d.jpg') }}?v=20261207" alt="" class="login-hero-bg-img">
        <div class="login-hero-bg-scrim"></div>
    </div>
    <div class="login-bg-grid" aria-hidden="true"></div>

    <div class="login-building-corner">
        <span class="showcase-pill">
            <span class="hero-live-dot"></span>
            <span>BAPPERIDA Kab. Jombang &bull; Jl. KH. Wahid Hasyim No. 141</span>
        </span>
    </div>

    <div class="login-theme-corner">
        <div class="theme-switcher" role="group" aria-label="Pilih Tema Tampilan">
            <button type="button" class="theme-pill-btn" data-theme-value="light"><i class="bi bi-sun-fill text-warning"></i><span>Terang</span></button>
            <button type="button" class="theme-pill-btn" data-theme-value="dark"><i class="bi bi-moon-stars-fill text-info"></i><span>Malam</span></button>
            <button type="button" class="theme-pill-btn" data-theme-value="amoled"><i class="bi bi-stars" style="color: #22d3ee;"></i><span>AMOLED</span></button>
        </div>
    </div>

    <div class="login-stage">
        <!-- Kolom Kiri: Peta 3D Kab. Jombang -->
        <div class="login-map-pane">
            <img src="{{ asset('assets/img/peta-jombang-night.jpg') }}?v=20261207" alt="" class="login-map-backdrop-img" aria-hidden="true">
            <div class="login-map-backdrop-scrim" aria-hidden="true"></div>

            <div class="position-relative d-flex align-items-center justify-content-between gap-2" style="z-index: 2;">
                <span class="showcase-pill">
                    <i class="bi bi-geo-alt-fill text-info"></i>
                    <span>PETA SPASIAL JOMBANG</span>
                </span>
                <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-2 py-1" style="font-size: 10.5px;">
                    21 Kecamatan
                </span>
            </div>

            @if ($boundaryPath !== '')
                <div class="login-map-canvas" title="Visualisasi Peta 3D Kabupaten Jombang (21 Kecamatan)">
                    <svg class="login-map-3d-svg" viewBox="96 46 608 628" role="img" aria-label="Peta Diorama 3D Kab. Jombang">
                        <defs>
                            <clipPath id="loginVigClip">
                                <path d="{{ $boundaryPath }}"/>
                            </clipPath>
                        </defs>

                        <!-- Grid Koordinat & Cincin Jangkauan Spasial di sisi kanan-kiri -->
                        <g stroke="rgba(56, 189, 248, 0.16)" stroke-width="1" stroke-dasharray="4 6" fill="none">
                            <line x1="96" y1="185" x2="704" y2="185"/>
                            <line x1="96" y1="352" x2="704" y2="352"/>
                            <line x1="96" y1="520" x2="704" y2="520"/>
                            <line x1="210" y1="46" x2="210" y2="674"/>
                            <line x1="364.5" y1="46" x2="364.5" y2="674"/>
                            <line x1="535" y1="46" x2="535" y2="674"/>
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="195" stroke="rgba(56, 189, 248, 0.2)"/>
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="285" stroke="rgba(16, 185, 129, 0.16)"/>
                        </g>

                        <!-- Label Koordinat & Wilayah Berbatasan (kanan-kiri tidak kosong) -->
                        <text x="106" y="177" class="login-map-coord-label">7°25'S</text>
                        <text x="106" y="344" class="login-map-coord-label">7°33'S</text>
                        <text x="106" y="512" class="login-map-coord-label">7°42'S</text>
                        <text x="542" y="68" class="login-map-coord-label">112°22'E</text>

                        <text x="116" y="292" class="login-map-neighbor-label">KAB. NGANJUK</text>
                        <text x="118" y="486" class="login-map-neighbor-label">KAB. KEDIRI</text>
                        <text x="562" y="160" class="login-map-neighbor-label">KAB. LAMONGAN</text>
                        <text x="576" y="418" class="login-map-neighbor-label">KAB. MOJOKERTO</text>
                        <text x="116" y="618" class="login-map-coord-label">WILAYAH TENGAH JATIM</text>

                        <!-- Kompas Arah Mata Angin di Sisi Kanan Atas -->
                        <g transform="translate(650, 102)" opacity="0.88">
                            <circle cx="0" cy="0" r="22" fill="rgba(8, 17, 36, 0.72)" stroke="rgba(56, 189, 248, 0.45)" stroke-width="1.4"/>
                            <polygon points="0,-16 5,-2 0,-5 -5,-2" fill="#fbbf24"/>
                            <polygon points="0,16 4,2 0,5 -4,2" fill="#94a3b8"/>
                            <text x="0" y="-26" text-anchor="middle" font-size="11" font-weight="800" fill="#7dd3fc">U</text>
                        </g>

                        <!-- Lapisan Tebal Extrude 3D di bawah pulau Kab. Jombang -->
                        <path d="{{ $boundaryPath }}" transform="translate(0, 14)" fill="#064e3b" opacity="0.9"/>
                        <path d="{{ $boundaryPath }}" transform="translate(0, 7)" fill="#0284c7" opacity="0.95"/>
                        <g clip-path="url(#loginVigClip)">
                            <image href="{{ asset('assets/img/peta-jombang-3d.jpg') }}?v=20261207" x="120" y="55" width="560" height="615" preserveAspectRatio="xMidYMid slice"/>
                        </g>
                        <path d="{{ $boundaryPath }}" fill="none" stroke="#38bdf8" stroke-width="4.5"/>
                        <path class="login-map-beam" d="{{ $boundaryPath }}"/>
                        @if ($brantasPath !== '')
                            <path class="dash-brantas-flow" d="{{ $brantasPath }}"/>
                        @endif

                        <!-- Titik-Titik Kecamatan Sekitar agar kiri-tengah-kanan informatif -->
                        @foreach ($landmarks as $lm)
                            @if (empty($lm['main']))
                                @php
                                    $lx = (float) ($lm['x'] ?? 0);
                                    $ly = (float) ($lm['y'] ?? 0);
                                    $lname = (string) ($lm['name'] ?? '');
                                @endphp
                                <circle cx="{{ $lx }}" cy="{{ $ly }}" r="5.5" fill="#38bdf8" stroke="#081124" stroke-width="2"/>
                                <text x="{{ $lx + 9 }}" y="{{ $ly + 4 }}" class="login-map-pin-label">{{ $lname }}</text>
                            @endif
                        @endforeach

                        <circle class="dash-bap-radar" style="transform-origin: {{ $cx }}px {{ $cy }}px;" cx="{{ $cx }}" cy="{{ $cy }}" r="42"/>
                        <circle cx="{{ $cx }}" cy="{{ $cy }}" r="12" fill="#f59e0b" stroke="#ffffff" stroke-width="3.5"/>
                        <text x="{{ $cx + 16 }}" y="{{ $cy + 4 }}" class="login-map-pin-label" style="fill: #fde68a;">BAPPERIDA</text>
                    </svg>
                </div>
            @endif

            <div class="login-map-footer-pill">
                <span><i class="bi bi-record-circle-fill text-warning me-1"></i>Kantor BAPPERIDA</span>
                <span><i class="bi bi-water text-info me-1"></i>Sungai Brantas</span>
            </div>
        </div>

        <!-- Kolom Kanan: Form Login Fokus & Logo Besar -->
        <div class="login-form-pane">
            <div class="login-brand-row" id="loginBrandRow">
                <div class="login-logos-pair">
                    <button type="button"
                            class="login-logo-badge logo-jombang js-glow-logo"
                            aria-pressed="false"
                            title="Klik logo untuk menyalakan cahaya"
                            aria-label="Lambang Kabupaten Jombang">
                        <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang">
                    </button>
                    <button type="button"
                            class="login-logo-badge logo-infraswil js-glow-logo"
                            aria-pressed="false"
                            title="Klik logo untuk menyalakan cahaya"
                            aria-label="Logo Bidang INFRASWIL BAPPERIDA">
                        <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL BAPPERIDA">
                    </button>
                </div>
                <div class="login-brand-copy">
                    <div class="login-brand-eyebrow">
                        <i class="bi bi-stars" style="font-size: 0.65rem;"></i>
                        <span>BAPPERIDA Kab. Jombang</span>
                    </div>
                    <h1 class="login-brand-title">Bidang INFRASWIL</h1>
                    <div class="login-brand-subtitle">Portal E-Monev &amp; Spasial GIS</div>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-info py-2 px-3 small mb-3 rounded-3" role="status">
                    <i class="bi bi-info-circle-fill me-1"></i>{{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login.post') }}" autocomplete="off">
                @csrf
                <div class="mb-3">
                    <label for="inpUsername" class="form-label small fw-semibold">Username</label>
                    <div class="input-group login-input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" id="inpUsername" name="username" class="form-control" style="border-top-right-radius: 11px; border-bottom-right-radius: 11px;" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="inpPassword" class="form-label small fw-semibold">Password</label>
                    <div class="input-group login-input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" id="inpPassword" name="password" class="form-control" placeholder="Masukkan password" required>
                        <button type="button" id="btnTogglePass" class="btn btn-outline-secondary" style="border-color: var(--border-color); border-top-right-radius: 11px; border-bottom-right-radius: 11px;" title="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" id="btnLoginSubmit" class="login-submit-btn">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </div>
                <div class="d-grid mt-2">
                    <a href="{{ route('bank-sampah.online') }}" class="btn btn-outline-success btn-sm rounded-3 py-2 fw-semibold">
                        <i class="bi bi-recycle me-1"></i>Form Setoran Sampah Online Pegawai (Tanpa Login)
                    </a>
                </div>
            </form>

            <div class="text-center mt-3 small text-muted">
                <i class="bi bi-life-preserver me-1"></i>Lupa password atau kendala akun? Hubungi <strong>Administrator BAPPERIDA</strong>.
            </div>

            @if (app()->environment('local'))
            <details class="demo-accordion">
                <summary>
                    <span><i class="bi bi-key-fill text-warning me-1"></i>Akun Uji Coba Lokal (Demo)</span>
                    <i class="bi bi-chevron-down"></i>
                </summary>
                <div class="demo-row">
                    <div><span class="badge bg-primary me-1">Admin</span><code>admin</code> / <code>admin123</code></div>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-3 btn-fill-demo" data-u="admin" data-p="admin123">Pakai</button>
                </div>
                <div class="demo-row">
                    <div><span class="badge bg-secondary me-1">Viewer</span><code>pimpinan</code> / <code>pimpinan123</code></div>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-3 btn-fill-demo" data-u="pimpinan" data-p="pimpinan123">Pakai</button>
                </div>
                <div class="demo-row">
                    <div><span class="badge bg-success me-1">Petugas Bank</span><code>petugas_bank</code> / <code>petugas123</code></div>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill py-0 px-3 btn-fill-demo" data-u="petugas_bank" data-p="petugas123">Pakai</button>
                </div>
            </details>
            @endif
        </div>
    </div>

    <div class="mt-3 small text-light text-center" style="position: relative; z-index: 10; text-shadow: 0 1px 4px rgba(0, 0, 0, 0.7);">
        Copyright &copy; 2026 BAPPERIDA Kabupaten Jombang &middot; E-Monev SMART &amp; IKPA
    </div>
</div>

<script src="{{ asset('assets/js/theme.js') }}?v=20261208"></script>
<script>
    document.querySelectorAll('.btn-fill-demo').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('inpUsername').value = btn.dataset.u || '';
            document.getElementById('inpPassword').value = btn.dataset.p || '';
        });
    });

    const btnPass = document.getElementById('btnTogglePass');
    const inpPass = document.getElementById('inpPassword');
    if (btnPass && inpPass) {
        btnPass.addEventListener('click', () => {
            const isText = inpPass.type === 'text';
            inpPass.type = isText ? 'password' : 'text';
            btnPass.innerHTML = isText ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
        });
    }

    const brandRow = document.getElementById('loginBrandRow');
    const glowLogos = document.querySelectorAll('.js-glow-logo');
    glowLogos.forEach((logoBtn) => {
        logoBtn.addEventListener('click', () => {
            const lit = logoBtn.classList.toggle('is-lit');
            logoBtn.setAttribute('aria-pressed', lit ? 'true' : 'false');
            logoBtn.classList.remove('is-pulsing');
            void logoBtn.offsetWidth;
            logoBtn.classList.add('is-pulsing');
            if (brandRow) {
                const anyLit = Array.from(glowLogos).some((el) => el.classList.contains('is-lit'));
                brandRow.classList.toggle('has-lit', anyLit);
            }
        });
    });

    const loginForm = document.getElementById('loginForm');
    const btnSubmit = document.getElementById('btnLoginSubmit');
    if (loginForm && btnSubmit) {
        loginForm.addEventListener('submit', () => {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Memproses masuk...</span>';
        });
    }
</script>
</body>
</html>
