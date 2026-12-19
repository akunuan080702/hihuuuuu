<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="api-dashboard-url" content="{{ route('api.dashboard') }}">
    <meta name="session-ping-url" content="{{ route('session.ping') }}">
    <meta name="dashboard-home-url" content="{{ route('dashboard') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/img/favicon-infraswil.png') }}?v=20261207e">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=20261207e">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <title>@yield('title', ($breadcrumb ?? 'Dashboard') . ' - Bidang INFRASWIL BAPPERIDA Kab. Jombang')</title>

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}?v=20261217d" rel="stylesheet">
    @stack('styles')
</head>
<body data-page="{{ $activePage ?? 'overview' }}">
<div id="scrollProgressBar" class="scroll-progress-bar no-print" aria-hidden="true"></div>
@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdmin();
    $currPage = $activePage ?? 'overview';
    $isOverview = $currPage === 'overview';
    $showFilters = $showFilters ?? true;
    $defaultTahun = (int) (\App\Models\SatuanKerja::orderBy('id')->value('tahun_aktif') ?? now()->year);

    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tglIndo = now('Asia/Jakarta')->format('d') . ' ' . ($bulanIndo[(int) now('Asia/Jakarta')->format('n')] ?? now('Asia/Jakarta')->format('F')) . ' ' . now('Asia/Jakarta')->format('Y');
    $jamWib = now('Asia/Jakarta')->format('H:i');

    $monitoringNav = [
        ['id' => 'overview',    'href' => route('dashboard'),   'icon' => 'bi-speedometer2',  'label' => 'Ringkasan INFRASWIL'],
        ['id' => 'peta',        'href' => route('peta'),        'icon' => 'bi-geo-alt-fill',  'label' => 'Peta GIS & Detektor'],
        ['id' => 'bank-sampah', 'href' => route('bank-sampah'), 'icon' => 'bi-recycle',       'label' => 'Bank Sampah Kantor'],
        ['id' => 'gedung',           'href' => route('gedung'),           'icon' => 'bi-building',      'label' => 'Gedung BAPPERIDA'],
        ['id' => 'profil-infraswil', 'href' => route('profil-infraswil'), 'icon' => 'bi-compass-fill',  'label' => 'Tentang INFRASWIL & BAPPERIDA'],
        ['id' => 'smart-ikpa',  'href' => route('smart-ikpa'),  'icon' => 'bi-award',         'label' => 'Nilai SMART & IKPA'],
        ['id' => 'anggaran',    'href' => route('anggaran'),    'icon' => 'bi-graph-up',      'label' => 'Pagu & Penyerapan'],
        ['id' => 'komposisi',   'href' => route('komposisi'),   'icon' => 'bi-pie-chart',     'label' => 'Komposisi & Volume RO'],
        ['id' => 'partisipasi', 'href' => route('partisipasi'), 'icon' => 'bi-check2-square', 'label' => 'Partisipasi Unit'],
    ];

    $orderedNav = $monitoringNav;
    if ($isAdmin) {
        $orderedNav[] = ['id' => 'crud', 'href' => route('crud.index'), 'icon' => 'bi-database-fill-gear', 'label' => 'Kelola Data CRUD'];
    }

    $nextNav = null;
    foreach ($orderedNav as $idx => $navItem) {
        if ($navItem['id'] === $currPage) {
            $nextNav = $idx < (count($orderedNav) - 1) ? $orderedNav[$idx + 1] : null;
            break;
        }
    }
