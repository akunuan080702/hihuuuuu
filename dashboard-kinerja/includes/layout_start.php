<?php
/**
 * Shared Layout Top: Head, Sidebar, Topbar, Page Header & Filter Bar
 *
 * Expected variable: $pageConfig (array)
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$activeMenu   = $pageConfig['id'] ?? 'overview';
$docTitle     = $pageConfig['docTitle'] ?? 'Dashboard Monitoring Anggaran dan Kinerja - BAPPERIDA Jombang';
$breadcrumb   = $pageConfig['breadcrumb'] ?? 'Dashboard';
$showFilters  = $pageConfig['showFilters'] ?? true;
$isManagePage = ($activeMenu === 'kelola-data');

$authUser = $isManagePage ? requireAdmin() : requireAuth();
$isAdmin  = (($authUser['role'] ?? '') === 'admin');

$monitoringItems = [
    ['id' => 'overview',     'href' => 'index.php',       'icon' => 'bi-speedometer2',             'label' => 'Ringkasan Dashboard'],
    ['id' => 'peta',         'href' => 'peta.php',        'icon' => 'bi-geo-alt',                  'label' => 'Peta Kab. Jombang'],
    ['id' => 'gedung',       'href' => 'gedung.php',      'icon' => 'bi-building',                 'label' => 'Gedung BAPPERIDA'],
    ['id' => 'smart-ikpa',   'href' => 'smart-ikpa.php',  'icon' => 'bi-award',                    'label' => 'Nilai SMART & IKPA'],
    ['id' => 'anggaran',     'href' => 'anggaran.php',    'icon' => 'bi-graph-up',                 'label' => 'Pagu & Penyerapan'],
    ['id' => 'komposisi',    'href' => 'komposisi.php',   'icon' => 'bi-pie-chart',                'label' => 'Komposisi & Volume RO'],
    ['id' => 'partisipasi',  'href' => 'partisipasi.php', 'icon' => 'bi-check2-square',            'label' => 'Partisipasi Satker'],
];
$manageItems = [
    ['id' => 'kelola-data', 'href' => 'kelola-data.php', 'icon' => 'bi-file-earmark-spreadsheet', 'label' => 'Input & Import Excel', 'adminOnly' => true],
    ['id' => 'users',       'href' => 'users.php',       'icon' => 'bi-people',                   'label' => $isAdmin ? 'Manajemen User' : 'Profil & Password', 'adminOnly' => false],
];

$orderedNavItems = $monitoringItems;
foreach ($manageItems as $mItem) {
    if (!empty($mItem['adminOnly']) && !$isAdmin) {
        continue;
    }
    $orderedNavItems[] = $mItem;
}

$prevNav = null;
$nextNav = null;
foreach ($orderedNavItems as $idx => $navItem) {
    if ($navItem['id'] === $activeMenu) {
        $prevNav = $idx > 0 ? $orderedNavItems[$idx - 1] : null;
        $nextNav = $idx < (count($orderedNavItems) - 1) ? $orderedNavItems[$idx + 1] : null;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" type="image/png" href="assets/img/logo-jombang.png">
    <title><?= htmlspecialchars($docTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/vendor/datatables/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body data-page="<?= htmlspecialchars($activeMenu, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-wrapper">
    <!-- Left Sidebar -->
    <aside class="app-sidebar" aria-label="Navigasi Utama">
        <a href="index.php" class="sidebar-brand">
            <span class="brand-icon" style="background: #ffffff; padding: 2px;">
                <img src="assets/img/logo-jombang.png" alt="Logo Kabupaten Jombang" style="width:100%; height:100%; object-fit:contain;">
            </span>
            <span class="brand-text">BAPPERIDA</span>
        </a>

        <div class="sidebar-emblem">
            <div class="sidebar-emblem-circle" title="Pemerintah Kabupaten Jombang" style="padding: 3px;">
                <img src="assets/img/logo-jombang.png" alt="Lambang Kabupaten Jombang" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div class="sidebar-emblem-label">
                BAPPERIDA<br><span style="font-weight:400; opacity:0.85; font-size:11px;">Kab. Jombang</span>
            </div>
        </div>

        <div class="sidebar-section-label">Menu Monitoring</div>
        <ul class="sidebar-nav">
            <?php foreach ($monitoringItems as $item): ?>
                <li>
                    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                       class="sidebar-nav-link <?= $activeMenu === $item['id'] ? 'active' : '' ?>"
                       title="<?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>">
                        <i class="bi <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                        <span class="sidebar-nav-text"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="sidebar-section-label">Pengelolaan &amp; Akun</div>
        <ul class="sidebar-nav">
            <?php foreach ($manageItems as $item): ?>
                <?php if (!empty($item['adminOnly']) && !$isAdmin) continue; ?>
                <li>
                    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                       class="sidebar-nav-link <?= $activeMenu === $item['id'] ? 'active' : '' ?>"
                       title="<?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>">
                        <i class="bi <?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                        <span class="sidebar-nav-text"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Main Content Wrapper -->
    <div class="app-main">
        <!-- Top Navbar -->
        <header class="app-topbar">
            <div class="topbar-left">
                <button type="button" id="btnSidebarToggle" class="btn-sidebar-toggle" aria-label="Toggle Sidebar">
                    <i class="bi bi-list"></i>
                </button>
                <span id="topbarInstitution" class="topbar-institution">
                    BAPPERIDA KABUPATEN JOMBANG &middot; PEMERINTAH KABUPATEN JOMBANG
                </span>
            </div>
            <div class="topbar-right">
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
                <?php if ($isManagePage): ?>
                    <a href="index.php" class="btn-primary-luxury">
                        <i class="bi bi-arrow-left"></i><span>Dashboard</span>
                    </a>
                <?php elseif ($isAdmin): ?>
                    <a href="kelola-data.php" class="btn-excel-luxury">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i><span>Input / Excel</span>
                    </a>
                <?php endif; ?>

                <div class="dropdown">
                    <button type="button" class="user-menu-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar-circle">
                            <?= htmlspecialchars(strtoupper(substr((string) ($authUser['nama_lengkap'] ?? $authUser['username'] ?? 'U'), 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="d-none d-md-inline text-start lh-sm">
                            <span class="d-block fw-semibold" style="font-size: 12px;">
                                <?= htmlspecialchars($authUser['nama_lengkap'] ?? $authUser['username'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="d-block text-muted" style="font-size: 10px; text-transform: uppercase;">
                                <?= htmlspecialchars($authUser['role'] ?? 'viewer', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu shadow-lg">
                        <li class="px-3 py-2 border-bottom" style="border-color: var(--border-soft) !important;">
                            <div class="small fw-bold"><?= htmlspecialchars($authUser['nama_lengkap'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="text-muted" style="font-size: 11px;">@<?= htmlspecialchars($authUser['username'] ?? '', ENT_QUOTES, 'UTF-8') ?> &middot; <?= $isAdmin ? 'Administrator' : 'Viewer' ?></div>
                        </li>
                        <li>
                            <a class="dropdown-item small py-2" href="users.php">
                                <i class="bi bi-person-gear me-2 text-primary"></i><?= $isAdmin ? 'Manajemen User & Audit' : 'Profil & Ganti Password' ?>
                            </a>
                        </li>
                        <?php if ($isAdmin): ?>
                        <li>
                            <a class="dropdown-item small py-2" href="kelola-data.php">
                                <i class="bi bi-file-earmark-excel me-2 text-success"></i>Kelola Data &amp; Excel
                            </a>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider my-1" style="border-color: var(--border-soft);"></li>
                        <li>
                            <a class="dropdown-item small py-2 text-danger fw-semibold" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar (Logout)
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="app-content">
            <?php
            date_default_timezone_set('Asia/Jakarta');
            $bulanIndo = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $tglPrintIndo = date('d') . ' ' . ($bulanIndo[(int) date('n')] ?? date('F')) . ' ' . date('Y');
            ?>
            <!-- Kop Surat Resmi (Hanya Tampil Saat Cetak / Export PDF) -->
            <header class="print-only-header">
                <div class="print-kop-row">
                    <img src="assets/img/logo-jombang.png" alt="Lambang Kabupaten Jombang" class="print-kop-logo">
                    <div class="print-kop-text">
                        <div class="print-kop-pemkab">PEMERINTAH KABUPATEN JOMBANG</div>
                        <div class="print-kop-opd">BADAN PERENCANAAN PEMBANGUNAN, RISET, DAN INOVASI DAERAH</div>
                        <div class="print-kop-alias">(BAPPERIDA &mdash; d/h BAPPEDA)</div>
                        <div class="print-kop-addr">
                            Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419
                        </div>
                        <div class="print-kop-contact">
                            Telepon: (0321) 861560 &bull; Pos-el: bappeda@jombangkab.go.id &bull; Laman: bappeda.jombangkab.go.id
                        </div>
                    </div>
                </div>
                <div class="print-kop-divider"></div>

                <div class="print-doc-title-wrap">
                    <div class="print-doc-title">LAPORAN MONITORING ANGGARAN DAN KINERJA DAERAH</div>
                    <div class="print-doc-sub">Sub-Laporan: <?= htmlspecialchars($breadcrumb, ENT_QUOTES, 'UTF-8') ?> &mdash; Sistem E-Monev SMART / IKPA</div>
                </div>

                <div class="print-doc-meta">
                    <div>
                        <div><strong>Satuan Kerja</strong> : <span id="printMetaSatker">351701 - BAPPERIDA Kabupaten Jombang</span></div>
                        <div><strong>Tahun Anggaran</strong> : <span id="printMetaTahun">2021</span> &nbsp;|&nbsp; <strong>Periode</strong> : <span id="printMetaBulan">Desember</span></div>
                    </div>
                    <div class="text-end">
                        <div><strong>Tanggal Cetak</strong> : <?= htmlspecialchars($tglPrintIndo, ENT_QUOTES, 'UTF-8') ?> (<?= date('H:i') ?> WIB)</div>
                        <div><strong>Dicetak Oleh</strong> : <?= htmlspecialchars($authUser['nama_lengkap'] ?? $authUser['username'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars(strtoupper((string) ($authUser['role'] ?? 'USER')), ENT_QUOTES, 'UTF-8') ?>)</div>
                    </div>
                </div>
            </header>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 no-print">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small" style="font-size: 12px;">
                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($breadcrumb, ENT_QUOTES, 'UTF-8') ?></li>
                    </ol>
                </nav>
            </div>

            <section class="hero-banner">
                <div class="d-flex align-items-center gap-3 hero-banner-content">
                    <div class="hero-logo-box d-none d-sm-flex align-items-center justify-content-center rounded-3 p-1" style="width:58px; height:58px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.2); flex-shrink:0;" title="Lambang Kabupaten Jombang">
                        <img src="assets/img/logo-jombang.png" alt="Lambang Kabupaten Jombang" style="width:46px; height:46px; object-fit:contain;">
                    </div>
                    <div>
                        <div class="hero-eyebrow">
                            <span class="hero-live-dot"></span>
                            <span>BAPPERIDA Kabupaten Jombang &middot; E-Monev</span>
                        </div>
                        <h1 id="pageSatkerTitle" class="page-title">
                            <?= htmlspecialchars($pageConfig['heading'] ?? 'BAPPERIDA KABUPATEN JOMBANG', ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                        <?php if (!empty($pageConfig['subtitle'])): ?>
                            <div class="hero-subtitle"><?= htmlspecialchars($pageConfig['subtitle'], ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="page-meta-pills hero-banner-content">
                    <span class="hero-pill d-none d-lg-inline-flex"><i class="bi bi-clock"></i><span id="liveClockPill">--:-- WIB</span></span>
                    <?php if (!$isManagePage): ?>
                        <span class="hero-pill"><i class="bi bi-building"></i>Kode: <strong id="metaKodeSatker">351701</strong></span>
                        <span class="hero-pill"><i class="bi bi-calendar3"></i>TA: <strong id="metaTahunAktif">2021</strong></span>
                    <?php endif; ?>
                    <span class="hero-pill"><i class="bi bi-layers"></i><?= htmlspecialchars($breadcrumb, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </section>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'forbidden'): ?>
                <div class="alert alert-warning py-2 px-3 small" role="alert">
                    <i class="bi bi-shield-lock me-1"></i>Halaman <strong>Input &amp; Import Excel</strong> hanya dapat diakses oleh akun Administrator.
                </div>
            <?php endif; ?>
            <div id="apiAlert" class="alert alert-danger d-none" role="alert"></div>
            <div id="emptyDataNotice" class="alert alert-info d-none py-2 px-3 small" role="alert"></div>
            <div id="statusAlert" class="alert d-none" role="alert"></div>

            <?php if ($showFilters): ?>
                <!-- Filter & Action Toolbar -->
                <section class="filter-bar mb-3 no-print">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-5 col-lg-4">
                            <label for="filterSatker" class="form-label small fw-semibold mb-1"><i class="bi bi-building text-primary me-1"></i>Satuan Kerja</label>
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
            <?php endif; ?>
