@extends('layouts.app', [
    'activePage'  => 'crud',
    'breadcrumb'  => 'Input & Import Excel',
    'heading'     => 'INPUT DATA INFRASWIL & BANK SAMPAH',
    'subtitle'    => 'Kelola data Bidang Infrastruktur & Kewilayahan, Bank Sampah, atau impor dari file Excel (.xlsx / .xls / .csv)',
    'showFilters' => false,
])

@section('content')
@php
    $tabs = [
        'satker'      => ['icon' => 'bi-buildings',        'label' => 'Unit INFRASWIL / OPD'],
        'smart'       => ['icon' => 'bi-award',            'label' => 'Nilai SMART'],
        'ikpa'        => ['icon' => 'bi-bar-chart',        'label' => 'Nilai IKPA'],
        'anggaran'    => ['icon' => 'bi-graph-up',         'label' => 'Pagu & Penyerapan'],
        'komposisi'   => ['icon' => 'bi-pie-chart',        'label' => 'Komposisi & RO'],
        'partisipasi' => ['icon' => 'bi-check2-square',    'label' => 'Partisipasi Unit'],
        'bank_sampah' => ['icon' => 'bi-recycle',          'label' => 'Bank Sampah'],
        'peta_gedung' => ['icon' => 'bi-geo-alt-fill',     'label' => 'Peta GIS & Gedung'],
        'users'       => ['icon' => 'bi-people',           'label' => 'Users & Audit'],
    ];
    $sid = $activeSatker?->id ?? 1;
    $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $monthCols = ['jan','feb','mar','apr','mei','jun','jul','ags','sep','okt','nov','des'];
@endphp