@endphp
<div class="app-wrapper">
    <!-- Left Slide-Out Drawer Sidebar (Hidden by default; opened via 3-line toggle) -->
    <aside class="app-sidebar" aria-label="Navigasi Utama">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-icon js-glow-logo logo-infraswil" role="button" tabindex="0" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="background: rgba(255,255,255,0.94); padding: 2px;">
                <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL" style="width:100%; height:100%; object-fit:contain;">
            </span>
            <span class="brand-text">INFRASWIL</span>
        </a>

        <div class="sidebar-emblem">
            <div class="sidebar-emblem-circle js-glow-logo logo-jombang" role="button" tabindex="0" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="padding: 3px;">
                <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="sidebar-emblem-label">
                BIDANG INFRASWIL<br><span style="font-weight:400; opacity:0.85; font-size:11px;">BAPPERIDA Kab. Jombang</span>
            </div>
        </div>

        <div class="sidebar-section-label">Menu Utama</div>
        <ul class="sidebar-nav">
            @foreach ($monitoringNav as $item)
                <li>
                    <a href="{{ $item['href'] }}"
                       class="sidebar-nav-link {{ $currPage === $item['id'] ? 'active' : '' }}"
                       title="{{ $item['label'] }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span class="sidebar-nav-text">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="sidebar-section-label">Pengelolaan &amp; Excel</div>
        <ul class="sidebar-nav">
            @if ($isAdmin)
                <li>
                    <a href="{{ route('crud.index') }}"
                       class="sidebar-nav-link {{ $currPage === 'crud' ? 'active' : '' }}"
                       title="Input & Import Excel">
                        <i class="bi bi-file-earmark-excel-fill"></i>
                        <span class="sidebar-nav-text">Input &amp; Import Excel</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('crud.index', ['tab' => 'users']) }}"
                       class="sidebar-nav-link"
                       title="Manajemen User">
                        <i class="bi bi-people"></i>
                        <span class="sidebar-nav-text">Manajemen User</span>
                    </a>
                </li>
            @endif
            <li>
                <a href="{{ route('logout.get') }}" class="sidebar-nav-link" title="Keluar ke Halaman Login">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="sidebar-nav-text">Keluar</span>
                </a>
            </li>
        </ul>
    </aside>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Main Column -->
    <div class="app-main">
        <!-- Top Navbar -->
        <header class="app-topbar">
            <div class="topbar-left">
                <button type="button" id="btnSidebarToggle" class="btn-sidebar-toggle" aria-label="Buka Menu Sidebar" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>
                <span id="topbarInstitution" class="topbar-institution text-uppercase">
                    BIDANG INFRASWIL &middot; BAPPERIDA KABUPATEN JOMBANG
                </span>
            </div>
            <div class="topbar-right">
                <button type="button" id="btnQuickNav" class="btn-quick-search d-none d-md-inline-flex" title="Cari Menu Cepat (Ctrl+K)">
                    <i class="bi bi-search"></i>
                    <span>Cari Menu</span>
                    <kbd>Ctrl+K</kbd>
                </button>

                <div class="theme-switcher" role="group" aria-label="Pilih Tema Tampilan">
                    <button type="button" class="theme-pill-btn" data-theme-value="light" title="Mode Terang">
                        <i class="bi bi-sun-fill text-warning"></i><span>Terang</span>
                    </button>
                    <button type="button" class="theme-pill-btn" data-theme-value="dark" title="Mode Malam">
                        <i class="bi bi-moon-stars-fill text-info"></i><span>Malam</span>
                    </button>
                    <button type="button" class="theme-pill-btn" data-theme-value="amoled" title="Mode AMOLED Hitam Pekat">
                        <i class="bi bi-stars" style="color: #22d3ee;"></i><span>AMOLED</span>
                    </button>
                </div>

                @if (!$isOverview)
                    <a href="{{ route('dashboard') }}" class="btn-primary-luxury">
                        <i class="bi bi-house-door"></i><span>Dashboard</span>
                    </a>
                @endif
                @if ($isAdmin && $currPage !== 'crud')
                    <a href="{{ route('crud.index') }}" class="btn-excel-luxury">
                        <i class="bi bi-file-earmark-excel-fill"></i><span>Input / Excel</span>
                    </a>
                @endif

                <div class="dropdown">
                    <button type="button" class="user-menu-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar-circle">
                            {{ strtoupper(substr($user->nama_lengkap ?? $user->username ?? 'U', 0, 1)) }}
                        </span>
                        <span class="d-none d-md-inline text-start lh-sm">
                            <span class="d-block fw-semibold" style="font-size: 12px;">
                                {{ $user->nama_lengkap ?? $user->username }}
                            </span>
                            <span class="d-block text-muted" style="font-size: 10px; text-transform: uppercase;">
                                {{ $user->role ?? 'viewer' }}
                            </span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu shadow-lg">
                        <li class="px-3 py-2 border-bottom" style="border-color: var(--border-soft) !important;">
                            <div class="small fw-bold">{{ $user->nama_lengkap ?? '' }}</div>
                            <div class="small text-muted">{{ '@' . ($user->username ?? '') }}</div>
                        </li>
                        @if ($isAdmin)
                            <li>
                                <a class="dropdown-item small py-2" href="{{ route('crud.index') }}">
                                    <i class="bi bi-database-fill-gear me-2 text-success"></i>Kelola Data CRUD
                                </a>
                            </li>
                        @endif
                        <li>
                            <button type="button" id="btnToggleFullscreen" class="dropdown-item small py-2">
                                <i class="bi bi-arrows-fullscreen me-2 text-info"></i>Mode Layar Penuh
                            </button>
                        </li>
                        <li>
                            <button type="button" id="btnHelpGuide" class="dropdown-item small py-2" data-bs-toggle="modal" data-bs-target="#helpGuideModal">
                                <i class="bi bi-question-circle me-2 text-warning"></i>Panduan Aplikasi
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item small py-2" data-bs-toggle="modal" data-bs-target="#changeOwnPasswordModal">
                                <i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Password Saya
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item small py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="app-content">
            <!-- Kop Surat Resmi (Hanya Tampil Saat Cetak / Export PDF) -->
            <header class="print-only-header">
                <div class="print-kop-row">
                    <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang" class="print-kop-logo">
                    <div class="print-kop-text">
                        <div class="print-kop-pemkab">PEMERINTAH KABUPATEN JOMBANG</div>
                        <div class="print-kop-opd">
                            BADAN PERENCANAAN PEMBANGUNAN,<br>RISET, DAN INOVASI DAERAH
                        </div>
                        <div class="print-kop-addr">
                            Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419
                        </div>
                        <div class="print-kop-contact">
                            Telepon: (0321) 861560 &bull; Pos-el: bappeda@jombangkab.go.id &bull; Laman: bappeda.jombangkab.go.id
                        </div>
                    </div>
                    <div class="print-kop-spacer" aria-hidden="true"></div>
                </div>
                <div class="print-kop-divider"></div>

                <div class="print-doc-title-wrap">
                    <div class="print-doc-title">LAPORAN MONITORING BIDANG INFRASTRUKTUR &amp; KEWILAYAHAN (INFRASWIL)</div>
                    <div class="print-doc-sub">Sub-Laporan: {{ $breadcrumb ?? 'Ringkasan Dashboard' }} &mdash; Bidang INFRASWIL BAPPERIDA Kab. Jombang</div>
                </div>

                <div class="print-doc-meta">
                    <div>
                        <div><span class="meta-k">Unit INFRASWIL / OPD</span>: <span id="printMetaSatker">351701 - BIDANG INFRASWIL BAPPERIDA JOMBANG</span></div>
                        <div><span class="meta-k">Tahun Anggaran</span>: <span id="printMetaTahun">{{ $defaultTahun }}</span> &nbsp;&bull;&nbsp; <strong>Periode:</strong> <span id="printMetaBulan">Desember</span></div>
                    </div>
                    <div class="text-end">
                        <div><strong>Tanggal Cetak</strong> : {{ $tglIndo }} ({{ $jamWib }} WIB)</div>
                        <div><strong>Dicetak Oleh</strong> : {{ $user->nama_lengkap ?? $user->username }} ({{ strtoupper((string) ($user->role ?? 'USER')) }})</div>
                    </div>
                </div>
            </header>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 no-print">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small" style="font-size: 12px;">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumb ?? 'Ringkasan Dashboard' }}</li>
                    </ol>
                </nav>
            </div>

            <section class="hero-banner">
                <div class="hero-building-bg" aria-hidden="true">
                    <img src="{{ asset('assets/img/gedung-bapperida-jombang.jpg') }}?v=20261217b" alt="" class="hero-building-img">
                </div>
                <div class="d-flex align-items-center gap-3 hero-banner-content">
                    <div class="hero-logos-pair d-none d-sm-flex">
                        <button type="button" class="hero-logo-box js-glow-logo logo-jombang d-flex align-items-center justify-content-center rounded-3 p-1" aria-pressed="false" style="width:52px; height:52px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.22);" title="Klik logo Kab. Jombang untuk menyalakan cahaya">
                            <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Lambang Kabupaten Jombang" style="width:40px; height:40px; object-fit:contain;">
                        </button>
                        <button type="button" class="hero-logo-box js-glow-logo logo-infraswil d-flex align-items-center justify-content-center rounded-3 p-1" aria-pressed="false" style="width:52px; height:52px; background:rgba(16,185,129,0.16); border:1px solid rgba(52,211,153,0.35);" title="Klik logo INFRASWIL untuk menyalakan cahaya">
                            <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL" style="width:40px; height:40px; object-fit:contain;">
                        </button>
                    </div>
                    <div>
                        <div class="hero-eyebrow">
                            <span class="hero-live-dot"></span>
                            <span>Bidang INFRASWIL &middot; BAPPERIDA Kab. Jombang</span>
                        </div>
                        <h1 id="pageSatkerTitle" class="page-title hero-brand-title text-uppercase">
                            {{ $heading ?? 'BIDANG INFRASWIL — BAPPERIDA JOMBANG' }}
                        </h1>
                        @if (!empty($subtitle))
                            <div class="hero-subtitle">{{ $subtitle }}</div>
                        @endif
                    </div>
                </div>
                <div class="page-meta-pills hero-banner-content">
                    <span class="hero-pill d-none d-lg-inline-flex"><i class="bi bi-clock"></i><span id="liveClockPill">--:-- WIB</span></span>
                    @if ($showFilters)
                        <span class="hero-pill"><i class="bi bi-building"></i>Kode: <strong id="metaKodeSatker">351701</strong></span>
                        <span class="hero-pill"><i class="bi bi-calendar3"></i>TA: <strong id="metaTahunAktif">{{ $defaultTahun }}</strong></span>
                    @endif
                    <span class="hero-pill"><i class="bi bi-layers"></i>{{ $breadcrumb ?? 'Ringkasan Dashboard' }}</span>
                </div>
            </section>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('error') }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>
                    <strong>Validasi Gagal:</strong> {{ $errors->first() }}
                </div>
            @endif

            <div id="apiAlert" class="alert alert-danger d-none" role="alert"></div>
            <div id="emptyDataNotice" class="alert alert-info d-none py-2 px-3 small" role="alert"></div>
            <div id="statusAlert" class="alert d-none" role="alert"></div>

            @if ($showFilters)
                <!-- Filter & Action Toolbar -->
                <section class="filter-bar mb-3 no-print">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-5 col-lg-4">
                            <label for="filterSatker" class="form-label small fw-semibold mb-1"><i class="bi bi-building text-primary me-1"></i>Unit INFRASWIL / OPD</label>
                            <select id="filterSatker" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-5 col-md-3 col-lg-2">
                            <label for="filterTahun" class="form-label small fw-semibold mb-1"><i class="bi bi-calendar3 text-info me-1"></i>Tahun</label>
                            <select id="filterTahun" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-7 col-md-4 col-lg-2">
                            <label for="filterBulan" class="form-label small fw-semibold mb-1"><i class="bi bi-calendar-check text-warning me-1"></i>Bulan IKPA</label>
                            <select id="filterBulan" class="form-select form-select-sm"></select>
                        </div>
                        <div class="col-12 col-lg-4 d-flex gap-2 justify-content-lg-end flex-wrap pt-1 pt-lg-0">
                            <button type="button" id="btnRefreshDash" class="btn btn-soft-primary">
                                <i class="bi bi-arrow-clockwise"></i><span>Refresh</span>
                            </button>
                            <button type="button" id="btnExportPageExcel" class="btn btn-soft-success">
                                <i class="bi bi-file-earmark-excel-fill"></i><span>Excel</span>
                            </button>
                            <button type="button" id="btnPrintDash" class="btn btn-soft-secondary">
                                <i class="bi bi-printer-fill"></i><span>PDF</span>
                            </button>
                        </div>
                    </div>
                </section>
            @endif

            @yield('content')

            @php
                $sigPath = storage_path('app/pdf_signature.json');
                $sigJson = is_file($sigPath) ? json_decode((string) file_get_contents($sigPath), true) : [];
                $pdfSign = is_array($sigJson) ? array_merge([
                    'kota' => 'Jombang',
                    'jabatan' => 'Kepala BAPPERIDA Kabupaten Jombang',
                    'nama_pejabat' => '',
                    'nip' => '....................................................',
                ], array_filter($sigJson, fn ($v) => $v !== null && $v !== '')) : [
                    'kota' => 'Jombang',
                    'jabatan' => 'Kepala BAPPERIDA Kabupaten Jombang',
                    'nama_pejabat' => '',
                    'nip' => '....................................................',
                ];
            @endphp
            <!-- Blok Pengesahan / Tanda Tangan (Hanya Tampil Saat Cetak / PDF) -->
            <section class="print-only-signature" aria-label="Pengesahan Laporan">
                <div class="print-sign-note">
                    <div>Dokumen dicetak otomatis melalui Sistem Monitoring Bidang INFRASWIL</div>
                    <div>BAPPERIDA Kabupaten Jombang &bull; {{ $tglIndo }}</div>
                </div>
                <div class="print-sign-box">
                    <div>{{ $pdfSign['kota'] }}, {{ $tglIndo }}</div>
                    <div class="fw-bold mt-1">{{ $pdfSign['jabatan'] }}</div>
                    <div class="print-sign-space"></div>
                    @if (!empty($pdfSign['nama_pejabat']))
                        <div class="fw-bold text-decoration-underline">{{ $pdfSign['nama_pejabat'] }}</div>
                    @else
                        <div class="print-sign-line"></div>
                    @endif
                    <div class="print-sign-nip">NIP. {{ $pdfSign['nip'] }}</div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="app-footer no-print">
            <div>
                Copyright &copy; 2026 <a href="{{ route('dashboard') }}">Bidang INFRASWIL &mdash; BAPPERIDA Kab. Jombang</a>.
            </div>
            <div>
                <strong>Sistem Monitoring INFRASWIL</strong> &bull; Kab. Jombang
            </div>
        </footer>
    </div>
