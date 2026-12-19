<?php
declare(strict_types=1);

$pageConfig = [
    'id'          => 'peta',
    'docTitle'    => 'Peta Kabupaten Jombang - BAPPERIDA Jombang',
    'heading'     => 'PETA WILAYAH KABUPATEN JOMBANG',
    'subtitle'    => 'Visualisasi Geografis Wilayah Perencanaan 21 Kecamatan & Aliran Sungai Brantas',
    'breadcrumb'  => 'Peta Kab. Jombang',
    'showFilters' => false,
];

require __DIR__ . '/includes/layout_start.php';

$mapFile = __DIR__ . '/assets/img/peta-jombang-data.json';
$mapData = is_file($mapFile) ? json_decode((string) file_get_contents($mapFile), true) : [];
$viewBox = $mapData['viewBox'] ?? '0 0 800 720';
$boundaryPath = $mapData['boundaryPath'] ?? '';
$brantasPath = $mapData['brantasPath'] ?? '';
$landmarks = $mapData['landmarks'] ?? [];
$cx = 364.5; $cy = 352.3;
foreach ($landmarks as $lm) {
    if (!empty($lm['main'])) { $cx = (float) $lm['x']; $cy = (float) $lm['y']; break; }
}
$labelOffsets = [
    'Ploso'      => ['anchor' => 'end', 'dx' => -10, 'dy' => 4],
    'Bandar Kdm' => ['anchor' => 'end', 'dx' => -10, 'dy' => -6],
    'Perak'      => ['anchor' => 'end', 'dx' => -10, 'dy' => 14],
    'Diwek'      => ['anchor' => 'end', 'dx' => -10, 'dy' => 10],
    'Ngoro'      => ['anchor' => 'end', 'dx' => -10, 'dy' => 10],
];
?>

<section class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card">
            <div><div class="kpi-strip-label">Wilayah Administrasi</div><div class="kpi-strip-value">21 Kecamatan</div><div class="kpi-strip-sub">Pemerintah Kabupaten Jombang</div></div>
            <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-map-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card">
            <div><div class="kpi-strip-label">Luas Daerah</div><div class="kpi-strip-value">1.159,5 km&sup2;</div><div class="kpi-strip-sub">Provinsi Jawa Timur</div></div>
            <div class="kpi-icon-box kpi-icon-emerald"><i class="bi bi-bounding-box"></i></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="kpi-strip-card">
            <div><div class="kpi-strip-label">Cakupan Wilayah</div><div class="kpi-strip-value">306 Desa/Kel</div><div class="kpi-strip-sub">Titik Fokus: BAPPERIDA Kab. Jombang</div></div>
            <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-houses-fill"></i></div>
        </div>
    </div>
</section>

