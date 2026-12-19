<?php
declare(strict_types=1);

$pageConfig = [
    'id'          => 'gedung',
    'docTitle'    => 'Gedung Kantor BAPPERIDA - Kab. Jombang',
    'heading'     => 'GEDUNG KANTOR BAPPERIDA KAB. JOMBANG',
    'subtitle'    => 'Profil Gedung Kantor Utama (d/h BAPPEDA) — Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang',
    'breadcrumb'  => 'Gedung BAPPERIDA',
    'showFilters' => false,
];

require __DIR__ . '/includes/layout_start.php';
?>

<section class="row g-3">
    <div class="col-12">
        <div class="dash-card building-showcase-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-building-check text-warning me-1"></i>Gedung Kantor BAPPERIDA (d/h BAPPEDA) Kabupaten Jombang</span>
                <span class="header-period">Kantor Utama</span>
            </div>
            <div class="row g-0 align-items-stretch">
                <div class="col-12 col-lg-6">
                    <div class="building-photo-wrap" style="min-height: 360px;" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#buildingPhotoModal" title="Klik untuk memperbesar foto gedung">
                        <img src="assets/img/gedung-bappeda-jombang.jpg" alt="Gedung Kantor BAPPERIDA (d/h BAPPEDA) Kabupaten Jombang" class="building-photo-img">
                        <div class="building-photo-overlay">
                            <span class="badge rounded-pill bg-dark bg-opacity-75 text-white border border-light border-opacity-25">
                                <i class="bi bi-camera-fill text-warning me-1"></i>Klik untuk Perbesar Foto
                            </span>
                            <span class="building-zoom-hint"><i class="bi bi-arrows-fullscreen"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="dash-card-body justify-content-center p-4">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill" style="background: rgba(37, 99, 235, 0.14); color: var(--accent-primary); font-weight: 700;">
                                <i class="bi bi-building me-1"></i>Pemerintah Kabupaten Jombang
                            </span>
                            <span class="badge rounded-pill" style="background: rgba(245, 158, 11, 0.16); color: #f59e0b; font-weight: 600;">
                                BAPPERIDA (d/h BAPPEDA)
                            </span>
                        </div>
                        <h2 class="h4 fw-bold mb-2" style="color: var(--text-main);">
                            Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah
                        </h2>
                        <p class="mb-4" style="color: var(--text-secondary);">
                            Gedung kantor pusat koordinasi perencanaan pembangunan daerah, penelitian, pengembangan, inovasi daerah, serta monitoring dan evaluasi pelaksanaan anggaran (E-Monev SMART &amp; IKPA) di lingkungan Pemerintah Kabupaten Jombang.
                        </p>
                        <div class="d-flex flex-column gap-2 small">
                            <div class="building-info-chip"><i class="bi bi-geo-alt-fill text-danger"></i><span>Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419</span></div>
                            <div class="building-info-chip"><i class="bi bi-telephone-fill text-success"></i><span>Telepon: (0321) 861560</span></div>
                            <div class="building-info-chip"><i class="bi bi-envelope-fill text-info"></i><span>Pos-el: bappeda@jombangkab.go.id</span></div>
                            <div class="building-info-chip"><i class="bi bi-globe text-primary"></i><span>Laman Resmi: bappeda.jombangkab.go.id</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="buildingPhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-surface); color: var(--text-main); border-color: var(--border-color); overflow: hidden;">
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-building me-2 text-warning"></i>Gedung Kantor BAPPERIDA (d/h BAPPEDA) Kabupaten Jombang
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img src="assets/img/gedung-bappeda-jombang.jpg" alt="Gedung Kantor BAPPERIDA Kabupaten Jombang" class="w-100 d-block" style="max-height: 75vh; object-fit: cover;">
            </div>
            <div class="modal-footer justify-content-between py-2 px-3 small" style="border-top-color: var(--border-soft); color: var(--text-muted);">
                <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kabupaten Jombang</span>
                <button type="button" class="btn btn-sm btn-soft-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