</div>

<!-- Modal Pencarian Cepat / Command Palette (Ctrl+K) -->
<div class="modal fade no-print" id="quickNavModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-surface); color:var(--text-main); border-color:var(--border-color); border-radius:16px; overflow:hidden;">
            <div class="modal-header py-2 px-3" style="border-bottom-color: var(--border-soft);">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-search fs-6"></i></span>
                    <input type="search" id="quickNavInput" class="form-control border-0 bg-transparent shadow-none" placeholder="Ketik nama menu, halaman, atau aksi (mis. Peta, SMART, Excel)..." autocomplete="off">
                    <span class="badge bg-secondary-subtle text-secondary align-self-center">ESC</span>
                </div>
            </div>
            <div class="modal-body p-2" id="quickNavList" style="max-height: 360px; overflow-y: auto;">
                @foreach ($orderedNav as $nav)
                    <a href="{{ $nav['href'] }}" class="quick-nav-item" data-q="{{ strtolower($nav['label'] . ' ' . $nav['id']) }}">
                        <span class="quick-nav-icon"><i class="bi {{ $nav['icon'] }}"></i></span>
                        <span class="flex-grow-1 fw-semibold small">{{ $nav['label'] }}</span>
                        <i class="bi bi-arrow-right-short text-muted fs-5"></i>
                    </a>
                @endforeach
                <button type="button" class="quick-nav-item w-100 text-start border-0" data-q="ubah password profil akun" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#changeOwnPasswordModal">
                    <span class="quick-nav-icon"><i class="bi bi-shield-lock"></i></span>
                    <span class="flex-grow-1 fw-semibold small">Ubah Password Akun Saya</span>
                    <i class="bi bi-key text-muted"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Panduan Penggunaan Cepat -->
