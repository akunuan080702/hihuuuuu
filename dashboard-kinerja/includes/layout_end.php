<?php
/**
 * Shared Layout Bottom: Footer & JavaScript Includes
 */
declare(strict_types=1);

$includeDataTables = $pageConfig['includeDataTables'] ?? true;
$includeCharts     = $pageConfig['includeCharts'] ?? true;
$includeXlsx       = $pageConfig['includeXlsx'] ?? true;
$pageScript        = $pageConfig['script'] ?? 'assets/js/dashboard.js';
?>
        <?php
        date_default_timezone_set('Asia/Jakarta');
        $bulanIndoEnd = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $tglSignIndo = date('d') . ' ' . ($bulanIndoEnd[(int) date('n')] ?? date('F')) . ' ' . date('Y');
        ?>
        <!-- Blok Pengesahan / Tanda Tangan (Hanya Tampil Saat Cetak / PDF) -->
        <section class="print-only-signature" aria-label="Pengesahan Laporan">
            <div class="print-sign-note">
                <div>Dokumen dicetak otomatis melalui Aplikasi Monitoring Anggaran &amp; Kinerja</div>
                <div>BAPPERIDA Kabupaten Jombang &bull; <?= htmlspecialchars($tglSignIndo, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="print-sign-box">
                <div>Jombang, <?= htmlspecialchars($tglSignIndo, ENT_QUOTES, 'UTF-8') ?></div>
                <div class="fw-bold mt-1">Kepala BAPPERIDA Kabupaten Jombang</div>
                <div class="print-sign-space"></div>
                <div class="print-sign-line"></div>
                <div class="print-sign-nip">NIP. ....................................................</div>
            </div>
        </section>
        </main>

        <!-- Footer -->
        <footer class="app-footer no-print">
            <div>
                Copyright &copy; 2026 <a href="index.php">BAPPERIDA Kabupaten Jombang</a>. All rights reserved.
            </div>
            <div>
                <strong>E-Monev BAPPERIDA</strong> 1.0.0
            </div>
        </footer>
    </div>
</div>

<!-- Toast Container & Floating Scroll-Following Navigation Dock -->
<div id="smartToastContainer" class="smart-toast-container no-print" aria-live="polite"></div>

<nav class="floating-nav-dock no-print" aria-label="Navigasi Mengambang Antar Halaman">
    <?php if (($activeMenu ?? 'overview') !== 'overview'): ?>
        <button type="button" id="btnPageBack" class="btn btn-soft-secondary dock-btn js-page-back" title="Kembali ke halaman sebelumnya">
            <i class="bi bi-arrow-left"></i><span>Kembali</span>
        </button>
    <?php endif; ?>
    <?php if (!empty($nextNav)): ?>
        <a href="<?= htmlspecialchars($nextNav['href'], ENT_QUOTES, 'UTF-8') ?>"
           class="btn-primary-luxury dock-btn page-nav-link"
           title="Selanjutnya: <?= htmlspecialchars($nextNav['label'], ENT_QUOTES, 'UTF-8') ?>">
            <span class="d-none d-sm-inline">Lanjut: <?= htmlspecialchars($nextNav['label'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="d-inline d-sm-none">Lanjut</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    <?php endif; ?>
    <button type="button" id="btnScrollTop" class="btn-scroll-top" title="Kembali ke atas" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>
</nav>

<script src="assets/vendor/jquery/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($includeDataTables): ?>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap5.min.js"></script>
<?php endif; ?>
<?php if ($includeCharts): ?>
<script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
<?php endif; ?>
<?php if ($includeXlsx): ?>
<script src="assets/vendor/sheetjs/xlsx.full.min.js"></script>
<?php endif; ?>
<script src="assets/js/theme.js"></script>
<script src="<?= htmlspecialchars($pageScript, ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>
