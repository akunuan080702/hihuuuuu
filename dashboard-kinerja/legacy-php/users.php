<?php
declare(strict_types=1);

$pageConfig = [
    'id'                => 'users',
    'docTitle'          => 'Profil & Manajemen User - BAPPERIDA Jombang',
    'heading'           => 'Profil, Keamanan & Manajemen User',
    'subtitle'          => 'Ganti password akun dan kelola hak akses pengguna dashboard',
    'breadcrumb'        => 'Manajemen User',
    'showFilters'       => false,
    'includeDataTables' => false,
    'includeCharts'     => false,
    'script'            => 'assets/js/users.js',
];

require __DIR__ . '/includes/layout_start.php';
?>

<div class="row g-3 mb-3">
    <!-- Ganti Password Sendiri -->
    <div class="col-12 col-lg-5">
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="fw-semibold small"><i class="bi bi-shield-lock me-1 text-primary"></i>Ganti Password Saya</div>
                <span class="header-period"><?= htmlspecialchars($authUser['username'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="dash-card-body">
                <form id="formChangePassword">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password Lama</label>
                        <input type="password" id="oldPassword" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password Baru (min. 6 karakter)</label>
                        <input type="password" id="newPassword" class="form-control form-control-sm" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" id="confirmPassword" class="form-control form-control-sm" minlength="6" required>
                    </div>
                    <button type="submit" class="btn-primary-luxury">
                        <i class="bi bi-check2-circle"></i><span>Simpan Password Baru</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php if ($isAdmin): ?>
    <!-- Manajemen User (Admin) -->
    <div class="col-12 col-lg-7">
        <div class="dash-card">
            <div class="dash-card-header">
                <div class="fw-semibold small"><i class="bi bi-people-fill me-1 text-success"></i>Daftar Pengguna</div>
                <button type="button" id="btnOpenAddUser" class="btn-excel-luxury">
                    <i class="bi bi-person-plus-fill"></i><span>Tambah User</span>
                </button>
            </div>
            <div class="dash-card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-smart mb-0" id="tableUsers">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th class="text-center">Role</th>
                                <th class="text-center" style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if ($isAdmin): ?>
<!-- Audit Log -->
<div class="dash-card">
    <div class="dash-card-header">
        <div class="fw-semibold small"><i class="bi bi-clock-history me-1 text-warning"></i>Riwayat Aktivitas Terakhir (Audit Log)</div>
        <button type="button" id="btnReloadUsers" class="btn btn-soft-secondary">
            <i class="bi bi-arrow-clockwise"></i><span>Refresh</span>
        </button>
    </div>
    <div class="dash-card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-smart mb-0" id="tableAuditLogs">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Bagian</th>
                        <th>Satker</th>
                        <th>Tahun</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-surface); color: var(--text-main); border-color: var(--border-color);">
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold" id="userModalTitle">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formSaveUser">
                <div class="modal-body">
                    <input type="hidden" id="usrId">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" id="usrUsername" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="usrNama" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Role</label>
                        <select id="usrRole" class="form-select form-select-sm">
                            <option value="viewer">Viewer (Hanya Lihat Dashboard)</option>
                            <option value="admin">Admin (Kelola Data &amp; User)</option>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold" id="usrPwdLabel">Password (min. 6 karakter)</label>
                        <input type="password" id="usrPassword" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="modal-footer" style="border-top-color: var(--border-soft);">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