<div class="modal fade no-print" id="helpGuideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-surface); color:var(--text-main); border-color:var(--border-color); border-radius:16px;">
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-book-half text-primary me-2"></i>Panduan Cepat Sistem Bidang INFRASWIL — BAPPERIDA Jombang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body small">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100" style="background:var(--bg-surface-alt); border-color:var(--border-soft) !important;">
                            <div class="fw-bold mb-1"><i class="bi bi-geo-alt-fill text-primary me-1"></i>Peta GIS Open-Source &amp; Bank Sampah Kantor</div>
                            <p class="text-muted mb-0"><strong>Peta GIS &amp; Detektor</strong> memetakan 21 Kecamatan &amp; infrastruktur Kab. Jombang secara terpisah, sedangkan <strong>Bank Sampah Kantor</strong> mengelola administrasi penyetor pegawai/bidang &amp; buku setoran sampah terpilah internal BAPPERIDA.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100" style="background:var(--bg-surface-alt); border-color:var(--border-soft) !important;">
                            <div class="fw-bold mb-1"><i class="bi bi-file-earmark-excel-fill text-success me-1"></i>Input CRUD &amp; Import Excel</div>
                            <p class="text-muted mb-0">Admin dapat menekan tombol hijau <strong>Input / Excel</strong> di atas untuk mengunduh template multi-sheet, mengimpor file <code>.xlsx/.csv</code> secara massal, atau mengedit data per bagian.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100" style="background:var(--bg-surface-alt); border-color:var(--border-soft) !important;">
                            <div class="fw-bold mb-1"><i class="bi bi-printer-fill text-info me-1"></i>Cetak PDF Resmi Ber-Kop Surat</div>
                            <p class="text-muted mb-0">Setiap halaman monitoring memiliki tombol <strong>PDF</strong> yang otomatis mencetak laporan lengkap dengan Kop Surat resmi, metadata filter aktif, dan tanda tangan Kepala BAPPERIDA (atur nama/NIP di <em>Users &amp; Audit</em>).</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border h-100" style="background:var(--bg-surface-alt); border-color:var(--border-soft) !important;">
                            <div class="fw-bold mb-1"><i class="bi bi-trophy-fill text-warning me-1"></i>Peringkat OPD &amp; Peringatan Dini</div>
                            <p class="text-muted mb-0">Pada Ringkasan Dashboard, klik baris mana saja pada tabel <strong>Peringkat Antar-Unit INFRASWIL</strong> untuk beralih cepat ke unit tersebut. Cek skor &lt; 80 pada panel <strong>Peringatan Dini</strong> di halaman SMART &amp; IKPA.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top-color: var(--border-soft);">
                <button type="button" class="btn btn-soft-primary btn-sm" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ubah Password Saya -->