<!-- Filter Konteks Aktif -->
<section class="filter-bar mb-3">
    <form method="GET" action="{{ route('crud.index') }}" class="row g-2 align-items-end">
        <input type="hidden" name="tab" value="{{ $activeTab }}">
        <div class="col-12 col-md-5">
            <label class="form-label small fw-semibold mb-1"><i class="bi bi-building text-primary me-1"></i>Unit / OPD Konteks</label>
            <select id="crudSatkerSelect" name="satker_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach ($satkers as $s)
                    <option value="{{ $s->id }}" data-kode="{{ $s->kode_satker }}" {{ $s->id === $sid ? 'selected' : '' }}>
                        {{ $s->kode_satker }} - {{ $s->nama_satker }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1"><i class="bi bi-calendar3 text-info me-1"></i>Tahun</label>
            <input id="crudTahunInput" type="number" name="tahun" class="form-control form-control-sm" value="{{ $activeTahun }}" min="2000" max="2100">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1"><i class="bi bi-calendar-check text-warning me-1"></i>Bulan IKPA</label>
            <select id="crudBulanSelect" name="bulan" class="form-select form-select-sm">
                @foreach ($bulanList as $bln)
                    <option value="{{ $bln }}" {{ $bln === $activeBulan ? 'selected' : '' }}>{{ $bln }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2 justify-content-md-end">
            <button type="submit" class="btn btn-soft-primary w-100"><i class="bi bi-funnel me-1"></i>Terapkan</button>
        </div>
    </form>
</section>

<!-- Card Import & Export File Excel (.xlsx / .xls / .csv) -->
<section class="dash-card mb-3">
    <div class="dash-card-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 fw-semibold small">
            <span class="kpi-icon-box kpi-icon-emerald" style="width:30px; height:30px; font-size:14px; border-radius:8px;">
                <i class="bi bi-file-earmark-excel-fill"></i>
            </span>
            <span>Import &amp; Export File Excel (.xlsx / .xls / .csv)</span>
        </div>
        <button type="button" id="btnDownloadTemplate" class="btn-excel-luxury">
            <i class="bi bi-download"></i><span>Download / Export Excel (.xlsx)</span>
        </button>
    </div>
    <div class="dash-card-body">
        <div id="excelStatusAlert" class="d-none" role="alert"></div>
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
                        <option value="satker">Identitas Unit INFRASWIL / OPD</option>
                        <option value="smart">Nilai SMART (Indikator)</option>
                        <option value="ikpa">Nilai IKPA (Indikator)</option>
                        <option value="pagu_realisasi_tahunan">Pagu &amp; Realisasi Tahunan</option>
                        <option value="penyerapan_bulanan">Penyerapan Anggaran Bulanan</option>
                        <option value="volume_ro">Persentase Volume RO</option>
                        <option value="komposisi_akun">Komposisi Alokasi &amp; Realisasi Akun</option>
                        <option value="partisipasi_satker">Partisipasi Pelaporan Unit</option>
                    </select>
                    <div class="d-grid">
                        <button type="button" id="btnImportExcel" class="btn-primary-luxury py-2" data-import-url="{{ route('crud.import_excel') }}" disabled>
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
</section>

<!-- Tab Navigasi CRUD -->
<section class="dash-card">
    <div class="dash-card-header flex-wrap gap-2">
        <div class="fw-semibold small"><i class="bi bi-database-fill-gear text-primary me-1"></i>Modul CRUD Eloquent Laravel</div>
        <a href="{{ route('dashboard', ['satker' => $activeSatker?->kode_satker]) }}" class="btn btn-sm btn-soft-secondary"><i class="bi bi-eye me-1"></i>Lihat Dashboard</a>
    </div>
    <div class="dash-card-body">
        <ul class="nav nav-tabs-luxury border-bottom-0 mb-3" role="tablist">
            @foreach ($tabs as $key => $meta)
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $activeTab === $key ? 'active' : '' }}"
                       href="{{ route('crud.index', ['satker_id' => $sid, 'tahun' => $activeTahun, 'bulan' => $activeBulan, 'tab' => $key]) }}">
                        <i class="bi {{ $meta['icon'] }}"></i><span>{{ $meta['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- TAB 1: SATUAN KERJA --}}
        @if ($activeTab === 'satker')
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah Unit INFRASWIL / OPD</h3>
                        <form method="POST" action="{{ route('crud.satker.store') }}">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Kode Unit / OPD</label>
                                <input type="text" name="kode_satker" class="form-control form-control-sm" placeholder="Contoh: 351704" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Nama Unit / Subbidang / OPD</label>
                                <input type="text" name="nama_satker" class="form-control form-control-sm" placeholder="Contoh: SUBBID PERUMAHAN &amp; KAWASAN PERMUKIMAN" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Pemerintah Daerah / Instansi Induk</label>
                                <input type="text" name="kementerian" class="form-control form-control-sm" value="PEMERINTAH KABUPATEN JOMBANG" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tahun Aktif</label>
                                <input type="number" name="tahun_aktif" class="form-control form-control-sm" value="{{ $activeTahun }}" min="2000" max="2100" required>
                            </div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Unit</span></button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th>Kode</th><th>Nama Unit / OPD</th><th>Instansi Induk</th><th class="text-center">TA</th><th class="text-center">Aksi CRUD</th></tr></thead>
                            <tbody>
                                @foreach ($satkers as $s)
                                    <tr>
                                        <td><span class="badge-satker">{{ $s->kode_satker }}</span></td>
                                        <td class="fw-semibold">{{ $s->nama_satker }}</td>
                                        <td>{{ $s->kementerian }}</td>
                                        <td class="text-center">{{ $s->tahun_aktif }}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editSatkerModal{{ $s->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.satker.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Hapus Unit {{ $s->nama_satker }} beserta data terkait?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editSatkerModal{{ $s->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.satker.update', $s) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Unit INFRASWIL / OPD</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Kode Unit / OPD</label><input type="text" name="kode_satker" class="form-control form-control-sm" value="{{ $s->kode_satker }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Nama Unit / OPD</label><input type="text" name="nama_satker" class="form-control form-control-sm" value="{{ $s->nama_satker }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Instansi Induk</label><input type="text" name="kementerian" class="form-control form-control-sm" value="{{ $s->kementerian }}" required></div>
                                                    <div><label class="form-label small">Tahun Aktif</label><input type="number" name="tahun_aktif" class="form-control form-control-sm" value="{{ $s->tahun_aktif }}" required></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan Perubahan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 2: NILAI SMART --}}
        @elseif ($activeTab === 'smart')
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border mb-3" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2">Skor Total SMART ({{ $activeTahun }})</h3>
                        <form method="POST" action="{{ route('crud.smart.header') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}">
                            <input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Skor Total</label><input type="number" step="0.01" name="skor_total" class="form-control form-control-sm" value="{{ $smartHeader->skor_total ?? 0 }}" required></div>
                            <div class="mb-2"><label class="form-label small">Predikat</label><input type="text" name="predikat" class="form-control form-control-sm" value="{{ $smartHeader->predikat ?? 'Baik' }}" required></div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Header SMART</span></button>
                        </form>
                    </div>
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah Indikator SMART</h3>
                        <form method="POST" action="{{ route('crud.smart.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}">
                            <input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Nama Indikator</label><input type="text" name="nama_indikator" class="form-control form-control-sm" required></div>
                            <div class="row g-2 mb-2">
                                <div class="col-6"><label class="form-label small">Nilai</label><input type="number" step="0.01" name="nilai" class="form-control form-control-sm" required></div>
                                <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $smartIndikators->count() + 1 }}" required></div>
                            </div>
                            <div class="mb-2"><label class="form-label small">Warna</label><input type="color" name="warna" class="form-control form-control-color form-control-sm" value="#2563eb"></div>
                            <button type="submit" class="btn btn-soft-primary w-100"><i class="bi bi-plus-lg"></i> Tambah Indikator</button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th class="text-center">Urutan</th><th>Indikator SMART</th><th class="text-end">Nilai</th><th class="text-center">Warna</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @forelse ($smartIndikators as $si)
                                    <tr>
                                        <td class="text-center">{{ $si->urutan }}</td>
                                        <td class="fw-semibold">{{ $si->nama_indikator }}</td>
                                        <td class="text-end">{{ number_format((float) $si->nilai, 2) }}</td>
                                        <td class="text-center"><span class="d-inline-block rounded-circle" style="width:14px;height:14px;background:{{ $si->warna }}"></span></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editSmart{{ $si->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.smart.destroy', $si) }}" class="d-inline" onsubmit="return confirm('Hapus indikator {{ $si->nama_indikator }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editSmart{{ $si->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.smart.update', $si) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Indikator SMART</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Nama Indikator</label><input type="text" name="nama_indikator" class="form-control form-control-sm" value="{{ $si->nama_indikator }}" required></div>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6"><label class="form-label small">Nilai</label><input type="number" step="0.01" name="nilai" class="form-control form-control-sm" value="{{ $si->nilai }}" required></div>
                                                        <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $si->urutan }}" required></div>
                                                    </div>
                                                    <div><label class="form-label small">Warna</label><input type="color" name="warna" class="form-control form-control-color form-control-sm" value="{{ $si->warna }}"></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada indikator SMART.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 3: NILAI IKPA --}}
        @elseif ($activeTab === 'ikpa')
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border mb-3" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2">Skor Total IKPA ({{ $activeBulan }} {{ $activeTahun }})</h3>
                        <form method="POST" action="{{ route('crud.ikpa.header') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}">
                            <input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <input type="hidden" name="bulan" value="{{ $activeBulan }}">
                            <div class="mb-2"><label class="form-label small">Skor Total IKPA</label><input type="number" step="0.01" name="skor_total" class="form-control form-control-sm" value="{{ $ikpaHeader->skor_total ?? 0 }}" required></div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Header IKPA</span></button>
                        </form>
                    </div>
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah Indikator IKPA</h3>
                        <form method="POST" action="{{ route('crud.ikpa.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}">
                            <input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <input type="hidden" name="bulan" value="{{ $activeBulan }}">
                            <div class="mb-2"><label class="form-label small">Nama Indikator</label><input type="text" name="nama_indikator" class="form-control form-control-sm" required></div>
                            <div class="row g-2 mb-2">
                                <div class="col-6"><label class="form-label small">Nilai</label><input type="number" step="0.01" name="nilai" class="form-control form-control-sm" required></div>
                                <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $ikpaIndikators->count() + 1 }}" required></div>
                            </div>
                            <button type="submit" class="btn btn-soft-primary w-100"><i class="bi bi-plus-lg"></i> Tambah Indikator</button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th class="text-center">No.</th><th>Indikator IKPA ({{ $activeBulan }})</th><th class="text-end">Skor</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @forelse ($ikpaIndikators as $ii)
                                    <tr>
                                        <td class="text-center">{{ $ii->urutan }}</td>
                                        <td class="fw-semibold">{{ $ii->nama_indikator }}</td>
                                        <td class="text-end">{{ number_format((float) $ii->nilai, 2) }}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editIkpa{{ $ii->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.ikpa.destroy', $ii) }}" class="d-inline" onsubmit="return confirm('Hapus indikator {{ $ii->nama_indikator }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}"><input type="hidden" name="bulan" value="{{ $activeBulan }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editIkpa{{ $ii->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.ikpa.update', $ii) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}"><input type="hidden" name="bulan" value="{{ $activeBulan }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Indikator IKPA</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Nama Indikator</label><input type="text" name="nama_indikator" class="form-control form-control-sm" value="{{ $ii->nama_indikator }}" required></div>
                                                    <div class="row g-2">
                                                        <div class="col-6"><label class="form-label small">Nilai</label><input type="number" step="0.01" name="nilai" class="form-control form-control-sm" value="{{ $ii->nilai }}" required></div>
                                                        <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $ii->urutan }}" required></div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada indikator IKPA untuk bulan ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 4: PAGU & PENYERAPAN --}}
        @elseif ($activeTab === 'anggaran')
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah / Update Pagu Tahunan</h3>
                        <form method="POST" action="{{ route('crud.pagu.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Tahun Data</label><input type="number" name="tahun_data" class="form-control form-control-sm" value="{{ $activeTahun }}" required></div>
                            <div class="mb-2"><label class="form-label small">Pagu (Miliar)</label><input type="number" step="0.001" name="pagu_miliar" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Realisasi (Miliar)</label><input type="number" step="0.001" name="realisasi_miliar" class="form-control form-control-sm" required></div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Pagu Tahunan</span></button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th class="text-center">Tahun</th><th class="text-end">Pagu (M)</th><th class="text-end">Realisasi (M)</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @foreach ($paguRows as $pg)
                                    <tr>
                                        <td class="text-center fw-bold">{{ $pg->tahun }}</td>
                                        <td class="text-end">{{ number_format((float) $pg->pagu_miliar, 3, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format((float) $pg->realisasi_miliar, 3, ',', '.') }}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editPagu{{ $pg->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.pagu.destroy', $pg) }}" class="d-inline" onsubmit="return confirm('Hapus Pagu tahun {{ $pg->tahun }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editPagu{{ $pg->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.pagu.update', $pg) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Pagu Tahunan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Tahun</label><input type="number" name="tahun_data" class="form-control form-control-sm" value="{{ $pg->tahun }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Pagu (Miliar)</label><input type="number" step="0.001" name="pagu_miliar" class="form-control form-control-sm" value="{{ $pg->pagu_miliar }}" required></div>
                                                    <div><label class="form-label small">Realisasi (Miliar)</label><input type="number" step="0.001" name="realisasi_miliar" class="form-control form-control-sm" value="{{ $pg->realisasi_miliar }}" required></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2">Simpan Penyerapan Bulanan ({{ $activeTahun }})</h3>
                        <form method="POST" action="{{ route('crud.penyerapan.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="row g-2 mb-2">
                                <div class="col-4"><label class="form-label small">Bulan Ke</label><input type="number" name="bulan_ke" class="form-control form-control-sm" min="1" max="12" value="1" required></div>
                                <div class="col-8"><label class="form-label small">Nama Bulan</label><select name="nama_bulan" class="form-select form-select-sm">@foreach ($bulanList as $b)<option value="{{ $b }}">{{ $b }}</option>@endforeach</select></div>
                            </div>
                            <div class="mb-2"><label class="form-label small">Rencana Awal (Miliar)</label><input type="number" step="0.00001" name="rencana_awal_triliun" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Realisasi (Miliar)</label><input type="number" step="0.00001" name="realisasi_triliun" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Rencana Revisi (Miliar)</label><input type="number" step="0.00001" name="rencana_revisi_triliun" class="form-control form-control-sm" required></div>
                            <button type="submit" class="btn btn-soft-primary w-100"><i class="bi bi-save"></i> Simpan Bulan</button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th class="text-center">Ke</th><th>Bulan</th><th class="text-end">Awal</th><th class="text-end">Realisasi</th><th class="text-end">Revisi</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @foreach ($penyerapanRows as $pb)
                                    <tr>
                                        <td class="text-center">{{ $pb->bulan_ke }}</td>
                                        <td>{{ $pb->nama_bulan }}</td>
                                        <td class="text-end">{{ number_format((float) $pb->rencana_awal_triliun, 4) }}</td>
                                        <td class="text-end fw-semibold">{{ number_format((float) $pb->realisasi_triliun, 4) }}</td>
                                        <td class="text-end">{{ number_format((float) $pb->rencana_revisi_triliun, 4) }}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editPen{{ $pb->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.penyerapan.destroy', $pb) }}" class="d-inline" onsubmit="return confirm('Hapus bulan {{ $pb->nama_bulan }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editPen{{ $pb->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.penyerapan.update', $pb) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Penyerapan: {{ $pb->nama_bulan }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-4"><label class="form-label small">Bulan Ke</label><input type="number" name="bulan_ke" class="form-control form-control-sm" min="1" max="12" value="{{ $pb->bulan_ke }}" required></div>
                                                        <div class="col-8"><label class="form-label small">Nama Bulan</label><select name="nama_bulan" class="form-select form-select-sm">@foreach ($bulanList as $b)<option value="{{ $b }}" {{ $pb->nama_bulan === $b ? 'selected' : '' }}>{{ $b }}</option>@endforeach</select></div>
                                                    </div>
                                                    <div class="mb-2"><label class="form-label small">Rencana Awal (Miliar)</label><input type="number" step="0.00001" name="rencana_awal_triliun" class="form-control form-control-sm" value="{{ $pb->rencana_awal_triliun }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Realisasi (Miliar)</label><input type="number" step="0.00001" name="realisasi_triliun" class="form-control form-control-sm" value="{{ $pb->realisasi_triliun }}" required></div>
                                                    <div><label class="form-label small">Rencana Revisi (Miliar)</label><input type="number" step="0.00001" name="rencana_revisi_triliun" class="form-control form-control-sm" value="{{ $pb->rencana_revisi_triliun }}" required></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 5: KOMPOSISI AKUN & VOLUME RO --}}
        @elseif ($activeTab === 'komposisi')
            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border mb-3" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2">Persentase Volume RO ({{ $activeTahun }})</h3>
                        <form method="POST" action="{{ route('crud.volume_ro.save') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Persentase (%)</label><input type="number" step="0.01" name="persentase" class="form-control form-control-sm" value="{{ $volumeRo->persentase ?? 0 }}" required></div>
                            <div class="mb-2"><label class="form-label small">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm" value="{{ $volumeRo->keterangan ?? 'Realisasi Volume RO / Target Volume RO' }}" required></div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Volume RO</span></button>
                        </form>
                    </div>
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-plus-circle text-primary me-1"></i>Tambah Akun 2 Digit</h3>
                        <form method="POST" action="{{ route('crud.komposisi.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="row g-2 mb-2">
                                <div class="col-4"><label class="form-label small">Kode</label><input type="text" name="kode_akun" class="form-control form-control-sm" placeholder="54" required></div>
                                <div class="col-8"><label class="form-label small">Nama Akun</label><input type="text" name="nama_akun" class="form-control form-control-sm" placeholder="54 Belanja Bunga" required></div>
                            </div>
                            <div class="mb-2"><label class="form-label small">Alokasi (Rp)</label><input type="number" name="alokasi" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Realisasi (Rp)</label><input type="number" name="realisasi" class="form-control form-control-sm" required></div>
                            <div class="row g-2 mb-2">
                                <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $komposisiRows->count() + 1 }}" required></div>
                                <div class="col-6"><label class="form-label small">Warna</label><input type="color" name="warna" class="form-control form-control-color form-control-sm" value="#2563eb"></div>
                            </div>
                            <button type="submit" class="btn btn-soft-primary w-100"><i class="bi bi-plus-lg"></i> Tambah Akun</button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th>Akun</th><th class="text-end">Alokasi (Rp)</th><th class="text-end">Realisasi (Rp)</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @foreach ($komposisiRows as $km)
                                    <tr>
                                        <td class="fw-semibold">{{ $km->nama_akun }}</td>
                                        <td class="text-end">{{ number_format((int) $km->alokasi, 0, ',', '.') }}</td>
                                        <td class="text-end">{{ number_format((int) $km->realisasi, 0, ',', '.') }}</td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editKomp{{ $km->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.komposisi.destroy', $km) }}" class="d-inline" onsubmit="return confirm('Hapus akun {{ $km->nama_akun }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editKomp{{ $km->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.komposisi.update', $km) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Akun Belanja</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-4"><label class="form-label small">Kode</label><input type="text" name="kode_akun" class="form-control form-control-sm" value="{{ $km->kode_akun }}" required></div>
                                                        <div class="col-8"><label class="form-label small">Nama Akun</label><input type="text" name="nama_akun" class="form-control form-control-sm" value="{{ $km->nama_akun }}" required></div>
                                                    </div>
                                                    <div class="mb-2"><label class="form-label small">Alokasi (Rp)</label><input type="number" name="alokasi" class="form-control form-control-sm" value="{{ $km->alokasi }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Realisasi (Rp)</label><input type="number" name="realisasi" class="form-control form-control-sm" value="{{ $km->realisasi }}" required></div>
                                                    <div class="row g-2">
                                                        <div class="col-6"><label class="form-label small">Urutan</label><input type="number" name="urutan" class="form-control form-control-sm" value="{{ $km->urutan }}" required></div>
                                                        <div class="col-6"><label class="form-label small">Warna</label><input type="color" name="warna" class="form-control form-control-color form-control-sm" value="{{ $km->warna }}"></div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 6: PARTISIPASI SATKER --}}
        @elseif ($activeTab === 'partisipasi')
            <div class="p-3 rounded-3 border mb-3" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                <h3 class="h6 fw-bold mb-2">Update / Tambah Partisipasi Pelaporan ({{ $activeSatker?->nama_satker }} - {{ $activeTahun }})</h3>
                @php $currPart = $partisipasiRows->firstWhere('satker_id', $sid); @endphp
                <form method="POST" action="{{ route('crud.partisipasi.save') }}">
                    @csrf
                    <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        @foreach ($monthCols as $mc)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="{{ $mc }}" id="chk_{{ $mc }}" value="1" {{ ($currPart?->$mc ?? 0) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold text-uppercase" for="chk_{{ $mc }}">{{ $mc }}</label>
                            </div>
                        @endforeach
                    </div>
                    <button type="submit" class="btn-primary-luxury"><i class="bi bi-save"></i><span>Simpan Partisipasi</span></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-smart">
                    <thead>
                        <tr>
                            <th>Kode</th><th>Satuan Kerja</th>
                            @foreach ($monthCols as $mc)<th class="text-center text-uppercase">{{ $mc }}</th>@endforeach
                            <th class="text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($partisipasiRows as $pt)
                            <tr>
                                <td><span class="badge-satker">{{ $pt->satker?->kode_satker }}</span></td>
                                <td class="fw-semibold">{{ $pt->satker?->nama_satker }}</td>
                                @foreach ($monthCols as $mc)
                                    <td class="text-center">
                                        @if ((int) $pt->$mc === 1)
                                            <span class="status-check"><i class="bi bi-check-lg"></i></span>
                                        @else
                                            <span class="status-pending"><i class="bi bi-dash"></i></span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <form method="POST" action="{{ route('crud.partisipasi.destroy', $pt) }}" onsubmit="return confirm('Hapus baris partisipasi ini?')">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        {{-- TAB BANK SAMPAH INTERNAL KANTOR BAPPERIDA --}}
        @elseif ($activeTab === 'bank_sampah')
            @php
                $bidangList = [
                    'Bidang INFRASWIL',
                    'Pimpinan Instansi',
                    'Sekretariat',
                    'Bidang Perekonomian & SDA',
                    'Bidang Pemerintahan & PM (PPM)',
                    'Bidang Riset & Inovasi Daerah',
                    'Bidang Perencanaan & Evaluasi',
                ];
                $jenisList = $bankTarif ?? \App\Http\Controllers\DashboardController::readBankTarif();
                $statusBukuList = ['Tercatat', 'Tervalidasi', 'Disalurkan'];
                $nextTrxNo = 'STR-' . date('Y') . '-' . str_pad((string) ($bankSetoranRows->count() + 1), 3, '0', STR_PAD_LEFT);
                $nextBukuNo = 'BS-BAP-' . str_pad((string) ($bankNasabahRows->count() + 1), 3, '0', STR_PAD_LEFT);
            @endphp

            <!-- BAGIAN A: PEMUTAKHIRAN BUKU CATATAN / DATABASE SETORAN SAMPAH -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-journal-check text-success me-1"></i>Pemutakhiran Buku Catatan &amp; Database Setoran Sampah Terpilah</h3>
                <a href="{{ route('bank-sampah') }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-bar-chart-line me-1"></i>Lihat Buku Rekap &amp; Grafik</a>
            </div>

            <div class="row g-3 mb-4 pb-3 border-bottom" style="border-color: var(--border-color) !important;">
                <div class="col-12 col-xl-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h4 class="h6 fw-bold mb-2"><i class="bi bi-plus-circle-fill text-success me-1"></i>Catat Setoran Sampah Baru</h4>
                        <form method="POST" action="{{ route('crud.bank_setoran.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">No. Transaksi <span class="text-danger">*</span></label>
                                    <input type="text" name="no_transaksi" class="form-control form-control-sm" value="{{ $nextTrxNo }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Tanggal Setor <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_setor" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Pegawai / Bidang Penyetor <span class="text-danger">*</span></label>
                                <select name="nasabah_id" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Pegawai Penyetor --</option>
                                    @foreach ($bankNasabahRows as $ns)
                                        <option value="{{ $ns->id }}">{{ $ns->no_buku }} &mdash; {{ $ns->nama_pegawai }} ({{ $ns->bidang }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Jenis Sampah Terpilah <span class="text-danger">*</span></label>
                                <select id="crudJenisSampahSelect" name="jenis_sampah" class="form-select form-select-sm" required>
                                    @foreach ($jenisList as $jName => $jHarga)
                                        <option value="{{ $jName }}" data-harga="{{ $jHarga }}">{{ $jName }} (Rp {{ number_format($jHarga, 0, ',', '.') }}/kg)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-4">
                                    <label class="form-label small">Berat (kg) <span class="text-danger">*</span></label>
                                    <input id="crudBeratInput" type="number" step="0.01" min="0.01" name="berat_kg" class="form-control form-control-sm" value="2.50" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small">Harga / kg (Rp)</label>
                                    <input id="crudHargaInput" type="number" min="0" name="harga_per_kg" class="form-control form-control-sm" value="2800" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small">Estimasi Nilai</label>
                                    <div id="crudNilaiPreview" class="form-control form-control-sm bg-body-secondary fw-bold text-success">Rp 7.000</div>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <label class="form-label small">Petugas Pencatat</label>
                                    <input type="text" name="petugas_pencatat" class="form-control form-control-sm" value="{{ auth()->user()?->nama_lengkap ?? 'Tim Bank Sampah' }}">
                                </div>
                                <div class="col-5">
                                    <label class="form-label small">Status Buku</label>
                                    <select name="status_buku" class="form-select form-select-sm" required>
                                        @foreach ($statusBukuList as $sb)
                                            <option value="{{ $sb }}" {{ $sb === 'Tervalidasi' ? 'selected' : '' }}>{{ $sb }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Keterangan / Catatan Pilahan</label>
                                <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Kondisi pilahan / asal ruangan">
                            </div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan ke Buku Setoran</span></button>
                        </form>
                    </div>
                </div>

                <div class="col-12 col-xl-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart align-middle">
                            <thead>
                                <tr>
                                    <th>No. Trx &amp; Tanggal</th>
                                    <th>Pegawai / Bidang Penyetor</th>
                                    <th>Jenis Sampah</th>
                                    <th class="text-end">Berat</th>
                                    <th class="text-end">Nilai (Rp)</th>
                                    <th class="text-center">Status Buku</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bankSetoranRows as $st)
                                    <tr>
                                        <td class="text-nowrap">
                                            <code class="fw-bold">{{ $st->no_transaksi }}</code>
                                            <div class="small text-muted">{{ $st->tanggal_setor }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $st->nasabah?->nama_pegawai ?? '-' }}</div>
                                            <div class="small text-muted">{{ $st->nasabah?->no_buku ?? '' }} &bull; {{ $st->nasabah?->bidang ?? '' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold small">{{ $st->jenis_sampah }}</div>
                                            @if ($st->keterangan)
                                                <div class="small text-muted">{{ $st->keterangan }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap fw-bold">{{ number_format((float) $st->berat_kg, 2, ',', '.') }} kg</td>
                                        <td class="text-end text-nowrap">
                                            <div class="fw-bold text-success">Rp {{ number_format((int) $st->nilai_rp, 0, ',', '.') }}</div>
                                            <div class="small text-muted">@Rp {{ number_format((int) $st->harga_per_kg, 0, ',', '.') }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $st->status_buku === 'Disalurkan' ? 'bg-success' : ($st->status_buku === 'Tervalidasi' ? 'bg-primary' : 'bg-warning text-dark') }}">{{ $st->status_buku }}</span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editSetoran{{ $st->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.bank_setoran.destroy', $st) }}" class="d-inline" onsubmit="return confirm('Hapus catatan setoran {{ $st->no_transaksi }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editSetoran{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.bank_setoran.update', $st) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fs-6 fw-bold">Mutakhirkan Setoran: {{ $st->no_transaksi }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-2">
                                                        <div class="col-md-4"><label class="form-label small">No. Transaksi</label><input type="text" name="no_transaksi" class="form-control form-control-sm" value="{{ $st->no_transaksi }}" required></div>
                                                        <div class="col-md-4"><label class="form-label small">Tanggal Setor</label><input type="date" name="tanggal_setor" class="form-control form-control-sm" value="{{ $st->tanggal_setor }}" required></div>
                                                        <div class="col-md-4">
                                                            <label class="form-label small">Status Buku</label>
                                                            <select name="status_buku" class="form-select form-select-sm" required>
                                                                @foreach ($statusBukuList as $sb)
                                                                    <option value="{{ $sb }}" {{ $st->status_buku === $sb ? 'selected' : '' }}>{{ $sb }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small">Pegawai / Bidang Penyetor</label>
                                                            <select name="nasabah_id" class="form-select form-select-sm" required>
                                                                @foreach ($bankNasabahRows as $ns)
                                                                    <option value="{{ $ns->id }}" {{ $st->nasabah_id === $ns->id ? 'selected' : '' }}>{{ $ns->no_buku }} - {{ $ns->nama_pegawai }} ({{ $ns->bidang }})</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small">Jenis Sampah Terpilah</label>
                                                            <select name="jenis_sampah" class="form-select form-select-sm" required>
                                                                @foreach ($jenisList as $jName => $jHarga)
                                                                    <option value="{{ $jName }}" {{ $st->jenis_sampah === $jName ? 'selected' : '' }}>{{ $jName }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4"><label class="form-label small">Berat (kg)</label><input type="number" step="0.01" min="0.01" name="berat_kg" class="form-control form-control-sm" value="{{ $st->berat_kg }}" required></div>
                                                        <div class="col-md-4"><label class="form-label small">Harga / kg (Rp)</label><input type="number" min="0" name="harga_per_kg" class="form-control form-control-sm" value="{{ $st->harga_per_kg }}" required></div>
                                                        <div class="col-md-4"><label class="form-label small">Petugas Pencatat</label><input type="text" name="petugas_pencatat" class="form-control form-control-sm" value="{{ $st->petugas_pencatat }}"></div>
                                                        <div class="col-12"><label class="form-label small">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm" value="{{ $st->keterangan }}"></div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn-primary-luxury">Simpan Pemutakhiran</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi setoran pada buku catatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- BAGIAN B: PENDATAAN IDENTITAS PEGAWAI / BIDANG PENYETOR -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-person-vcard-fill text-primary me-1"></i>Pendataan Identitas Pegawai &amp; Bidang Penyetor (Buku Tabungan Internal BAPPERIDA)</h3>
            </div>

            <div class="row g-3">
                <div class="col-12 col-xl-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h4 class="h6 fw-bold mb-2"><i class="bi bi-person-plus-fill text-primary me-1"></i>Daftarkan Pegawai Penyetor</h4>
                        <form method="POST" action="{{ route('crud.bank_nasabah.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="row g-2 mb-2">
                                <div class="col-5">
                                    <label class="form-label small fw-semibold">No. Buku <span class="text-danger">*</span></label>
                                    <input type="text" name="no_buku" class="form-control form-control-sm" value="{{ $nextBukuNo }}" required>
                                </div>
                                <div class="col-7">
                                    <label class="form-label small fw-semibold">Status Keanggotaan</label>
                                    <select name="status_keanggotaan" class="form-select form-select-sm" required>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Cuti/Nonaktif">Cuti/Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Nama Pegawai <span class="text-danger">*</span></label>
                                <input type="text" name="nama_pegawai" class="form-control form-control-sm" placeholder="Nama lengkap &amp; gelar" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">NIP / Status Pegawai</label>
                                <input type="text" name="nip" class="form-control form-control-sm" placeholder="198xxxxxxx / Non-ASN">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Bidang / Unit Kerja BAPPERIDA <span class="text-danger">*</span></label>
                                <select name="bidang" class="form-select form-select-sm" required>
                                    @foreach ($bidangList as $bd)
                                        <option value="{{ $bd }}">{{ $bd }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Jabatan Resmi</label>
                                <input type="text" name="jabatan" class="form-control form-control-sm" placeholder="Kepala Bidang / Perencana Ahli Muda">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-7">
                                    <label class="form-label small">Posisi di Bidang</label>
                                    <input type="text" name="posisi_bidang" class="form-control form-control-sm" placeholder="Contoh: Kepala Bidang INFRASWIL">
                                </div>
                                <div class="col-5">
                                    <label class="form-label small">No. HP / Telp</label>
                                    <input type="text" name="telepon" class="form-control form-control-sm" placeholder="(0321) 861560">
                                </div>
                            </div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Simpan Identitas Penyetor</span></button>
                        </form>
                    </div>
                </div>

                <div class="col-12 col-xl-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart align-middle">
                            <thead>
                                <tr>
                                    <th>No. Buku</th>
                                    <th>Nama Pegawai &amp; NIP</th>
                                    <th>Bidang / Jabatan &amp; Posisi</th>
                                    <th class="text-end">Total Setoran</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bankNasabahRows as $ns)
                                    <tr>
                                        <td><code class="fw-bold">{{ $ns->no_buku }}</code></td>
                                        <td>
                                            <div class="fw-semibold">{{ $ns->nama_pegawai }}</div>
                                            <div class="small text-muted">{{ $ns->nip ?: '-' }} @if ($ns->telepon) &bull; {{ $ns->telepon }} @endif</div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold small">{{ $ns->bidang }}</div>
                                            <div class="small text-muted">{{ $ns->jabatan ?: '-' }}</div>
                                            @if ($ns->posisi_bidang)
                                                <div class="small text-primary">Posisi: {{ $ns->posisi_bidang }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="fw-bold">{{ number_format((float) ($ns->total_kg ?? 0), 2, ',', '.') }} kg</div>
                                            <div class="small text-success">Rp {{ number_format((int) ($ns->total_rp ?? 0), 0, ',', '.') }} ({{ $ns->setoran_count ?? 0 }}x)</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $ns->status_keanggotaan === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $ns->status_keanggotaan }}</span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editNasabah{{ $ns->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            <form method="POST" action="{{ route('crud.bank_nasabah.destroy', $ns) }}" class="d-inline" onsubmit="return confirm('Hapus identitas penyetor {{ $ns->nama_pegawai }} beserta seluruh riwayat setorannya?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editNasabah{{ $ns->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.bank_nasabah.update', $ns) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fs-6 fw-bold">Edit Identitas Penyetor: {{ $ns->no_buku }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-2">
                                                        <div class="col-6"><label class="form-label small">No. Buku</label><input type="text" name="no_buku" class="form-control form-control-sm" value="{{ $ns->no_buku }}" required></div>
                                                        <div class="col-6">
                                                            <label class="form-label small">Status</label>
                                                            <select name="status_keanggotaan" class="form-select form-select-sm" required>
                                                                <option value="Aktif" {{ $ns->status_keanggotaan === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                                <option value="Cuti/Nonaktif" {{ $ns->status_keanggotaan === 'Cuti/Nonaktif' ? 'selected' : '' }}>Cuti/Nonaktif</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12"><label class="form-label small">Nama Pegawai</label><input type="text" name="nama_pegawai" class="form-control form-control-sm" value="{{ $ns->nama_pegawai }}" required></div>
                                                        <div class="col-6"><label class="form-label small">NIP / Status</label><input type="text" name="nip" class="form-control form-control-sm" value="{{ $ns->nip }}"></div>
                                                        <div class="col-6"><label class="form-label small">Telepon / WA</label><input type="text" name="telepon" class="form-control form-control-sm" value="{{ $ns->telepon }}"></div>
                                                        <div class="col-12">
                                                            <label class="form-label small">Bidang / Unit Kerja</label>
                                                            <select name="bidang" class="form-select form-select-sm" required>
                                                                @foreach ($bidangList as $bd)
                                                                    <option value="{{ $bd }}" {{ $ns->bidang === $bd ? 'selected' : '' }}>{{ $bd }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-12"><label class="form-label small">Jabatan</label><input type="text" name="jabatan" class="form-control form-control-sm" value="{{ $ns->jabatan }}"></div>
                                                        <div class="col-12"><label class="form-label small">Posisi di Bidang</label><input type="text" name="posisi_bidang" class="form-control form-control-sm" value="{{ $ns->posisi_bidang }}"></div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn-primary-luxury">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pegawai penyetor terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        {{-- TAB 7: USERS & AUDIT --}}
        {{-- TAB PETA GIS & PROFIL GEDUNG --}}
        @elseif ($activeTab === 'peta_gedung')
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-pin-map-fill text-primary me-1"></i>Tambah Titik Infrastruktur Peta</h3>
                        <form method="POST" action="{{ route('crud.peta_titik.store') }}">
                            @csrf
                            <input type="hidden" name="from_crud" value="1">
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Nama Titik / Simpul</label><input type="text" name="nama_titik" class="form-control form-control-sm" placeholder="Contoh: Jembatan Ploso" required></div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small">Kategori</label>
                                    <select name="kategori" class="form-select form-select-sm" required>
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
                                    <label class="form-label small">Kecamatan</label>
                                    <input type="text" name="kecamatan" class="form-control form-control-sm" value="Jombang" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6"><label class="form-label small">Latitude</label><input type="number" step="0.000001" name="latitude" class="form-control form-control-sm" value="-7.5558" required></div>
                                <div class="col-6"><label class="form-label small">Longitude</label><input type="number" step="0.000001" name="longitude" class="form-control form-control-sm" value="112.2329" required></div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-5">
                                    <label class="form-label small">Status</label>
                                    <select name="status_proyek" class="form-select form-select-sm" required>
                                        <option value="Operasional">Operasional</option>
                                        <option value="Berfungsi">Berfungsi</option>
                                        <option value="Prioritas">Prioritas</option>
                                        <option value="Konstruksi">Konstruksi</option>
                                        <option value="Perencanaan">Perencanaan</option>
                                    </select>
                                </div>
                                <div class="col-7"><label class="form-label small">OPD Pelaksana</label><input type="text" name="opd_pelaksana" class="form-control form-control-sm" placeholder="Contoh: Dinas PUPR / DLH"></div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-4"><label class="form-label small">Tahun</label><input type="number" min="2000" max="2100" name="tahun_anggaran" class="form-control form-control-sm" value="2025"></div>
                                <div class="col-4"><label class="form-label small">Pagu (M Rp)</label><input type="number" step="0.001" min="0" name="pagu_miliar" class="form-control form-control-sm" placeholder="12.5"></div>
                                <div class="col-4"><label class="form-label small">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Catatan"></div>
                            </div>
                            <button type="submit" class="btn-primary-luxury w-100 mt-1"><i class="bi bi-save"></i><span>Simpan Titik Peta</span></button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h6 fw-bold mb-0"><i class="bi bi-geo-alt-fill text-info me-1"></i>Daftar Simpul Infrastruktur di Peta ({{ $infraRows->count() }})</h3>
                        <a href="{{ route('peta') }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-map me-1"></i>Buka Peta Interaktif</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart align-middle">
                            <thead><tr><th>Nama Titik</th><th>Kategori &amp; Kecamatan</th><th>Koordinat GPS</th><th class="text-center">Status</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @forelse ($infraRows as $inf)
                                    <tr>
                                        <td><div class="fw-semibold">{{ $inf->nama_titik }}</div><div class="small text-muted">{{ $inf->opd_pelaksana ? $inf->opd_pelaksana . ' • ' : '' }}{{ $inf->pagu_miliar !== null ? 'Rp ' . number_format((float) $inf->pagu_miliar, 2, ',', '.') . ' M • ' : '' }}{{ $inf->keterangan ?: '-' }}</div></td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ $inf->kategori }}</span><div class="small text-muted mt-1">Kec. {{ $inf->kecamatan }}</div></td>
                                        <td class="small text-nowrap"><code>{{ number_format((float) $inf->latitude, 5) }}, {{ number_format((float) $inf->longitude, 5) }}</code></td>
                                        <td class="text-center"><span class="badge bg-success-subtle text-success">{{ $inf->status_proyek }}</span></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editInfraCrud{{ $inf->id }}"><i class="bi bi-pencil"></i></button>
                                            <form method="POST" action="{{ route('crud.peta_titik.destroy', $inf) }}" class="d-inline" onsubmit="return confirm('Hapus titik {{ $inf->nama_titik }}?')">
                                                @csrf @method('DELETE')
                                                <input type="hidden" name="from_crud" value="1">
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editInfraCrud{{ $inf->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.peta_titik.update', $inf) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="from_crud" value="1">
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit Titik Peta: {{ $inf->nama_titik }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Nama Titik</label><input type="text" name="nama_titik" class="form-control form-control-sm" value="{{ $inf->nama_titik }}" required></div>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6"><label class="form-label small">Kategori</label><input type="text" name="kategori" class="form-control form-control-sm" value="{{ $inf->kategori }}" required></div>
                                                        <div class="col-6"><label class="form-label small">Kecamatan</label><input type="text" name="kecamatan" class="form-control form-control-sm" value="{{ $inf->kecamatan }}" required></div>
                                                    </div>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-4"><label class="form-label small">Latitude</label><input type="number" step="0.000001" name="latitude" class="form-control form-control-sm" value="{{ $inf->latitude }}" required></div>
                                                        <div class="col-4"><label class="form-label small">Longitude</label><input type="number" step="0.000001" name="longitude" class="form-control form-control-sm" value="{{ $inf->longitude }}" required></div>
                                                        <div class="col-4"><label class="form-label small">Status</label><input type="text" name="status_proyek" class="form-control form-control-sm" value="{{ $inf->status_proyek }}" required></div>
                                                    </div>
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6"><label class="form-label small">OPD Pelaksana</label><input type="text" name="opd_pelaksana" class="form-control form-control-sm" value="{{ $inf->opd_pelaksana }}"></div>
                                                        <div class="col-3"><label class="form-label small">Tahun</label><input type="number" min="2000" max="2100" name="tahun_anggaran" class="form-control form-control-sm" value="{{ $inf->tahun_anggaran ?? 2025 }}"></div>
                                                        <div class="col-3"><label class="form-label small">Pagu (M)</label><input type="number" step="0.001" min="0" name="pagu_miliar" class="form-control form-control-sm" value="{{ $inf->pagu_miliar }}"></div>
                                                    </div>
                                                    <div><label class="form-label small">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm" value="{{ $inf->keterangan }}"></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan Perubahan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada titik infrastruktur peta.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kelola Profil Gedung & Struktur INFRASWIL -->
            <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h3 class="h6 fw-bold mb-0"><i class="bi bi-building-gear text-warning me-1"></i>Kelola Profil Gedung BAPPERIDA &amp; Bidang INFRASWIL</h3>
                    <a href="{{ route('gedung') }}" class="btn btn-sm btn-soft-secondary"><i class="bi bi-eye me-1"></i>Lihat Halaman Gedung</a>
                </div>
                <form method="POST" action="{{ route('crud.gedung_profil.save') }}" class="row g-2">
                    @csrf
                    <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                    <div class="col-12 col-md-6"><label class="form-label small">Nama Lembaga</label><input type="text" name="nama_lembaga" class="form-control form-control-sm" value="{{ $profilGedung['nama_lembaga'] ?? '' }}" required></div>
                    <div class="col-12 col-md-6"><label class="form-label small">Alamat Kantor</label><input type="text" name="alamat" class="form-control form-control-sm" value="{{ $profilGedung['alamat'] ?? '' }}" required></div>
                    <div class="col-12"><label class="form-label small">Deskripsi Gedung</label><textarea name="deskripsi" rows="2" class="form-control form-control-sm" required>{{ $profilGedung['deskripsi'] ?? '' }}</textarea></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Telepon</label><input type="text" name="telepon" class="form-control form-control-sm" value="{{ $profilGedung['telepon'] ?? '' }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Pos-el</label><input type="text" name="email" class="form-control form-control-sm" value="{{ $profilGedung['email'] ?? '' }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Website Resmi</label><input type="text" name="website" class="form-control form-control-sm" value="{{ $profilGedung['website'] ?? '' }}" required></div>
                    <div class="col-12 col-md-5"><label class="form-label small">Kepala Bidang INFRASWIL</label><input type="text" name="kabid_nama" class="form-control form-control-sm" value="{{ $profilGedung['kabid_nama'] ?? '' }}" required></div>
                    <div class="col-12 col-md-7"><label class="form-label small">Tugas Kepala Bidang</label><input type="text" name="kabid_tugas" class="form-control form-control-sm" value="{{ $profilGedung['kabid_tugas'] ?? '' }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Judul Subbidang 1</label><input type="text" name="subbid1_judul" class="form-control form-control-sm" value="{{ $profilGedung['subbid1_judul'] ?? '' }}" required></div>
                    <div class="col-12 col-md-8"><label class="form-label small">Uraian Subbidang 1</label><input type="text" name="subbid1_ket" class="form-control form-control-sm" value="{{ $profilGedung['subbid1_ket'] ?? '' }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Judul Subbidang 2</label><input type="text" name="subbid2_judul" class="form-control form-control-sm" value="{{ $profilGedung['subbid2_judul'] ?? '' }}" required></div>
                    <div class="col-12 col-md-8"><label class="form-label small">Uraian Subbidang 2</label><input type="text" name="subbid2_ket" class="form-control form-control-sm" value="{{ $profilGedung['subbid2_ket'] ?? '' }}" required></div>
                    <div class="col-12 text-end mt-2"><button type="submit" class="btn-primary-luxury px-4"><i class="bi bi-save"></i><span>Simpan Profil Gedung</span></button></div>
                </form>
            </div>

        @elseif ($activeTab === 'users')
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-3 border" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <h3 class="h6 fw-bold mb-2"><i class="bi bi-person-plus text-primary me-1"></i>Tambah Akun Pengguna</h3>
                        <form method="POST" action="{{ route('crud.users.store') }}">
                            @csrf
                            <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                            <div class="mb-2"><label class="form-label small">Username</label><input type="text" name="username" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control form-control-sm" required></div>
                            <div class="mb-2"><label class="form-label small">Role</label><select name="role" class="form-select form-select-sm"><option value="viewer">viewer</option><option value="petugas">petugas (Bank Sampah)</option><option value="admin">admin</option></select></div>
                            <div class="mb-3"><label class="form-label small">Password (min 5 karakter)</label><input type="password" name="password" class="form-control form-control-sm" minlength="5" required></div>
                            <button type="submit" class="btn-primary-luxury w-100"><i class="bi bi-save"></i><span>Buat Akun</span></button>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered table-smart">
                            <thead><tr><th>Username</th><th>Nama Lengkap</th><th class="text-center">Role</th><th class="text-center">Aksi</th></tr></thead>
                            <tbody>
                                @foreach ($users as $u)
                                    <tr>
                                        <td><code>{{ $u->username }}</code></td>
                                        <td class="fw-semibold">{{ $u->nama_lengkap }}</td>
                                        <td class="text-center"><span class="badge {{ $u->role === 'admin' ? 'bg-primary' : ($u->role === 'petugas' ? 'bg-success' : 'bg-secondary') }}">{{ strtoupper($u->role) }}</span></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-soft-primary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}"><i class="bi bi-pencil"></i> Edit</button>
                                            @if (auth()->id() !== $u->id)
                                                <form method="POST" action="{{ route('crud.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus user {{ $u->username }}?')">
                                                    @csrf @method('DELETE')
                                                    <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <form method="POST" action="{{ route('crud.users.update', $u) }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                                                <div class="modal-header"><h5 class="modal-title fs-6 fw-bold">Edit User: {{ $u->username }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <div class="mb-2"><label class="form-label small">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control form-control-sm" value="{{ $u->nama_lengkap }}" required></div>
                                                    <div class="mb-2"><label class="form-label small">Role</label><select name="role" class="form-select form-select-sm"><option value="viewer" {{ $u->role === 'viewer' ? 'selected' : '' }}>viewer</option><option value="petugas" {{ $u->role === 'petugas' ? 'selected' : '' }}>petugas (Bank Sampah)</option><option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option></select></div>
                                                    <div><label class="form-label small">Password Baru (opsional)</label><input type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak ubah password"></div>
                                                </div>
                                                <div class="modal-footer"><button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-primary-luxury">Simpan</button></div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Penandatangan Laporan PDF -->
            <div class="p-3 rounded-3 border mb-4" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                <h3 class="h6 fw-bold mb-2"><i class="bi bi-pen-fill text-warning me-1"></i>Pengaturan Penandatangan Laporan PDF (Blok Pengesahan)</h3>
                <form method="POST" action="{{ route('crud.pdf_signature.save') }}" class="row g-2 align-items-end">
                    @csrf
                    <input type="hidden" name="satker_id" value="{{ $sid }}"><input type="hidden" name="tahun" value="{{ $activeTahun }}">
                    <div class="col-12 col-md-2"><label class="form-label small">Kota</label><input type="text" name="kota" class="form-control form-control-sm" value="{{ $pdfSignature['kota'] ?? 'Jombang' }}" required></div>
                    <div class="col-12 col-md-4"><label class="form-label small">Jabatan Penandatangan</label><input type="text" name="jabatan" class="form-control form-control-sm" value="{{ $pdfSignature['jabatan'] ?? 'Kepala BAPPERIDA Kabupaten Jombang' }}" required></div>
                    <div class="col-12 col-md-3"><label class="form-label small">Nama Pejabat (Opsional)</label><input type="text" name="nama_pejabat" class="form-control form-control-sm" value="{{ $pdfSignature['nama_pejabat'] ?? '' }}" placeholder="Nama &amp; Gelar"></div>
                    <div class="col-12 col-md-3 d-flex gap-2 align-items-end">
                        <div class="flex-grow-1"><label class="form-label small">NIP</label><input type="text" name="nip" class="form-control form-control-sm" value="{{ $pdfSignature['nip'] ?? '' }}" placeholder="1975xxxx ..."></div>
                        <button type="submit" class="btn-primary-luxury py-1 px-3"><i class="bi bi-save"></i><span>Simpan</span></button>
                    </div>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h3 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-info me-1"></i>Riwayat Aktivitas CRUD (100 Terbaru)</h3>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <input type="search" id="auditSearchInput" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari user / aksi / detail...">
                    <button type="button" id="btnExportAuditCsv" class="btn btn-sm btn-soft-success"><i class="bi bi-download me-1"></i>CSV</button>
                    <a href="{{ route('crud.backup') }}" class="btn btn-sm btn-soft-primary"><i class="bi bi-database-down me-1"></i>Backup DB</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-smart" id="tableAuditLogs">
                    <thead><tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Bagian</th><th>Detail</th></tr></thead>
                    <tbody>
                        @forelse ($auditLogs as $log)
                            <tr class="audit-row" data-search="{{ strtolower($log->username . ' ' . $log->action . ' ' . $log->section . ' ' . $log->detail) }}">
                                <td class="small text-nowrap">{{ $log->created_at }}</td>
                                <td><code>{{ $log->username }}</code></td>
                                <td><span class="badge bg-info text-dark">{{ $log->action }}</span></td>
                                <td>{{ $log->section }}</td>
                                <td>{{ $log->detail }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat aktivitas CRUD.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/excel-crud.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchAudit = document.getElementById('auditSearchInput');
    if (searchAudit) {
        searchAudit.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('#tableAuditLogs tbody tr.audit-row').forEach((tr) => {
                const hay = tr.getAttribute('data-search') || '';
                tr.style.display = (q === '' || hay.includes(q)) ? '' : 'none';
            });
        });
    }
    const btnCsv = document.getElementById('btnExportAuditCsv');
    if (btnCsv) {
        btnCsv.addEventListener('click', function () {
            const rows = Array.from(document.querySelectorAll('#tableAuditLogs tr')).filter((r) => r.style.display !== 'none');
            const csv = rows.map((tr) => Array.from(tr.children).map((td) => '"' + td.textContent.trim().replace(/"/g, '""') + '"').join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'Audit_Log_INFRASWIL_BAPPERIDA.csv';
            a.click();
        });
    }

    const jenisSel = document.getElementById('crudJenisSampahSelect');
    const beratInp = document.getElementById('crudBeratInput');
    const hargaInp = document.getElementById('crudHargaInput');
    const nilaiPrev = document.getElementById('crudNilaiPreview');
    function updateSetoranPreview() {
        if (!beratInp || !hargaInp || !nilaiPrev) return;
        const b = parseFloat(beratInp.value || '0') || 0;
        const h = parseInt(hargaInp.value || '0', 10) || 0;
        nilaiPrev.textContent = 'Rp ' + Math.round(b * h).toLocaleString('id-ID');
    }
    if (jenisSel && hargaInp) {
        jenisSel.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const h = opt?.getAttribute('data-harga');
            if (h) hargaInp.value = h;
            updateSetoranPreview();
        });
    }
    beratInp?.addEventListener('input', updateSetoranPreview);
    hargaInp?.addEventListener('input', updateSetoranPreview);
});
</script>
@endpush