<section class="row g-3">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small d-inline-flex align-items-center gap-2">
                    <span class="hero-live-dot"></span>
                    <span>Peta Interaktif Wilayah Kabupaten Jombang</span>
                </span>
                <span id="dashActiveKecamatan" class="header-period">Fokus: Kantor BAPPERIDA Kab. Jombang</span>
            </div>
            <div class="dash-card-body">
                <?php if ($boundaryPath !== ''): ?>
                <div class="dash-map-wrap py-3">
                    <svg class="dash-jombang-svg" style="max-width: 560px; max-height: 460px;" viewBox="<?= htmlspecialchars($viewBox, ENT_QUOTES, 'UTF-8') ?>" role="img" aria-label="Peta Kabupaten Jombang">
                        <defs>
                            <linearGradient id="dashJbgFill" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#2563eb" stop-opacity="0.22"/>
                                <stop offset="100%" stop-color="#0ea5e9" stop-opacity="0.14"/>
                            </linearGradient>
                            <linearGradient id="dashRadarBeam" x1="50%" y1="50%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.28"/>
                                <stop offset="100%" stop-color="#38bdf8" stop-opacity="0"/>
                            </linearGradient>
                            <clipPath id="dashJbgClip">
                                <path d="<?= htmlspecialchars($boundaryPath, ENT_QUOTES, 'UTF-8') ?>"/>
                            </clipPath>
                        </defs>
                        <path class="dash-map-region" d="<?= htmlspecialchars($boundaryPath, ENT_QUOTES, 'UTF-8') ?>" fill="url(#dashJbgFill)"/>
                        <g clip-path="url(#dashJbgClip)">
                            <?php for ($gx = 120; $gx <= 680; $gx += 70): ?>
                                <line class="dash-map-grid" x1="<?= $gx ?>" y1="60" x2="<?= $gx ?>" y2="660"/>
                            <?php endfor; ?>
                            <?php for ($gy = 100; $gy <= 640; $gy += 70): ?>
                                <line class="dash-map-grid" x1="90" y1="<?= $gy ?>" x2="710" y2="<?= $gy ?>"/>
                            <?php endfor; ?>
                            <path class="dash-radar-sweep"
                                  style="transform-origin: <?= $cx ?>px <?= $cy ?>px;"
                                  d="M<?= $cx ?>,<?= $cy ?> L<?= $cx + 340 ?>,<?= $cy - 120 ?> A360,360 0 0,1 <?= $cx + 340 ?>,<?= $cy + 120 ?> Z"
                                  fill="url(#dashRadarBeam)"/>
                        </g>
                        <path class="dash-map-runner" d="<?= htmlspecialchars($boundaryPath, ENT_QUOTES, 'UTF-8') ?>"/>
                        <?php if ($brantasPath !== ''): ?>
                            <path class="dash-brantas-base" d="<?= htmlspecialchars($brantasPath, ENT_QUOTES, 'UTF-8') ?>"/>
                            <path class="dash-brantas-flow" d="<?= htmlspecialchars($brantasPath, ENT_QUOTES, 'UTF-8') ?>"/>
                            <text class="dash-map-label" x="230" y="274" style="font-style: italic; font-size: 10px; opacity: 0.8;">Sungai Brantas</text>
                        <?php endif; ?>
                        <?php foreach ($landmarks as $idx => $lm): ?>
                            <?php if (!empty($lm['main'])) continue; ?>
                            <line class="dash-kec-link" x1="<?= $cx ?>" y1="<?= $cy ?>" x2="<?= (float) $lm['x'] ?>" y2="<?= (float) $lm['y'] ?>"
                                  style="animation-delay: -<?= number_format($idx * 0.25, 2, '.', '') ?>s;"/>
                        <?php endforeach; ?>
                        <?php foreach ($landmarks as $idx => $lm): ?>
                            <?php if (!empty($lm['main'])) continue; ?>
                            <?php $cfg = $labelOffsets[$lm['name']] ?? ['anchor' => 'start', 'dx' => 10, 'dy' => 4]; ?>
                            <g class="dash-kec-node" data-kecamatan="<?= htmlspecialchars('Kecamatan ' . $lm['name'], ENT_QUOTES, 'UTF-8') ?>">
                                <circle class="dash-kec-pulse" cx="<?= (float) $lm['x'] ?>" cy="<?= (float) $lm['y'] ?>" r="7"
                                        style="animation-delay: -<?= number_format($idx * 0.35, 2, '.', '') ?>s;"/>
                                <circle class="dash-kec-dot" cx="<?= (float) $lm['x'] ?>" cy="<?= (float) $lm['y'] ?>" r="3.6"/>
                                <text class="dash-map-label" x="<?= (float) $lm['x'] + $cfg['dx'] ?>" y="<?= (float) $lm['y'] + $cfg['dy'] ?>"
                                      text-anchor="<?= $cfg['anchor'] ?>"><?= htmlspecialchars($lm['name'], ENT_QUOTES, 'UTF-8') ?></text>
                            </g>
                        <?php endforeach; ?>
                        <g class="dash-kec-node" data-kecamatan="Kantor BAPPERIDA Kab. Jombang">
                            <circle class="dash-bap-radar" style="transform-origin: <?= $cx ?>px <?= $cy ?>px;" cx="<?= $cx ?>" cy="<?= $cy ?>" r="28"/>
                            <circle class="dash-bap-radar dash-bap-radar--2" style="transform-origin: <?= $cx ?>px <?= $cy ?>px;" cx="<?= $cx ?>" cy="<?= $cy ?>" r="28"/>
                            <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="6.5" fill="#f59e0b" stroke="#ffffff" stroke-width="2.2"/>
                            <g transform="translate(<?= $cx - 86 ?>, <?= $cy - 36 ?>)">
                                <rect width="172" height="22" rx="11" fill="rgba(15, 23, 42, 0.90)" stroke="#f59e0b" stroke-width="1.2"/>
                                <circle cx="13" cy="11" r="3.5" fill="#fbbf24"/>
                                <text x="23" y="14.7" fill="#f8fafc" font-size="10.5" font-weight="700">BAPPERIDA Kab. Jombang</text>
                            </g>
                        </g>
                    </svg>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var dashFocus = document.getElementById('dashActiveKecamatan');
        document.querySelectorAll('.dash-kec-node[data-kecamatan]').forEach(function (node) {
            node.addEventListener('mouseenter', function () {
                if (dashFocus) dashFocus.textContent = 'Fokus: ' + (node.getAttribute('data-kecamatan') || 'Kantor BAPPERIDA Kab. Jombang');
            });
            node.addEventListener('mouseleave', function () {
                if (dashFocus) dashFocus.textContent = 'Fokus: Kantor BAPPERIDA Kab. Jombang';
            });
        });
    });
</script>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