<div class="modal fade no-print" id="changeOwnPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('profile.password') }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main); border-color:var(--border-color);">
            @csrf
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Ubah Password Akun Saya ({{ $user->username }})</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Password Saat Ini</label>
                    <input type="password" name="current_password" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Password Baru (min 5 karakter)</label>
                    <input type="password" name="new_password" class="form-control form-control-sm" minlength="5" required>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" class="form-control form-control-sm" minlength="5" required>
                </div>
            </div>
            <div class="modal-footer" style="border-top-color: var(--border-soft);">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-primary-luxury"><i class="bi bi-save"></i><span>Simpan Password</span></button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Container, Floating Mascot Companion & Navigation Dock -->
<div id="smartToastContainer" class="smart-toast-container no-print" aria-live="polite"></div>

<div id="globalMascotBuddy" class="mascot-floating-buddy no-print" aria-label="Pemandu Maskot SI-SIGAP">
    <div id="globalMascotCard" class="mascot-buddy-card" role="dialog" aria-hidden="true">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 10.5px;">
                <i class="bi bi-stars me-1"></i>SI-SIGAP &bull; INFRASWIL
            </span>
            <button type="button" id="btnCloseMascotCard" class="btn-close" style="font-size: 10px;" aria-label="Tutup sapaan maskot"></button>
        </div>
        <p id="globalMascotMessage" class="small mb-2" style="color: var(--text-secondary); line-height: 1.48;">
            Halo! Saya SI-SIGAP, pemandu digital Bidang INFRASWIL BAPPERIDA Kab. Jombang.
        </p>
        <div class="d-flex align-items-center justify-content-between gap-2">
            <button type="button" id="btnMascotNextTip" class="btn btn-sm btn-soft-primary py-0 px-2 rounded-pill" style="font-size: 11px;">
                <i class="bi bi-chat-dots me-1"></i>Sapa Lagi
            </button>
            @if ($currPage !== 'profil-infraswil')
                <a href="{{ route('profil-infraswil') }}" class="btn btn-sm btn-soft-success py-0 px-2 rounded-pill text-decoration-none" style="font-size: 11px;">
                    Cerita Bidang &rarr;
                </a>
            @endif
        </div>
    </div>

    <button type="button" id="btnGlobalMascot" class="mascot-buddy-trigger" aria-expanded="false" title="Klik Maskot SI-SIGAP Bidang INFRASWIL">
        <span class="mascot-buddy-avatar">
            <img src="{{ asset('assets/img/maskot-infraswil.jpg') }}?v=20261217d" alt="Maskot SI-SIGAP INFRASWIL">
        </span>
        <span class="mascot-buddy-tag">
            <span class="fw-bold" style="font-size: 11.5px;">SI-SIGAP</span>
            <span class="text-muted" style="font-size: 10px;"><span class="hero-live-dot d-inline-block me-1" style="width:6px;height:6px;"></span>Pemandu Web</span>
        </span>
    </button>
</div>

<nav class="floating-nav-dock no-print" aria-label="Navigasi Mengambang Antar Halaman">
    @if (!$isOverview)
        <button type="button" id="btnPageBack" class="btn btn-soft-secondary dock-btn js-page-back" title="Kembali ke halaman sebelumnya">
            <i class="bi bi-arrow-left"></i><span>Kembali</span>
        </button>
    @endif
    @if (!empty($nextNav))
        <a href="{{ $nextNav['href'] }}"
           class="btn-primary-luxury dock-btn page-nav-link"
           title="Selanjutnya: {{ $nextNav['label'] }}">
            <span class="d-none d-sm-inline">Lanjut: {{ $nextNav['label'] }}</span>
            <span class="d-inline d-sm-none">Lanjut</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    @endif
    <button type="button" id="btnScrollTop" class="btn-scroll-top" title="Kembali ke atas" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>
</nav>

<script src="{{ asset('assets/vendor/jquery/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/vendor/sheetjs/xlsx.full.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.js') }}?v=20261217c"></script>
@stack('scripts')
</body>
</html>
