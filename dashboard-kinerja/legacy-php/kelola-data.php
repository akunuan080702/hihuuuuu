<?php
/**
 * Kelola Data & Import Excel - Dashboard Monitoring Anggaran dan Kinerja
 */
declare(strict_types=1);

$pageConfig = [
    'id'                => 'kelola-data',
    'docTitle'          => 'Kelola Data & Import Excel - BAPPERIDA Jombang',
    'heading'           => 'Input Data Manual & Import Excel',
    'subtitle'          => 'Kelola data melalui form manual atau impor langsung dari file Excel (.xlsx / .csv)',
    'breadcrumb'        => 'Kelola Data',
    'showFilters'       => false,
    'includeDataTables' => false,
    'includeCharts'     => false,
    'includeXlsx'       => true,
    'script'            => 'assets/js/kelola-data.js',
];

require __DIR__ . '/includes/layout_start.php';
?>

            <!-- Pilih Satker, Tahun, Bulan & Tambah Satker -->
            <div class="filter-bar mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="manageSatkerSelect" class="form-label small fw-semibold mb-1">
                            <i class="bi bi-building me-1 text-primary"></i>Satuan Kerja yang Dikelola
                        </label>
                        <select id="manageSatkerSelect" class="form-select form-select-sm"></select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="manageTahunInput" class="form-label small fw-semibold mb-1">Tahun Data</label>
                        <input type="number" id="manageTahunInput" class="form-control form-control-sm" min="2000" max="2100" value="2021">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="manageBulanSelect" class="form-label small fw-semibold mb-1">Bulan IKPA</label>
                        <select id="manageBulanSelect" class="form-select form-select-sm">
                            <option value="Januari">Januari</option>
                            <option value="Februari">Februari</option>
                            <option value="Maret">Maret</option>
                            <option value="April">April</option>
                            <option value="Mei">Mei</option>
                            <option value="Juni">Juni</option>
                            <option value="Juli">Juli</option>
                            <option value="Agustus">Agustus</option>
                            <option value="September">September</option>
                            <option value="Oktober">Oktober</option>
                            <option value="November">November</option>
                            <option value="Desember" selected>Desember</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="button" id="btnOpenNewSatker" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="bi bi-plus-circle me-1"></i>Satker Baru
                        </button>
                        <button type="button" id="btnDeleteSatker" class="btn btn-sm btn-outline-danger" title="Hapus Satker yang Dipilih">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 1: Upload & Template Excel -->
            <div class="dash-card mb-3">
                <div class="dash-card-header">
                    <div class="d-flex align-items-center gap-2 fw-semibold">
                        <span class="kpi-icon-box kpi-icon-emerald" style="width:32px; height:32px; font-size:15px; border-radius:9px;">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                        </span>
                        <span>Import &amp; Export File Excel (.xlsx / .xls / .csv)</span>
                    </div>
                    <button type="button" id="btnDownloadTemplate" class="btn-excel-luxury">
                        <i class="bi bi-download"></i><span>Download / Export Excel (.xlsx)</span>
                    </button>
                </div>
                <div class="dash-card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-12 col-lg-6">
                            <div id="excelDropzone" class="excel-dropzone" role="button" tabindex="0">
                                <input type="file" id="excelFileInput" class="d-none" accept=".xlsx,.xls,.csv">
                                <div class="excel-dropzone-icon">
                                    <i class="bi bi-cloud-arrow-up-fill"></i>
                                </div>
                                <div class="fw-semibold small mb-1">
                                    Seret &amp; lepas file Excel/CSV ke sini, atau <span class="text-success text-decoration-underline">klik untuk memilih file</span>
                                </div>
                                <div id="excelFileLabel" class="text-muted" style="font-size: 11.5px;">
                                    Mendukung format <code>.xlsx</code>, <code>.xls</code>, dan <code>.csv</code> (template multi-sheet atau 1 sheet)
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="p-3 rounded-3 border" style="background-color: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                                <label for="singleSheetTarget" class="form-label small fw-semibold mb-1">
                                    <i class="bi bi-sliders me-1 text-primary"></i>Target Bagian (jika file hanya 1 sheet / CSV)
                                </label>
                                <select id="singleSheetTarget" class="form-select form-select-sm mb-3">
                                    <option value="auto">Deteksi Otomatis (Nama Sheet Template)</option>
                                    <option value="satker">Identitas Satker</option>
                                    <option value="smart">Nilai SMART (Indikator)</option>
                                    <option value="ikpa">Nilai IKPA (Indikator)</option>
                                    <option value="pagu_realisasi_tahunan">Pagu &amp; Realisasi Tahunan</option>
                                    <option value="penyerapan_bulanan">Penyerapan Anggaran Bulanan</option>
                                    <option value="volume_ro">Persentase Volume RO</option>
                                    <option value="komposisi_akun">Komposisi Alokasi &amp; Realisasi Akun</option>
                                    <option value="partisipasi_satker">Partisipasi Satuan Kerja</option>
                                </select>
                                <div class="d-grid">
                                    <button type="button" id="btnImportExcel" class="btn-primary-luxury py-2" disabled>
                                        <i class="bi bi-cloud-upload-fill"></i><span>Impor Data ke Database</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="excelPreviewBox" class="mt-3 d-none">
                        <div class="alert alert-light border mb-0 py-2 px-3">
                            <div class="fw-semibold mb-1 small">Preview Isi File Excel yang Dipilih:</div>
                            <ul id="excelPreviewList" class="mb-2 small ps-3"></ul>
                            <ul class="nav nav-pills nav-sm mb-2 gap-1" id="excelPreviewTabs" role="tablist"></ul>
                            <div class="tab-content" id="excelPreviewTabContent"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Form Edit Manual per Bagian -->
            <div class="dash-card">
                <div class="dash-card-header">
                    <div class="d-flex align-items-center gap-2 fw-semibold">
                        <span class="kpi-icon-box kpi-icon-blue" style="width:32px; height:32px; font-size:15px; border-radius:9px;">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        <span>Edit Data Manual per Bagian</span>
                    </div>
                    <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-eye me-1"></i>Lihat Hasil di Dashboard
                    </a>
                </div>
                <div class="dash-card-body">
                    <ul class="nav nav-tabs-luxury" id="dataTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-satker" type="button">
                                <i class="bi bi-building"></i>Identitas &amp; RO
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-smart" type="button">
                                <i class="bi bi-award"></i>Nilai SMART
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-ikpa" type="button">
                                <i class="bi bi-bar-chart-line"></i>Nilai IKPA
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pagu" type="button">
                                <i class="bi bi-cash-coin"></i>Pagu Tahunan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-penyerapan" type="button">
                                <i class="bi bi-graph-up"></i>Penyerapan Bulanan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-komposisi" type="button">
                                <i class="bi bi-pie-chart"></i>Komposisi Akun
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-partisipasi" type="button">
                                <i class="bi bi-check2-square"></i>Partisipasi Satker
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- Tab 1: Identitas Satker & Volume RO -->
                        <div class="tab-pane fade show active" id="tab-satker" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <h6 class="fw-semibold border-bottom pb-2">Identitas Satuan Kerja</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Kode Satuan Kerja</label>
                                        <input type="text" id="inpKodeSatker" class="form-control form-control-sm">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Nama Satuan Kerja</label>
                                        <input type="text" id="inpNamaSatker" class="form-control form-control-sm">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Kementerian / Lembaga</label>
                                        <input type="text" id="inpKementerian" class="form-control form-control-sm">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Tahun Anggaran Aktif</label>
                                        <input type="number" id="inpTahunAktif" class="form-control form-control-sm" min="2000" max="2100">
                                    </div>
                                    <button type="button" id="btnSaveSatker" class="btn-primary-luxury">
                                        <i class="bi bi-save me-1"></i>Simpan Identitas Satker
                                    </button>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="fw-semibold border-bottom pb-2">Persentase Volume RO</h6>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Persentase Volume RO (Skala 0 - 200)</label>
                                        <input type="number" step="0.01" id="inpVolumeRoPct" class="form-control form-control-sm">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Keterangan</label>
                                        <input type="text" id="inpVolumeRoKet" class="form-control form-control-sm">
                                    </div>
                                    <button type="button" id="btnSaveVolumeRo" class="btn-primary-luxury">
                                        <i class="bi bi-save me-1"></i>Simpan Volume RO
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tab 2: Nilai SMART -->
                        <div class="tab-pane fade" id="tab-smart" role="tabpanel">
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Skor Total SMART</label>
                                    <input type="number" step="0.01" id="inpSmartTotal" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Predikat</label>
                                    <input type="text" id="inpSmartPredikat" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTableSmart">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Indikator</th>
                                            <th style="width:140px;">Nilai</th>
                                            <th style="width:110px;">Warna</th>
                                            <th style="width:70px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnAddSmartRow">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Indikator
                                </button>
                                <button type="button" class="btn-primary-luxury" id="btnSaveSmart">
                                    <i class="bi bi-save me-1"></i>Simpan Nilai SMART
                                </button>
                            </div>
                        </div>

                        <!-- Tab 3: Nilai IKPA -->
                        <div class="tab-pane fade" id="tab-ikpa" role="tabpanel">
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Bulan</label>
                                    <input type="text" id="inpIkpaBulan" class="form-control form-control-sm" value="Desember">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Skor Total IKPA</label>
                                    <input type="number" step="0.01" id="inpIkpaTotal" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTableIkpa">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Indikator IKPA</th>
                                            <th style="width:150px;">Nilai</th>
                                            <th style="width:70px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnAddIkpaRow">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Indikator
                                </button>
                                <button type="button" class="btn-primary-luxury" id="btnSaveIkpa">
                                    <i class="bi bi-save me-1"></i>Simpan Nilai IKPA
                                </button>
                            </div>
                        </div>

                        <!-- Tab 4: Pagu Tahunan -->
                        <div class="tab-pane fade" id="tab-pagu" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTablePagu">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:140px;">Tahun</th>
                                            <th>Pagu Anggaran (Miliar)</th>
                                            <th>Realisasi Anggaran (Miliar)</th>
                                            <th style="width:70px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnAddPaguRow">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Tahun
                                </button>
                                <button type="button" class="btn-primary-luxury" id="btnSavePagu">
                                    <i class="bi bi-save me-1"></i>Simpan Pagu Tahunan
                                </button>
                            </div>
                        </div>

                        <!-- Tab 5: Penyerapan Bulanan -->
                        <div class="tab-pane fade" id="tab-penyerapan" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTablePenyerapan">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:70px;">No</th>
                                            <th style="width:150px;">Bulan</th>
                                            <th>Rencana Awal (Triliun)</th>
                                            <th>Realisasi (Triliun)</th>
                                            <th>Rencana Revisi (Triliun)</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end mt-2">
                                <button type="button" class="btn-primary-luxury" id="btnSavePenyerapan">
                                    <i class="bi bi-save me-1"></i>Simpan Penyerapan Bulanan
                                </button>
                            </div>
                        </div>

                        <!-- Tab 6: Komposisi Akun -->
                        <div class="tab-pane fade" id="tab-komposisi" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTableKomposisi">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:100px;">Kode Akun</th>
                                            <th>Nama Akun 2 Digit</th>
                                            <th>Alokasi Anggaran (Rp)</th>
                                            <th>Realisasi Anggaran (Rp)</th>
                                            <th style="width:90px;">Warna</th>
                                            <th style="width:70px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnAddKomposisiRow">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Akun
                                </button>
                                <button type="button" class="btn-primary-luxury" id="btnSaveKomposisi">
                                    <i class="bi bi-save me-1"></i>Simpan Komposisi Akun
                                </button>
                            </div>
                        </div>

                        <!-- Tab 7: Partisipasi Satker -->
                        <div class="tab-pane fade" id="tab-partisipasi" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle" id="editTablePartisipasi">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:110px;">Kode Satker</th>
                                            <th style="min-width:200px;">Nama Satuan Kerja</th>
                                            <th class="text-center">Jan</th>
                                            <th class="text-center">Feb</th>
                                            <th class="text-center">Mar</th>
                                            <th class="text-center">Apr</th>
                                            <th class="text-center">Mei</th>
                                            <th class="text-center">Jun</th>
                                            <th class="text-center">Jul</th>
                                            <th class="text-center">Ags</th>
                                            <th class="text-center">Sep</th>
                                            <th class="text-center">Okt</th>
                                            <th class="text-center">Nov</th>
                                            <th class="text-center">Des</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnAddPartisipasiRow">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Satker
                                </button>
                                <button type="button" class="btn-primary-luxury" id="btnSavePartisipasi">
                                    <i class="bi bi-save me-1"></i>Simpan Partisipasi Satker
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<!-- Modal Tambah Satker Baru -->
<div class="modal fade" id="newSatkerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--bg-surface); color: var(--text-main); border-color: var(--border-color);">
            <div class="modal-header" style="border-bottom-color: var(--border-soft);">
                <h5 class="modal-title fs-6 fw-bold">Tambah Satuan Kerja Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCreateSatker">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kode Satuan Kerja</label>
                        <input type="text" id="newSatkerKode" class="form-control form-control-sm" placeholder="Contoh: 351703" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Satuan Kerja</label>
                        <input type="text" id="newSatkerNama" class="form-control form-control-sm" placeholder="Contoh: BPKAD KABUPATEN JOMBANG" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pemerintah Daerah / Instansi</label>
                        <input type="text" id="newSatkerKemen" class="form-control form-control-sm" value="PEMERINTAH KABUPATEN JOMBANG" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Tahun Anggaran Aktif</label>
                        <input type="number" id="newSatkerTahun" class="form-control form-control-sm" value="2021" min="2000" max="2100" required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top-color: var(--border-soft);">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-luxury">Simpan Satker</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/layout_end.php'; ?>
