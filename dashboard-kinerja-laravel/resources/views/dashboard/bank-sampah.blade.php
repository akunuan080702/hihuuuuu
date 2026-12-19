@extends('layouts.app', [
    'activePage'  => 'bank-sampah',
    'breadcrumb'  => 'Bank Sampah Kantor',
    'heading'     => 'BANK SAMPAH INTERNAL KANTOR BAPPERIDA',
    'subtitle'    => 'Pendataan Penyetor per Bidang & Per Orang, Jenis & Berat Sampah Terpilah, serta Buku Catatan Setoran',
    'showFilters' => false,
])

@section('content')
@php
    $canManage    = auth()->user()?->canManageBankSampah() ?? false;
    $totalNasabah = $nasabahList->count();
    $totalBidang  = $nasabahList->pluck('bidang')->unique()->count();
    $setorOnly    = $setoranList->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik');
    $tarikOnly    = $setoranList->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') === 'Tarik');
    $totalSetoran = $setoranList->count();
    $totalKg      = (float) $setorOnly->sum('berat_kg');
    $totalRp      = (int) $setorOnly->sum('nilai_rp') - (int) $tarikOnly->sum('nilai_rp');
    $latestDate   = $setoranList->first()?->tanggal_setor ?? '-';

    $bidangList = [
        'Bidang INFRASWIL',
        'Pimpinan Instansi',
        'Sekretariat',
        'Bidang Perekonomian & SDA',
        'Bidang Pemerintahan & PM (PPM)',
        'Bidang Riset & Inovasi Daerah',
        'Bidang Perencanaan & Evaluasi',
    ];
    $jenisList = $jenisList ?? \App\Http\Controllers\DashboardController::readBankTarif();
    $statusBukuList = ['Tercatat', 'Tervalidasi', 'Disalurkan'];

    $nasabahPayload = $nasabahList->map(function ($ns) {
        $setorRows = $ns->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik');
        $tarikRows = $ns->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') === 'Tarik');
        return [
            'id'                 => $ns->id,
            'no_buku'            => $ns->no_buku,
            'nama_pegawai'       => $ns->nama_pegawai,
            'nip'                => $ns->nip,
            'bidang'             => $ns->bidang,
            'jabatan'            => $ns->jabatan,
            'posisi_bidang'      => $ns->posisi_bidang,
            'telepon'            => $ns->telepon,
            'status_keanggotaan' => $ns->status_keanggotaan,
            'setoran_count'      => $setorRows->count(),
            'total_kg'           => round((float) $setorRows->sum('berat_kg'), 2),
            'total_rp'           => (int) $setorRows->sum('nilai_rp') - (int) $tarikRows->sum('nilai_rp'),
        ];
    })->values();
@endphp

<style>
    /* Unified, crisp action buttons for Bank Sampah toolbar */
    .bs-action-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .bs-act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1;
        letter-spacing: 0.01em;
        white-space: nowrap;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
    }
    .bs-act-btn:hover {
        transform: translateY(-1px);
    }
    .bs-act-btn:active {
        transform: scale(0.97);
    }
    .bs-act-btn i {
        font-size: 13.5px;
        line-height: 1;
    }
    .bs-act-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .bs-act-primary:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.34);
    }
    .bs-act-emerald {
        background: rgba(16, 185, 129, 0.12);
        border-color: rgba(16, 185, 129, 0.34);
        color: #047857;
    }
    .bs-act-emerald:hover {
        background: rgba(16, 185, 129, 0.20);
        border-color: #10b981;
        color: #065f46;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.18);
    }
    .bs-act-sky {
        background: rgba(14, 165, 233, 0.12);
        border-color: rgba(14, 165, 233, 0.34);
        color: #0369a1;
    }
    .bs-act-sky:hover {
        background: rgba(14, 165, 233, 0.20);
        border-color: #0ea5e9;
        color: #075985;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.18);
    }
    .bs-act-amber {
        background: rgba(245, 158, 11, 0.14);
        border-color: rgba(245, 158, 11, 0.42);
        color: #b45309;
    }
    .bs-act-amber:hover {
        background: rgba(245, 158, 11, 0.24);
        border-color: #f59e0b;
        color: #92400e;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.22);
    }
    .bs-act-neutral {
        background: var(--bg-surface-alt);
        border-color: var(--border-color);
        color: var(--text-main);
    }
    .bs-act-neutral:hover {
        border-color: #3b82f6;
        color: #2563eb;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    html[data-theme="dark"] .bs-act-emerald,
    html[data-theme="amoled"] .bs-act-emerald {
        background: rgba(16, 185, 129, 0.16);
        color: #34d399;
    }
    html[data-theme="dark"] .bs-act-sky,
    html[data-theme="amoled"] .bs-act-sky {
        background: rgba(14, 165, 233, 0.16);
        color: #38bdf8;
    }
    html[data-theme="dark"] .bs-act-amber,
    html[data-theme="amoled"] .bs-act-amber {
        background: rgba(245, 158, 11, 0.18);
        color: #fbbf24;
    }
    html[data-theme="dark"] .bs-act-neutral:hover,
    html[data-theme="amoled"] .bs-act-neutral:hover {
        color: #60a5fa;
    }

    /* Uniform compact buttons inside Bank Sampah tables */
    .bs-tbl-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 26px;
        padding: 0 9px;
        border-radius: 7px !important;
        font-size: 11.5px !important;
        font-weight: 600;
        line-height: 1;
        vertical-align: middle;
    }

    .bs-avatar-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
        flex-shrink: 0;
        letter-spacing: 0.03em;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.16);
    }

    .bs-podium-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 12px 14px;
        height: 100%;
        position: relative;
        transition: transform 0.18s ease, box-shadow 0.2s ease;
    }
    .bs-podium-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.09);
    }
    .bs-podium-gold { border-top: 3px solid #f59e0b; }
    .bs-podium-silver { border-top: 3px solid #94a3b8; }
    .bs-podium-bronze { border-top: 3px solid #d97706; }
</style>

<div id="bsLiveAlert" class="alert alert-success d-none py-2 px-3 small no-print" role="alert"></div>

<!-- 1. KPI Ringkas (4 Kartu) -->
<section class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Penyetor &amp; Bidang</div>
                <div id="kpiTotalBuku" class="kpi-strip-value">{{ $totalNasabah }} Orang</div>
                <div id="kpiTotalBukuSub" class="kpi-strip-sub">Dari {{ $totalBidang }} bidang kantor</div>
            </div>
            <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Total Berat Terpilah</div>
                <div id="kpiTotalKg" class="kpi-strip-value">{{ number_format($totalKg, 2, ',', '.') }} kg</div>
                <div id="kpiTotalKgSub" class="kpi-strip-sub">Akumulasi sampah terpilah</div>
            </div>
            <div class="kpi-icon-box kpi-icon-emerald"><i class="bi bi-recycle"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Saldo Buku Tabungan</div>
                <div id="kpiTotalRp" class="kpi-strip-value">Rp {{ number_format($totalRp, 0, ',', '.') }}</div>
                <div class="kpi-strip-sub">Total nilai konversi rupiah</div>
            </div>
            <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-wallet2"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-strip-card">
            <div>
                <div class="kpi-strip-label">Buku Catatan Setoran</div>
                <div id="kpiTotalSetoran" class="kpi-strip-value">{{ $totalSetoran }} Catatan</div>
                <div id="kpiTotalSetoranSub" class="kpi-strip-sub">Update terakhir: {{ $latestDate }}</div>
            </div>
            <div class="kpi-icon-box kpi-icon-indigo"><i class="bi bi-journal-check"></i></div>
        </div>
    </div>
</section>

<!-- 2. TOMBOL AKSI CEPAT + FORM INPUT MANUAL (COLLAPSIBLE AGAR TABEL TRANSPARANSI LANGSUNG TERLIHAT) -->
<section id="bsInputPanel" class="dash-card mb-3 no-print">
    <div class="dash-card-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-semibold small"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Menu Input &amp; Sumber Data Bank Sampah</span>
            <span id="bsLiveSyncBadge" class="badge bg-success-subtle text-success rounded-pill" title="Sinkronisasi otomatis tiap 10 detik untuk setoran online HP maupun antar perangkat">
                <i class="bi bi-broadcast me-1"></i>Live Sync (10d)
            </span>
        </div>
        <div class="bs-action-strip">
            <button id="btnToggleManualForm" type="button" class="bs-act-btn bs-act-primary" data-bs-toggle="collapse" data-bs-target="#bsInputCollapse" aria-expanded="true">
                <i class="bi bi-pencil-square"></i><span>Isi Data Manual</span>
            </button>
            <button type="button" class="bs-act-btn bs-act-emerald" data-bs-toggle="modal" data-bs-target="#modalAmbilExcel">
                <i class="bi bi-file-earmark-excel-fill"></i><span>Ambil dari Excel</span>
            </button>
            <button type="button" class="bs-act-btn bs-act-sky" data-bs-toggle="modal" data-bs-target="#modalAmbilOnline">
                <i class="bi bi-cloud-arrow-down-fill"></i><span>Ambil dari Data Online</span>
            </button>
            @if ($canManage)
                <button type="button" id="btnOpenTarikSaldo" class="bs-act-btn bs-act-amber" data-bs-toggle="modal" data-bs-target="#modalTarikSaldo">
                    <i class="bi bi-cash-coin"></i><span>Tarik Saldo</span>
                </button>
                <button type="button" id="btnOpenTarifSampah" class="bs-act-btn bs-act-neutral" data-bs-toggle="modal" data-bs-target="#modalTarifSampah">
                    <i class="bi bi-tags-fill text-info"></i><span>Atur Harga/kg</span>
                </button>
            @endif
            <a href="{{ route('bank-sampah.online') }}" target="_blank" class="bs-act-btn bs-act-neutral" title="Buka Form Online Pegawai">
                <i class="bi bi-box-arrow-up-right"></i><span>Form Pegawai</span>
            </a>
        </div>
    </div>
    <div id="bsInputCollapse" class="collapse show">
        <div class="dash-card-body border-top" style="border-color: var(--border-soft) !important;">
            <form id="formQuickSetoran" method="POST" action="{{ route('bank_setoran.store') }}" class="row g-2 align-items-end">
            @csrf
            <input type="hidden" name="nasabah_id" value="__NEW__">
            <input type="hidden" name="status_buku" value="Tervalidasi">
            <input type="hidden" name="petugas_pencatat" value="{{ auth()->user()?->nama_lengkap ?? 'Tim Bank Sampah' }}">

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-semibold">Nama Pegawai / Penyetor <span class="text-danger">*</span></label>
                <input id="bsNamaInput" type="text" name="nama_pegawai_baru" list="listPegawaiKantor" class="form-control form-control-sm" placeholder="Ketik nama atau pilih..." required>
                <datalist id="listPegawaiKantor"></datalist>
            </div>

            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label small fw-semibold">Bidang <span class="text-danger">*</span></label>
                <input id="bsBidangInput" type="text" name="bidang_baru" list="listBidangKantor" class="form-control form-control-sm" value="Bidang INFRASWIL" required>
                <datalist id="listBidangKantor">
                    @foreach ($bidangList as $bd)
                        <option value="{{ $bd }}">
                    @endforeach
                </datalist>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-semibold">Jenis Sampah Terpilah <span class="text-danger">*</span></label>
                <input id="bsJenisInput" type="text" name="jenis_sampah" list="listJenisSampah" class="form-control form-control-sm" value="Kertas / Kardus / Arsip" placeholder="Pilih atau ketik jenis..." required>
                <datalist id="listJenisSampah">
                    @foreach ($jenisList as $jName => $jHarga)
                        <option value="{{ $jName }}">
                    @endforeach
                </datalist>
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label class="form-label small fw-semibold">Berat (kg) <span class="text-danger">*</span></label>
                <input id="bsBeratInput" type="number" step="0.01" min="0.01" name="berat_kg" class="form-control form-control-sm" value="2.00" required>
            </div>

            <div class="col-6 col-md-3 col-lg-1">
                <label class="form-label small fw-semibold">Harga/kg</label>
                <input id="bsHargaInput" type="number" min="0" name="harga_per_kg" class="form-control form-control-sm" value="2800" required>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label class="form-label small">Tanggal Setor</label>
                <input type="date" name="tanggal_setor" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small">Jabatan (Opsional)</label>
                <input id="bsJabatanInput" type="text" name="jabatan_baru" class="form-control form-control-sm" placeholder="Contoh: Perencana Ahli Muda / Kabid">
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small">Posisi di Bidang (Opsional)</label>
                <input id="bsPosisiInput" type="text" name="posisi_bidang_baru" class="form-control form-control-sm" placeholder="Contoh: Subbid Infrastruktur / Staf">
            </div>

            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label small">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Botol / arsip ruangan...">
            </div>

            <div class="col-6 col-md-6 col-lg-2">
                <label class="form-label small">Estimasi Tabungan</label>
                <div id="bsNilaiPreview" class="form-control form-control-sm bg-body-secondary fw-bold text-success">Rp 5.600</div>
            </div>

            <div class="col-6 col-md-6 col-lg-2 d-grid">
                <button type="submit" class="btn-primary-luxury justify-content-center">
                    <i class="bi bi-save-fill"></i><span>Simpan Data</span>
                </button>
            </div>
        </form>
        </div>
    </div>
</section>

<!-- 2B. PODIUM TOP 3 PEGAWAI PENYETOR TERAKTIF -->
<section id="bsTopPodiumSection" class="mb-3 no-print">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-bold text-uppercase" style="letter-spacing:0.04em; color:var(--text-secondary);">
            <i class="bi bi-trophy-fill text-warning me-1"></i>Podium Apresiasi Penyetor Teraktif BAPPERIDA
        </span>
        <span class="small text-muted">Otomatis diperbarui dari total berat setoran terpilah</span>
    </div>
    <div id="bsTopPodiumRow" class="row g-2"></div>
</section>

<!-- 3. TRANSPARANSI DATA PENYETOR (TAB: PER PEGAWAI [DEFAULT] | PER BIDANG | RIWAYAT TRANSAKSI) -->
<section class="dash-card mb-3">
    <div class="dash-card-header flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-semibold small"><i class="bi bi-eye-fill text-primary me-1"></i>Transparansi Data Penyetor</span>
            <ul class="nav nav-pills gap-1 no-print" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-1 px-3 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabViewPegawai" type="button">
                        <i class="bi bi-person-check-fill me-1"></i>Per Pegawai (<span id="badgePegawaiSetorCount">{{ $nasabahList->filter(fn ($n) => $n->setoran->count() > 0)->count() }}</span>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-3 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabViewBidang" type="button">
                        <i class="bi bi-diagram-3-fill me-1"></i>Per Bidang
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-3 small fw-semibold" data-bs-toggle="pill" data-bs-target="#tabViewRiwayat" type="button">
                        <i class="bi bi-journal-text me-1"></i>Riwayat Setoran (<span id="badgeSetoranCount">{{ $setoranList->count() }}</span>)
                    </button>
                </li>
            </ul>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap no-print">
            <select id="filterSetoranBulan" class="form-select form-select-sm" style="width: auto; font-size: 12px;">
                <option value="">Semua Bulan</option>
            </select>
            <select id="filterSetoranBidang" class="form-select form-select-sm" style="width: auto; font-size: 12px;">
                <option value="">Semua Bidang</option>
                @foreach ($nasabahList->pluck('bidang')->unique()->sort() as $bdOpt)
                    <option value="{{ $bdOpt }}">{{ $bdOpt }}</option>
                @endforeach
            </select>
            <div class="input-group input-group-sm" style="width: 210px;">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" id="searchSetoranInput" class="form-control" placeholder="Cari nama / kategori sampah...">
            </div>
            <button type="button" id="btnExportBankExcel" class="btn btn-sm btn-soft-success"><i class="bi bi-file-earmark-excel-fill me-1"></i>Excel</button>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-soft-secondary"><i class="bi bi-printer-fill me-1"></i>PDF</button>
        </div>
    </div>

    <div class="dash-card-body">
        <div class="tab-content">
            <!-- TAB 1 (DEFAULT): TABEL TRANSPARANSI NAMA PEGAWAI YANG SUDAH SETOR, KATEGORI & TOTAL BERAT -->
            <div class="tab-pane fade show active" id="tabViewPegawai">
                <div class="table-responsive">
                    <table id="tableTransparansiPegawai" class="table table-hover table-bordered table-smart align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:40px;">No.</th>
                                <th>Nama Pegawai Penyetor</th>
                                <th>Bidang / Jabatan &amp; Posisi di Bidang</th>
                                <th>Kategori Sampah Apa Saja</th>
                                <th class="text-center">Frekuensi</th>
                                <th class="text-end">Total Berat (kg)</th>
                                <th class="text-end">Saldo (Rp)</th>
                                <th class="text-center no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyTransparansiPegawai">
                            @php $urutP = 0; @endphp
                            @forelse ($nasabahList->sortByDesc(fn ($n) => $n->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik')->sum('berat_kg')) as $ns)
                                @php
                                    $urutP++;
                                    $nsSetor = $ns->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik');
                                    $nsTarik = $ns->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') === 'Tarik');
                                    $byCat = $nsSetor->groupBy('jenis_sampah')->map(fn ($g) => (float) $g->sum('berat_kg'));
                                    $sumKg = (float) $nsSetor->sum('berat_kg');
                                    $sumRp = (int) $nsSetor->sum('nilai_rp') - (int) $nsTarik->sum('nilai_rp');
                                @endphp
                                <tr>
                                    <td class="text-center small fw-bold">{{ $urutP }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $ns->nama_pegawai }}</div>
                                        <div class="small text-muted"><code>{{ $ns->no_buku }}</code></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $ns->bidang }}</span>
                                        @if ($ns->jabatan)
                                            <div class="small fw-semibold mt-1">{{ $ns->jabatan }}</div>
                                        @endif
                                        @if ($ns->posisi_bidang)
                                            <div class="small text-muted">Posisi: {{ $ns->posisi_bidang }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($byCat as $cName => $cKg)
                                            <span class="badge bg-info-subtle text-info me-1 mb-1">{{ $cName }}: {{ number_format($cKg, 2, ',', '.') }} kg</span>
                                        @empty
                                            <span class="small text-muted">Belum ada setoran</span>
                                        @endforelse
                                    </td>
                                    <td class="text-center">{{ $nsSetor->count() }}x</td>
                                    <td class="text-end fw-bold">{{ number_format($sumKg, 2, ',', '.') }} kg</td>
                                    <td class="text-end fw-bold text-success">Rp {{ number_format($sumRp, 0, ',', '.') }}</td>
                                    <td class="text-center no-print">-</td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="text-center text-muted py-3">Belum ada pegawai yang menyetor.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: SETORAN PER BIDANG & PER ORANG DI MASING-MASING BIDANG -->
            <div class="tab-pane fade" id="tabViewBidang">
                <div id="bidangFilterPills" class="d-flex flex-wrap gap-1 mb-3 no-print"></div>
                <div id="perOrangPerBidangContainer" class="row g-3"></div>
            </div>

            <!-- TAB 3: RIWAYAT SETORAN HARIAN (PER TRANSAKSI) -->
            <div class="tab-pane fade" id="tabViewRiwayat">
                <div class="table-responsive">
                    <table id="tableSetoranBuku" class="table table-hover table-bordered table-smart align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:40px;">No.</th>
                                <th>Nama Penyetor &amp; Bidang</th>
                                <th>Kategori Sampah</th>
                                <th class="text-end">Berat (kg)</th>
                                <th class="text-end">Nilai (Rp)</th>
                                <th>Tanggal &amp; No. Trx</th>
                                <th class="text-center">Status</th>
                                <th>Keterangan</th>
                                @if ($canManage)
                                    <th class="text-center no-print">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="tbodySetoranBuku">
                            @forelse ($setoranList as $idx => $st)
                                @php
                                    $isTarik = ($st->jenis_transaksi ?? 'Setor') === 'Tarik';
                                    $stCls = $st->status_buku === 'Disalurkan' ? 'bg-success' : ($st->status_buku === 'Tervalidasi' ? 'bg-primary' : 'bg-warning text-dark');
                                @endphp
                                <tr>
                                    <td class="text-center small fw-bold">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $st->nasabah?->nama_pegawai ?? '-' }}</div>
                                        <div class="small text-muted">{{ $st->nasabah?->bidang ?? '' }}</div>
                                    </td>
                                    <td>
                                        @if ($isTarik)
                                            <span class="badge bg-danger-subtle text-danger rounded-pill"><i class="bi bi-cash-coin me-1"></i>{{ $st->jenis_sampah }}</span>
                                        @else
                                            <span class="badge bg-info-subtle text-info rounded-pill">{{ $st->jenis_sampah }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">{{ $isTarik ? '-' : number_format((float) $st->berat_kg, 2, ',', '.') . ' kg' }}</td>
                                    <td class="text-end fw-bold {{ $isTarik ? 'text-danger' : 'text-success' }}">{{ $isTarik ? '- ' : '' }}Rp {{ number_format((int) $st->nilai_rp, 0, ',', '.') }}</td>
                                    <td class="text-nowrap">
                                        <div class="small fw-semibold">{{ $st->tanggal_setor }}</div>
                                        <code>{{ $st->no_transaksi }}</code>
                                    </td>
                                    <td class="text-center"><span class="badge {{ $stCls }} rounded-pill">{{ $st->status_buku }}</span></td>
                                    <td class="small text-muted">{{ $st->keterangan ?: '-' }}</td>
                                    @if ($canManage)
                                        <td class="text-center no-print text-nowrap">-</td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="{{ $canManage ? 9 : 8 }}" class="text-center text-muted py-3">Belum ada data setoran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. GRAFIK RINGKAS (2 Grafik Bersih: Per Bidang & Per Jenis) -->
<section class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-bar-chart-fill text-primary me-1"></i>Total Setoran per Bidang (kg)</span>
            </div>
            <div class="dash-card-body">
                <div id="chartBidangPenyetor" class="chart-box" style="min-height: 245px;"></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-pie-chart-fill text-success me-1"></i>Jenis Sampah Terpilah (kg)</span>
            </div>
            <div class="dash-card-body">
                <div id="chartJenisSampah" class="chart-box" style="min-height: 245px;"></div>
            </div>
        </div>
    </div>
</section>

<!-- MODAL 1: AMBIL DATA DARI EXCEL (.xlsx / .xls / .csv) -->
<div class="modal fade no-print" id="modalAmbilExcel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
            <div class="modal-header">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-file-earmark-excel-fill text-success me-2"></i>Ambil Data dari Excel / CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">Unggah file Excel (<code>.xlsx</code>, <code>.xls</code>, <code>.csv</code>) berisi kolom Nama Pegawai, Bidang, Jenis Sampah, Berat (kg), Harga/kg.</p>
                <div class="mb-3">
                    <button id="btnDownloadTemplateBank" type="button" class="btn btn-sm btn-soft-primary">
                        <i class="bi bi-download me-1"></i>Unduh Contoh Template (.xlsx)
                    </button>
                </div>
                <label class="form-label small fw-semibold">Pilih File Excel / CSV</label>
                <input id="inpBatchExcelBank" type="file" accept=".xlsx,.xls,.csv" class="form-control form-control-sm">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                <button id="btnImportExcelBank" type="button" class="btn-primary-luxury">
                    <i class="bi bi-cloud-upload-fill"></i><span>Ambil &amp; Simpan ke Database</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 2: AMBIL DATA DARI SUMBER ONLINE (Google Sheets / Link CSV / JSON / Form Online) -->
<div class="modal fade no-print" id="modalAmbilOnline" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
            <div class="modal-header">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-cloud-arrow-down-fill text-primary me-2"></i>Ambil dari Data Online</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 pb-3 border-bottom" style="border-color: var(--border-soft) !important;">
                    <label class="form-label small fw-bold"><i class="bi bi-link-45deg text-primary me-1"></i>1. Dari Link Google Sheets, Link CSV, atau API JSON Online</label>
                    <p class="small text-muted mb-2">Masukkan tautan Google Sheets publik (<em>Share &rarr; Anyone with the link</em>) atau URL file <code>.csv</code> / <code>.json</code> HTTPS online:</p>
                    <div class="input-group input-group-sm">
                        <input id="inpGoogleSheetUrl" type="url" class="form-control" placeholder="https://docs.google.com/spreadsheets/d/... atau https://.../data.csv">
                        <button id="btnSyncGoogleSheet" type="button" class="btn btn-primary fw-semibold">
                            <i class="bi bi-cloud-check me-1"></i>Tarik &amp; Simpan
                        </button>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom" style="border-color: var(--border-soft) !important;">
                    <label class="form-label small fw-bold"><i class="bi bi-clipboard-data text-info me-1"></i>2. Tempel Salinan Data (dari Excel Online / Google Sheets / WA)</label>
                    <textarea id="inpPasteTableData" rows="3" class="form-control form-control-sm mb-2" placeholder="Tempel baris di sini (format: Nama Penyetor, Bidang, Jenis Sampah, Berat kg)&#10;Si A, Bidang INFRASWIL, Kertas / Kardus, 4.5&#10;Si B, Sekretariat, Plastik / Botol PET, 2.0"></textarea>
                    <button id="btnSavePasteData" type="button" class="btn btn-sm btn-info text-white fw-semibold">
                        <i class="bi bi-save me-1"></i>Proses &amp; Simpan Data Tempelan
                    </button>
                </div>

                <div>
                    <label class="form-label small fw-bold"><i class="bi bi-phone-vibrate text-success me-1"></i>3. Link Formulir Input Online Pegawai (Tanpa Login Admin)</label>
                    <div class="input-group input-group-sm">
                        <input id="inpOnlineFormUrl" type="text" class="form-control" value="{{ route('bank-sampah.online') }}" readonly>
                        <button id="btnCopyOnlineLink" type="button" class="btn btn-soft-secondary"><i class="bi bi-clipboard me-1"></i>Salin</button>
                        <a href="{{ route('bank-sampah.online') }}" target="_blank" class="btn btn-success"><i class="bi bi-box-arrow-up-right me-1"></i>Buka Form</a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cetak Buku Tabungan per Pegawai -->
<div class="modal fade" id="modalBukuTabungan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
            <div class="modal-header no-print">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-journal-text text-primary me-1"></i>Buku Tabungan Sampah Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div id="bukuTabunganPrintArea" class="modal-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 pb-2 mb-3 border-bottom" style="border-color:var(--border-soft) !important;">
                    <div>
                        <div class="small text-uppercase fw-bold text-primary">Bank Sampah Internal BAPPERIDA Kab. Jombang</div>
                        <h5 id="bukuNama" class="fw-bold mb-0">-</h5>
                        <div id="bukuMeta" class="small text-muted">-</div>
                    </div>
                    <div class="text-end">
                        <span id="bukuNoRek" class="badge bg-primary-subtle text-primary fs-6">BSI-000</span>
                        <div id="bukuSaldoNet" class="fw-bold fs-5 text-success mt-1">Rp 0</div>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="p-2 rounded border text-center" style="border-color:var(--border-soft) !important;">
                            <div class="small text-muted">Total Berat Setor</div>
                            <div id="bukuSumKg" class="fw-bold">0,00 kg</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded border text-center" style="border-color:var(--border-soft) !important;">
                            <div class="small text-muted">Total Kredit Setor</div>
                            <div id="bukuSumMasuk" class="fw-bold text-success">Rp 0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded border text-center" style="border-color:var(--border-soft) !important;">
                            <div class="small text-muted">Total Tarik Saldo</div>
                            <div id="bukuSumKeluar" class="fw-bold text-danger">Rp 0</div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal &amp; No. Trx</th>
                                <th>Jenis</th>
                                <th>Uraian / Kategori</th>
                                <th class="text-end">Berat</th>
                                <th class="text-end">Mutasi (Rp)</th>
                                <th class="text-end">Saldo (Rp)</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyBukuTabunganDetail"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" id="btnPrintBukuSlip" class="btn btn-primary fw-semibold"><i class="bi bi-printer-fill me-1"></i>Cetak Buku Tabungan</button>
            </div>
        </div>
    </div>
</div>

@if ($canManage)
    <!-- Modal Tarik Saldo Tabungan Pegawai -->
    <div class="modal fade no-print" id="modalTarikSaldo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formTarikSaldoModal" method="POST" action="{{ route('bank_mgr.tarik_saldo') }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-cash-coin text-warning me-1"></i>Penarikan Saldo Tabungan Sampah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih Pegawai Penyetor <span class="text-danger">*</span></label>
                        <select id="tarikNasabahId" name="nasabah_id" class="form-select form-select-sm" required></select>
                        <div id="tarikSaldoTersedia" class="small text-success fw-semibold mt-1">Saldo tersedia: Rp 0</div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Nominal Penarikan (Rp) <span class="text-danger">*</span></label>
                            <input id="tarikNominalRp" type="number" min="500" step="500" name="nominal_rp" class="form-control form-control-sm" required placeholder="Contoh: 10000">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tanggal Penarikan <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_tarik" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Petugas Pencair</label>
                            <input type="text" name="petugas_pencatat" value="{{ auth()->user()?->nama_lengkap ?? 'Petugas Bank Sampah' }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Pencairan tunai / transfer koperasi">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold"><i class="bi bi-check2-circle me-1"></i>Proses Tarik Saldo</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pegawai -->
    <div class="modal fade no-print" id="modalEditNasabah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditNasabahModal" method="POST" action="" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold">Edit Penyetor: <span id="editNasTitle"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label small">No. Buku</label><input id="editNasBuku" type="text" name="no_buku" class="form-control form-control-sm" required></div>
                        <div class="col-6">
                            <label class="form-label small">Status</label>
                            <select id="editNasStatus" name="status_keanggotaan" class="form-select form-select-sm" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Cuti/Nonaktif">Cuti/Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-12"><label class="form-label small">Nama Pegawai</label><input id="editNasNama" type="text" name="nama_pegawai" class="form-control form-control-sm" required></div>
                        <div class="col-6"><label class="form-label small">NIP / Status</label><input id="editNasNip" type="text" name="nip" class="form-control form-control-sm"></div>
                        <div class="col-6"><label class="form-label small">No. HP / WA</label><input id="editNasTelp" type="text" name="telepon" class="form-control form-control-sm"></div>
                        <div class="col-12"><label class="form-label small">Bidang</label><input id="editNasBidang" type="text" name="bidang" list="listBidangKantor" class="form-control form-control-sm" required></div>
                        <div class="col-12"><label class="form-label small">Jabatan</label><input id="editNasJabatan" type="text" name="jabatan" class="form-control form-control-sm"></div>
                        <div class="col-12"><label class="form-label small">Posisi di Bidang</label><input id="editNasPosisi" type="text" name="posisi_bidang" class="form-control form-control-sm"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-luxury">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Atur Tarif Harga Sampah per Kg -->
    <div class="modal fade no-print" id="modalTarifSampah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form id="formTarifSampahModal" method="POST" action="{{ route('bank_mgr.tarif.save') }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                @csrf
                <input type="hidden" name="redirect_to" value="bank">
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-tags-fill text-info me-1"></i>Pengaturan Tarif Harga Sampah Terpilah (Rp/kg)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="small text-muted mb-2">Perubahan harga di sini langsung berlaku pada form input admin maupun formulir online pegawai (<code>/setor-sampah-online</code>).</div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-2">
                            <thead>
                                <tr>
                                    <th>Kategori / Jenis Sampah Terpilah</th>
                                    <th style="width: 170px;">Tarif (Rp / kg)</th>
                                    <th class="text-center" style="width: 60px;">Hapus</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyTarifEditor"></tbody>
                        </table>
                    </div>
                    <button type="button" id="btnAddTarifRow" class="btn btn-sm btn-soft-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori Baru
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-save me-1"></i>Simpan Daftar Tarif</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Setoran -->
    <div class="modal fade no-print" id="modalEditSetoran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form id="formEditSetoranModal" method="POST" action="" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-bold">Edit Setoran: <span id="editSetTitle"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-4"><label class="form-label small">No. Transaksi</label><input id="editSetTrx" type="text" name="no_transaksi" class="form-control form-control-sm" required></div>
                        <div class="col-md-4"><label class="form-label small">Tanggal Setor</label><input id="editSetTgl" type="date" name="tanggal_setor" class="form-control form-control-sm" required></div>
                        <div class="col-md-4">
                            <label class="form-label small">Status</label>
                            <select id="editSetStatus" name="status_buku" class="form-select form-select-sm" required>
                                @foreach ($statusBukuList as $sb)
                                    <option value="{{ $sb }}">{{ $sb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Pegawai / Bidang</label>
                            <select id="editSetNasabah" name="nasabah_id" class="form-select form-select-sm" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Jenis Sampah</label>
                            <input id="editSetJenis" type="text" name="jenis_sampah" list="listJenisSampah" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4"><label class="form-label small">Berat (kg)</label><input id="editSetBerat" type="number" step="0.01" min="0.01" name="berat_kg" class="form-control form-control-sm" required></div>
                        <div class="col-md-4"><label class="form-label small">Harga / kg (Rp)</label><input id="editSetHarga" type="number" min="0" name="harga_per_kg" class="form-control form-control-sm" required></div>
                        <div class="col-md-4"><label class="form-label small">Petugas</label><input id="editSetPetugas" type="text" name="petugas_pencatat" class="form-control form-control-sm"></div>
                        <div class="col-12"><label class="form-label small">Keterangan</label><input id="editSetKet" type="text" name="keterangan" class="form-control form-control-sm"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-luxury">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canManage   = @json($canManage);
    const csrfToken   = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const apiUrl      = @json(route('api.bank_sampah'));
    const baseNasabah = @json(url('/bank-sampah-kelola/nasabah'));
    const baseSetoran = @json(url('/bank-sampah-kelola/setoran'));
    const tarikUrl    = @json(route('bank_mgr.tarik_saldo'));
    const tarifUrl    = @json(route('bank_mgr.tarif.save'));
    let jenisPrices   = @json($jenisList);
    const isDark      = ['dark', 'amoled'].includes(document.documentElement.getAttribute('data-theme'));
    const txtColor    = isDark ? '#cbd5e1' : '#334155';
    const gridColor   = isDark ? 'rgba(148,163,184,0.14)' : 'rgba(15,23,42,0.08)';

    let stateNasabah  = @json($nasabahPayload);
    let stateSetoran  = @json($setoranList);
    let activeBidangFilter = 'ALL';
    let chartBidangInst = null;
    let chartJenisInst  = null;

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function fmtNum(val, dec = 2) {
        return Number(val || 0).toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec });
    }
    function fmtRp(val) {
        return 'Rp ' + Math.round(Number(val || 0)).toLocaleString('id-ID');
    }
    function showLiveAlert(msg, isError = false) {
        const el = document.getElementById('bsLiveAlert');
        if (!el) return;
        el.className = `alert ${isError ? 'alert-danger' : 'alert-success'} py-2 px-3 small no-print`;
        el.innerHTML = `<i class="bi ${isError ? 'bi-exclamation-triangle-fill' : 'bi-check-circle-fill'} me-1"></i>${esc(msg)}`;
        el.classList.remove('d-none');
        setTimeout(() => el.classList.add('d-none'), 5000);
    }

    const bsNamaInp    = document.getElementById('bsNamaInput');
    const bsBidangInp  = document.getElementById('bsBidangInput');
    const bsJabatanInp = document.getElementById('bsJabatanInput');
    const bsPosisiInp  = document.getElementById('bsPosisiInput');
    const bsJenisInp   = document.getElementById('bsJenisInput');
    const bsBeratInp   = document.getElementById('bsBeratInput');
    const bsHargaInp   = document.getElementById('bsHargaInput');
    const bsPrevEl     = document.getElementById('bsNilaiPreview');

    function syncNilaiPreview() {
        const b = parseFloat(bsBeratInp?.value || '0') || 0;
        const h = parseInt(bsHargaInp?.value || '0', 10) || 0;
        if (bsPrevEl) bsPrevEl.textContent = fmtRp(Math.round(b * h));
    }

    bsNamaInp?.addEventListener('input', () => {
        const match = stateNasabah.find((n) => n.nama_pegawai.toLowerCase() === bsNamaInp.value.trim().toLowerCase());
        if (match) {
            if (bsBidangInp) bsBidangInp.value = match.bidang || 'Bidang INFRASWIL';
            if (bsJabatanInp) bsJabatanInp.value = match.jabatan || '';
            if (bsPosisiInp) bsPosisiInp.value = match.posisi_bidang || '';
        }
    });
    bsJenisInp?.addEventListener('input', () => {
        const val = bsJenisInp.value.trim();
        if (jenisPrices[val] !== undefined && bsHargaInp) {
            bsHargaInp.value = jenisPrices[val];
            syncNilaiPreview();
        }
    });
    bsBeratInp?.addEventListener('input', syncNilaiPreview);
    bsHargaInp?.addEventListener('input', syncNilaiPreview);

    function syncDatalists() {
        const dl = document.getElementById('listPegawaiKantor');
        if (dl) {
            dl.innerHTML = stateNasabah.map((n) => `<option value="${esc(n.nama_pegawai)}">`).join('');
        }
        const dlJenis = document.getElementById('listJenisSampah');
        if (dlJenis) {
            dlJenis.innerHTML = Object.keys(jenisPrices || {}).map((j) => `<option value="${esc(j)}">`).join('');
        }
        const tbTarif = document.getElementById('tbodyTarifEditor');
        if (tbTarif) {
            tbTarif.innerHTML = Object.entries(jenisPrices || {}).map(([jn, jh]) =>
                `<tr>
                    <td><input type="text" name="jenis_nama[]" class="form-control form-control-sm" value="${esc(jn)}" required></td>
                    <td><input type="number" min="0" step="100" name="harga_rp[]" class="form-control form-control-sm" value="${Number(jh || 0)}" required></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 js-del-tarif-row"><i class="bi bi-trash"></i></button></td>
                </tr>`
            ).join('');
        }
        const editSetNas = document.getElementById('editSetNasabah');
        if (editSetNas) {
            editSetNas.innerHTML = stateNasabah.map((n) => `<option value="${n.id}">${esc(n.nama_pegawai)} (${esc(n.bidang)})</option>`).join('');
        }
        const tarikNasSel = document.getElementById('tarikNasabahId');
        if (tarikNasSel) {
            const agg = computeAggregates();
            const prevVal = tarikNasSel.value;
            tarikNasSel.innerHTML = agg.orangArr.map((o) =>
                `<option value="${o.id}" data-saldo="${o.nilai_rp}">${esc(o.nama_pegawai)} (${esc(o.bidang)}) — Saldo ${fmtRp(o.nilai_rp)}</option>`
            ).join('');
            if (prevVal) tarikNasSel.value = prevVal;
            const updSaldoHint = () => {
                const opt = tarikNasSel.options[tarikNasSel.selectedIndex];
                const sal = Number(opt?.getAttribute('data-saldo') || 0);
                const el = document.getElementById('tarikSaldoTersedia');
                if (el) el.textContent = 'Saldo tersedia: ' + fmtRp(sal);
            };
            tarikNasSel.onchange = updSaldoHint;
            updSaldoHint();
        }
    }

    function computeAggregates(monthFilter = '') {
        let totalKg = 0;
        let totalRp = 0;

        const bidangMap = {};
        const orangMap  = {};
        const jenisMap  = {};

        stateNasabah.forEach((n) => {
            const bd = n.bidang || 'Lainnya';
            if (!bidangMap[bd]) bidangMap[bd] = { bidang: bd, berat_kg: 0, nilai_rp: 0, orang: [] };
            orangMap[n.id] = {
                id: n.id,
                no_buku: n.no_buku,
                nama_pegawai: n.nama_pegawai,
                bidang: bd,
                jabatan: n.jabatan || '',
                posisi_bidang: n.posisi_bidang || '',
                berat_kg: 0,
                nilai_rp: 0,
                setor_rp: 0,
                tarik_rp: 0,
                transaksi: 0,
                jenis_rincian: {}
            };
            bidangMap[bd].orang.push(orangMap[n.id]);
        });

        stateSetoran.forEach((s) => {
            if (monthFilter && !String(s.tanggal_setor || '').startsWith(monthFilter)) return;
            const isTarik = (s.jenis_transaksi || 'Setor') === 'Tarik';
            const kg = isTarik ? 0 : Number(s.berat_kg || 0);
            const rp = Number(s.nilai_rp || 0);
            const deltaRp = isTarik ? -rp : rp;
            const jn = s.jenis_sampah || 'Lainnya';
            const bd = s.nasabah?.bidang || 'Lainnya';

            totalKg += kg;
            totalRp += deltaRp;

            if (!isTarik) {
                if (!jenisMap[jn]) jenisMap[jn] = { jenis: jn, berat_kg: 0, nilai_rp: 0, transaksi: 0 };
                jenisMap[jn].berat_kg += kg;
                jenisMap[jn].nilai_rp += rp;
                jenisMap[jn].transaksi += 1;
            }

            if (orangMap[s.nasabah_id]) {
                const o = orangMap[s.nasabah_id];
                o.berat_kg += kg;
                o.nilai_rp += deltaRp;
                if (isTarik) {
                    o.tarik_rp += rp;
                } else {
                    o.setor_rp += rp;
                    o.transaksi += 1;
                    o.jenis_rincian[jn] = (o.jenis_rincian[jn] || 0) + kg;
                }
                if (bidangMap[o.bidang]) {
                    bidangMap[o.bidang].berat_kg += kg;
                    bidangMap[o.bidang].nilai_rp += deltaRp;
                }
            } else if (bidangMap[bd]) {
                bidangMap[bd].berat_kg += kg;
                bidangMap[bd].nilai_rp += deltaRp;
            }
        });

        return {
            totalKg,
            totalRp,
            orangArr: Object.values(orangMap).sort((a, b) => b.berat_kg - a.berat_kg),
            bidangArr: Object.values(bidangMap).sort((a, b) => b.berat_kg - a.berat_kg),
            jenisArr: Object.values(jenisMap).sort((a, b) => b.berat_kg - a.berat_kg),
        };
    }

    function openQuickFormAndFocus(el) {
        const col = document.getElementById('bsInputCollapse');
        if (col && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(col, { toggle: false }).show();
        }
        document.getElementById('bsInputPanel')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(() => el?.focus(), 200);
    }

    function bindNasabahButtons(scopeEl) {
        scopeEl.querySelectorAll('.js-quick-setor-person').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (bsNamaInp) bsNamaInp.value = btn.getAttribute('data-name') || '';
                if (bsBidangInp) bsBidangInp.value = btn.getAttribute('data-bidang') || 'Bidang INFRASWIL';
                openQuickFormAndFocus(bsBeratInp);
            });
        });
        scopeEl.querySelectorAll('.js-open-edit-nas').forEach((b) => {
            b.addEventListener('click', () => {
                const ns = stateNasabah.find((x) => String(x.id) === String(b.getAttribute('data-id')));
                if (!ns) return;
                const form = document.getElementById('formEditNasabahModal');
                form.action = `${baseNasabah}/${ns.id}`;
                document.getElementById('editNasTitle').textContent = ns.no_buku;
                document.getElementById('editNasBuku').value = ns.no_buku || '';
                document.getElementById('editNasStatus').value = ns.status_keanggotaan || 'Aktif';
                document.getElementById('editNasNama').value = ns.nama_pegawai || '';
                document.getElementById('editNasNip').value = ns.nip || '';
                document.getElementById('editNasTelp').value = ns.telepon || '';
                document.getElementById('editNasBidang').value = ns.bidang || '';
                document.getElementById('editNasJabatan').value = ns.jabatan || '';
                if (document.getElementById('editNasPosisi')) document.getElementById('editNasPosisi').value = ns.posisi_bidang || '';
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditNasabah')).show();
            });
        });
        scopeEl.querySelectorAll('.js-del-nas').forEach((b) => {
            b.addEventListener('click', () => {
                const id = b.getAttribute('data-id');
                const name = b.getAttribute('data-name');
                if (confirm(`Hapus penyetor "${name}" beserta riwayat setorannya?`)) {
                    submitJson(`${baseNasabah}/${id}`, 'DELETE');
                }
            });
        });
        scopeEl.querySelectorAll('.js-print-buku').forEach((b) => {
            b.addEventListener('click', () => openBukuTabunganModal(b.getAttribute('data-id')));
        });
    }

    function openBukuTabunganModal(nasabahId) {
        const ns = stateNasabah.find((x) => String(x.id) === String(nasabahId));
        if (!ns) return;
        const rowsAsc = stateSetoran
            .filter((s) => String(s.nasabah_id) === String(ns.id))
            .slice()
            .sort((a, b) => (a.tanggal_setor || '').localeCompare(b.tanggal_setor || '') || (a.id - b.id));

        let runSaldo = 0;
        let sumKg = 0;
        let sumMasuk = 0;
        let sumKeluar = 0;
        const bodyRows = rowsAsc.map((s) => {
            const isTarik = (s.jenis_transaksi || 'Setor') === 'Tarik';
            const rp = Number(s.nilai_rp || 0);
            const kg = isTarik ? 0 : Number(s.berat_kg || 0);
            if (isTarik) {
                sumKeluar += rp;
                runSaldo -= rp;
            } else {
                sumKg += kg;
                sumMasuk += rp;
                runSaldo += rp;
            }
            return `<tr>
                <td class="text-nowrap"><div class="small fw-semibold">${esc(s.tanggal_setor)}</div><code>${esc(s.no_transaksi)}</code></td>
                <td><span class="badge ${isTarik ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success'} rounded-pill">${isTarik ? 'Tarik' : 'Setor'}</span></td>
                <td class="small">${esc(s.jenis_sampah)}<div class="text-muted">${esc(s.keterangan || '')}</div></td>
                <td class="text-end">${isTarik ? '-' : fmtNum(kg, 2) + ' kg'}</td>
                <td class="text-end fw-semibold ${isTarik ? 'text-danger' : 'text-success'}">${isTarik ? '- ' : '+ '}${fmtRp(rp)}</td>
                <td class="text-end fw-bold">${fmtRp(runSaldo)}</td>
                <td class="text-center small">${esc(s.status_buku)}</td>
            </tr>`;
        }).join('') || '<tr><td colspan="7" class="text-center text-muted py-3">Belum ada mutasi transaksi pada buku ini.</td></tr>';

        document.getElementById('bukuNama').textContent = ns.nama_pegawai;
        document.getElementById('bukuMeta').textContent = `${ns.bidang}${ns.jabatan ? ' • ' + ns.jabatan : ''}${ns.posisi_bidang ? ' (' + ns.posisi_bidang + ')' : ''}`;
        document.getElementById('bukuNoRek').textContent = ns.no_buku;
        document.getElementById('bukuSaldoNet').textContent = fmtRp(runSaldo);
        document.getElementById('bukuSumKg').textContent = fmtNum(sumKg, 2) + ' kg';
        document.getElementById('bukuSumMasuk').textContent = fmtRp(sumMasuk);
        document.getElementById('bukuSumKeluar').textContent = fmtRp(sumKeluar);
        document.getElementById('tbodyBukuTabunganDetail').innerHTML = bodyRows;

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBukuTabungan')).show();
    }

    function renderAll() {
        const fBlnEl = document.getElementById('filterSetoranBulan');
        const months = Array.from(new Set(stateSetoran.map((s) => String(s.tanggal_setor || '').slice(0, 7)).filter((m) => /^\d{4}-\d{2}$/.test(m)))).sort().reverse();
        if (fBlnEl) {
            const curM = fBlnEl.value;
            const nmBulan = { '01':'Januari','02':'Februari','03':'Maret','04':'April','05':'Mei','06':'Juni','07':'Juli','08':'Agustus','09':'September','10':'Oktober','11':'November','12':'Desember' };
            fBlnEl.innerHTML = '<option value="">Semua Bulan</option>' +
                months.map((ym) => {
                    const [y, m] = ym.split('-');
                    return `<option value="${ym}">${nmBulan[m] || m} ${y}</option>`;
                }).join('');
            fBlnEl.value = months.includes(curM) ? curM : '';
        }
        const fBln = fBlnEl?.value || '';
        const agg = computeAggregates(fBln);
        const visibleSetoran = fBln ? stateSetoran.filter((s) => String(s.tanggal_setor || '').startsWith(fBln)) : stateSetoran;
        const latestDate = visibleSetoran[0]?.tanggal_setor || '-';

        const avPalette = [
            'linear-gradient(135deg,#2563eb,#1d4ed8)',
            'linear-gradient(135deg,#10b981,#047857)',
            'linear-gradient(135deg,#0ea5e9,#0369a1)',
            'linear-gradient(135deg,#8b5cf6,#6d28d9)',
            'linear-gradient(135deg,#f59e0b,#d97706)',
            'linear-gradient(135deg,#ec4899,#be185d)',
            'linear-gradient(135deg,#14b8a6,#0f766e)'
        ];
        const getInitials = (name) => {
            const parts = String(name || 'P').replace(/,.*$/, '').trim().split(/\s+/).filter(Boolean);
            return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
        };
        const getAvBg = (name) => {
            let h = 0;
            for (let i = 0; i < String(name || '').length; i++) h = (h * 31 + String(name).charCodeAt(i)) >>> 0;
            return avPalette[h % avPalette.length];
        };
        const getCatIcon = (jn) => {
            const s = String(jn || '').toLowerCase();
            if (s.includes('kertas') || s.includes('arsip') || s.includes('kardus')) return 'bi-file-earmark-text-fill';
            if (s.includes('plastik') || s.includes('botol pet')) return 'bi-cup-straw';
            if (s.includes('kaleng') || s.includes('logam')) return 'bi-box-seam-fill';
            if (s.includes('jelantah') || s.includes('minyak')) return 'bi-droplet-half';
            if (s.includes('elektronik') || s.includes('waste')) return 'bi-cpu-fill';
            if (s.includes('kaca') || s.includes('beling')) return 'bi-wine';
            if (s.includes('organik') || s.includes('taman')) return 'bi-tree-fill';
            return 'bi-recycle';
        };

        const podiumRow = document.getElementById('bsTopPodiumRow');
        if (podiumRow) {
            const top3 = agg.orangArr.filter((o) => o.berat_kg > 0).slice(0, 3);
            const medals = [
                { cls: 'bs-podium-gold', label: 'Juara 1', badge: 'bg-warning-subtle text-warning-emphasis', icon: 'bi-trophy-fill text-warning' },
                { cls: 'bs-podium-silver', label: 'Juara 2', badge: 'bg-secondary-subtle text-secondary', icon: 'bi-award-fill text-secondary' },
                { cls: 'bs-podium-bronze', label: 'Juara 3', badge: 'bg-danger-subtle text-danger', icon: 'bi-award text-danger' },
            ];
            podiumRow.innerHTML = top3.map((o, i) => {
                const md = medals[i] || medals[2];
                const pct = agg.totalKg > 0 ? Math.min(100, Math.round((o.berat_kg / agg.totalKg) * 100)) : 0;
                return `<div class="col-12 col-md-4">
                    <div class="bs-podium-card ${md.cls}">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge ${md.badge} rounded-pill"><i class="bi ${md.icon} me-1"></i>${md.label}</span>
                            <span class="small fw-bold text-success">${fmtNum(o.berat_kg, 2)} kg (${pct}%)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="bs-avatar-circle" style="background:${getAvBg(o.nama_pegawai)};">${esc(getInitials(o.nama_pegawai))}</span>
                            <div class="min-w-0">
                                <div class="fw-bold small text-truncate">${esc(o.nama_pegawai)}</div>
                                <div class="text-muted text-truncate" style="font-size:11px;">${esc(o.bidang)}</div>
                            </div>
                        </div>
                        <div class="progress" style="height:5px;">
                            <div class="progress-bar bg-success" style="width:${pct}%"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size:11px;">
                            <span class="text-muted">${o.transaksi}x setor</span>
                            <span class="fw-semibold text-primary">Saldo ${fmtRp(o.nilai_rp)}</span>
                        </div>
                    </div>
                </div>`;
            }).join('') || '<div class="col-12 small text-muted">Belum ada setoran terpilah untuk ditampilkan di podium.</div>';
        }

        document.getElementById('kpiTotalBuku').textContent = stateNasabah.length + ' Orang';
        document.getElementById('kpiTotalBukuSub').textContent = `Dari ${agg.bidangArr.length} bidang kantor`;
        document.getElementById('kpiTotalKg').textContent = fmtNum(agg.totalKg, 2) + ' kg';
        document.getElementById('kpiTotalKgSub').textContent = `${agg.jenisArr.length} jenis sampah terpilah`;
        document.getElementById('kpiTotalRp').textContent = fmtRp(agg.totalRp);
        document.getElementById('kpiTotalSetoran').textContent = visibleSetoran.length + ' Catatan';
        document.getElementById('kpiTotalSetoranSub').textContent = `Update terakhir: ${latestDate}`;

        const qSet = (document.getElementById('searchSetoranInput')?.value || '').trim().toLowerCase();
        const fBid = document.getElementById('filterSetoranBidang')?.value || '';
        const filterSel = document.getElementById('filterSetoranBidang');
        if (filterSel) {
            const cur = filterSel.value;
            filterSel.innerHTML = '<option value="">Semua Bidang</option>' +
                agg.bidangArr.map((b) => `<option value="${esc(b.bidang)}">${esc(b.bidang)}</option>`).join('');
            filterSel.value = cur;
        }

        // TAB 1: Render Tabel Transparansi Nama Pegawai Penyetor, Kategori Sampah & Total Berat
        const tbTransp = document.getElementById('tbodyTransparansiPegawai');
        const badgePeg = document.getElementById('badgePegawaiSetorCount');
        if (tbTransp) {
            const pegFiltered = agg.orangArr.filter((o) => {
                const matchBid = !fBid || o.bidang === fBid;
                const catsStr = Object.keys(o.jenis_rincian).join(' ');
                const matchQ = qSet === '' || `${o.no_buku} ${o.nama_pegawai} ${o.bidang} ${catsStr}`.toLowerCase().includes(qSet);
                return matchBid && matchQ;
            });
            if (badgePeg) badgePeg.textContent = pegFiltered.filter((o) => o.transaksi > 0).length;
            tbTransp.innerHTML = pegFiltered.map((o, idx) => {
                const chips = Object.entries(o.jenis_rincian).map(([jn, jk]) =>
                    `<span class="badge bg-info-subtle text-info me-1 mb-1"><i class="bi ${getCatIcon(jn)} me-1"></i>${esc(jn)}: ${fmtNum(jk, 2)} kg</span>`
                ).join('') || '<span class="small text-muted">Belum ada setoran</span>';
                const adminBtns = canManage
                    ? `<button type="button" class="btn btn-sm btn-outline-secondary bs-tbl-btn js-open-edit-nas" data-id="${o.id}" title="Edit pegawai"><i class="bi bi-pencil"></i></button>
                       <button type="button" class="btn btn-sm btn-outline-danger bs-tbl-btn js-del-nas" data-id="${o.id}" data-name="${esc(o.nama_pegawai)}" title="Hapus pegawai"><i class="bi bi-trash"></i></button>`
                    : '';
                return `<tr>
                    <td class="text-center small fw-bold">${idx + 1}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="bs-avatar-circle" style="background:${getAvBg(o.nama_pegawai)};">${esc(getInitials(o.nama_pegawai))}</span>
                            <div>
                                <div class="fw-bold">${esc(o.nama_pegawai)}</div>
                                <div class="small text-muted"><code>${esc(o.no_buku)}</code></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">${esc(o.bidang)}</span>
                        ${o.jabatan ? `<div class="small fw-semibold mt-1">${esc(o.jabatan)}</div>` : ''}
                        ${o.posisi_bidang ? `<div class="small text-muted">Posisi: ${esc(o.posisi_bidang)}</div>` : ''}
                    </td>
                    <td>${chips}</td>
                    <td class="text-center">${o.transaksi}x</td>
                    <td class="text-end fw-bold">${fmtNum(o.berat_kg, 2)} kg</td>
                    <td class="text-end fw-bold text-success">${fmtRp(o.nilai_rp)}</td>
                    <td class="text-center no-print text-nowrap">
                        <div class="d-inline-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-primary bs-tbl-btn js-quick-setor-person" data-name="${esc(o.nama_pegawai)}" data-bidang="${esc(o.bidang)}" title="Setor lagi"><i class="bi bi-plus-lg"></i><span>Setor</span></button>
                            <button type="button" class="btn btn-sm btn-outline-primary bs-tbl-btn js-print-buku" data-id="${o.id}" title="Lihat / Cetak Buku Tabungan"><i class="bi bi-journal-text"></i><span>Buku</span></button>
                            ${adminBtns}
                        </div>
                    </td>
                </tr>`;
            }).join('') || '<tr><td colspan="8" class="text-center text-muted py-3">Belum ada penyetor yang cocok.</td></tr>';
            bindNasabahButtons(tbTransp);
        }

        // Filter pills + Per-Bidang Per-Person list
        const pillsWrap = document.getElementById('bidangFilterPills');
        if (pillsWrap) {
            pillsWrap.innerHTML = `<button type="button" class="btn btn-sm ${activeBidangFilter === 'ALL' ? 'btn-primary' : 'btn-soft-secondary'} py-0 px-2 rounded-pill js-bidang-pill" data-bidang="ALL">Semua (${agg.bidangArr.length})</button>` +
                agg.bidangArr.map((b) => `<button type="button" class="btn btn-sm ${activeBidangFilter === b.bidang ? 'btn-primary' : 'btn-soft-secondary'} py-0 px-2 rounded-pill js-bidang-pill" data-bidang="${esc(b.bidang)}">${esc(b.bidang.replace('Bidang ', ''))} (${b.orang.length})</button>`).join('');
            pillsWrap.querySelectorAll('.js-bidang-pill').forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeBidangFilter = btn.getAttribute('data-bidang') || 'ALL';
                    renderAll();
                });
            });
        }

        const perBidangCont = document.getElementById('perOrangPerBidangContainer');
        if (perBidangCont) {
            const visibleBidangs = activeBidangFilter === 'ALL'
                ? agg.bidangArr
                : agg.bidangArr.filter((b) => b.bidang === activeBidangFilter);

            perBidangCont.innerHTML = visibleBidangs.map((b) => {
                const orangSorted = [...b.orang].sort((x, y) => y.berat_kg - x.berat_kg);
                const rowsHtml = orangSorted.map((o, i) => {
                    const chips = Object.entries(o.jenis_rincian).map(([jn, jk]) =>
                        `<span class="badge bg-info-subtle text-info me-1 mb-1"><i class="bi ${getCatIcon(jn)} me-1"></i>${esc(jn.split(' /')[0])}: ${fmtNum(jk, 2)} kg</span>`
                    ).join('') || '<span class="small text-muted">-</span>';
                    const adminBtns = canManage
                        ? `<button type="button" class="btn btn-sm btn-outline-secondary bs-tbl-btn js-open-edit-nas" data-id="${o.id}" title="Edit pegawai"><i class="bi bi-pencil"></i></button>
                           <button type="button" class="btn btn-sm btn-outline-danger bs-tbl-btn js-del-nas" data-id="${o.id}" data-name="${esc(o.nama_pegawai)}" title="Hapus pegawai"><i class="bi bi-trash"></i></button>`
                        : '';
                    return `<tr>
                        <td class="text-center small fw-bold">${i + 1}</td>
                        <td>
                            <div class="fw-bold small">${esc(o.nama_pegawai)}</div>
                            <div class="small text-muted">${esc(o.jabatan || o.no_buku)}</div>
                            ${o.posisi_bidang ? `<div class="small text-primary">${esc(o.posisi_bidang)}</div>` : ''}
                        </td>
                        <td>${chips}</td>
                        <td class="text-end fw-bold small">${fmtNum(o.berat_kg, 2)} kg</td>
                        <td class="text-end fw-bold text-success small">${fmtRp(o.nilai_rp)}</td>
                        <td class="text-center no-print text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-sm btn-primary bs-tbl-btn js-quick-setor-person" data-name="${esc(o.nama_pegawai)}" data-bidang="${esc(o.bidang)}" title="Setor lagi"><i class="bi bi-plus-lg"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-primary bs-tbl-btn js-print-buku" data-id="${o.id}" title="Buku Tabungan"><i class="bi bi-journal-text"></i></button>
                                ${adminBtns}
                            </div>
                        </td>
                    </tr>`;
                }).join('');

                return `<div class="col-12 col-xl-6">
                    <div class="p-3 rounded-3 border h-100" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--border-soft) !important;">
                            <div>
                                <div class="fw-bold text-primary">${esc(b.bidang)}</div>
                                <div class="small text-muted">${orangSorted.length} Orang &bull; Total <strong>${fmtNum(b.berat_kg, 2)} kg</strong> (${fmtRp(b.nilai_rp)})</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-soft-success py-0 px-2 rounded-pill js-quick-add-bidang no-print" data-bidang="${esc(b.bidang)}">+ Input Bidang Ini</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:30px;">No</th>
                                        <th>Nama Penyetor</th>
                                        <th>Rincian Jenis Sampah</th>
                                        <th class="text-end">Berat</th>
                                        <th class="text-end">Nilai</th>
                                        <th class="text-center no-print">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>${rowsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                </div>`;
            }).join('');

            bindNasabahButtons(perBidangCont);
            perBidangCont.querySelectorAll('.js-quick-add-bidang').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (bsNamaInp) bsNamaInp.value = '';
                    if (bsBidangInp) bsBidangInp.value = btn.getAttribute('data-bidang') || 'Bidang INFRASWIL';
                    openQuickFormAndFocus(bsNamaInp);
                });
            });
        }

        // TAB 3: Buku Catatan Setoran Harian (Nama Penyetor, Kategori Sampah, Berat kg)
        const tbSet = document.getElementById('tbodySetoranBuku');
        const badgeCnt = document.getElementById('badgeSetoranCount');
        if (tbSet) {
            const setFiltered = visibleSetoran.filter((s) => {
                const matchBid = !fBid || (s.nasabah?.bidang || '') === fBid;
                const matchQ = qSet === '' || `${s.no_transaksi} ${s.tanggal_setor} ${s.jenis_sampah} ${s.nasabah?.nama_pegawai || ''} ${s.nasabah?.bidang || ''} ${s.keterangan || ''}`.toLowerCase().includes(qSet);
                return matchBid && matchQ;
            });
            if (badgeCnt) badgeCnt.textContent = setFiltered.length;
            tbSet.innerHTML = setFiltered.map((st, idx) => {
                const isTarik = (st.jenis_transaksi || 'Setor') === 'Tarik';
                const stCls = st.status_buku === 'Disalurkan' ? 'bg-success' : (st.status_buku === 'Tervalidasi' ? 'bg-primary' : 'bg-warning text-dark');
                const accBtn = (!isTarik && st.status_buku === 'Tercatat')
                    ? `<button type="button" class="btn btn-sm btn-success bs-tbl-btn js-acc-set" data-id="${st.id}" data-trx="${esc(st.no_transaksi)}" title="Validasi (ACC) Setoran"><i class="bi bi-check2-circle"></i><span>ACC</span></button>`
                    : '';
                const aks = canManage ? `<td class="text-center no-print text-nowrap">
                    <div class="d-inline-flex align-items-center gap-1">
                        ${accBtn}
                        ${!isTarik ? `<button type="button" class="btn btn-sm btn-outline-primary bs-tbl-btn js-open-edit-set" data-id="${st.id}" title="Edit"><i class="bi bi-pencil"></i></button>` : ''}
                        <button type="button" class="btn btn-sm btn-outline-danger bs-tbl-btn js-del-set" data-id="${st.id}" data-trx="${esc(st.no_transaksi)}" title="Hapus"><i class="bi bi-trash"></i></button>
                    </div>
                </td>` : '';
                return `<tr>
                    <td class="text-center small fw-bold">${idx + 1}</td>
                    <td><div class="fw-semibold">${esc(st.nasabah?.nama_pegawai || '-')}</div><div class="small text-muted">${esc(st.nasabah?.bidang || '')}</div></td>
                    <td><span class="badge ${isTarik ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info'} rounded-pill">${isTarik ? '<i class="bi bi-cash-coin me-1"></i>' : ''}${esc(st.jenis_sampah)}</span></td>
                    <td class="text-end fw-bold">${isTarik ? '-' : fmtNum(st.berat_kg, 2) + ' kg'}</td>
                    <td class="text-end fw-bold ${isTarik ? 'text-danger' : 'text-success'}">${isTarik ? '- ' : ''}${fmtRp(st.nilai_rp)}</td>
                    <td class="text-nowrap"><div class="small fw-semibold">${esc(st.tanggal_setor)}</div><code>${esc(st.no_transaksi)}</code></td>
                    <td class="text-center"><span class="badge ${stCls} rounded-pill">${esc(st.status_buku)}</span></td>
                    <td class="small text-muted">${esc(st.keterangan || '-')}</td>
                    ${aks}
                </tr>`;
            }).join('') || `<tr><td colspan="${canManage ? 9 : 8}" class="text-center text-muted py-3">Belum ada transaksi setoran yang cocok.</td></tr>`;

            tbSet.querySelectorAll('.js-acc-set').forEach((b) => {
                b.addEventListener('click', () => {
                    const id = b.getAttribute('data-id');
                    submitJson(`${baseSetoran}/${id}/validasi`, 'POST');
                });
            });

            tbSet.querySelectorAll('.js-open-edit-set').forEach((b) => {
                b.addEventListener('click', () => {
                    const st = stateSetoran.find((x) => String(x.id) === String(b.getAttribute('data-id')));
                    if (!st) return;
                    const form = document.getElementById('formEditSetoranModal');
                    form.action = `${baseSetoran}/${st.id}`;
                    document.getElementById('editSetTitle').textContent = st.no_transaksi;
                    document.getElementById('editSetTrx').value = st.no_transaksi || '';
                    document.getElementById('editSetTgl').value = st.tanggal_setor || '';
                    document.getElementById('editSetStatus').value = st.status_buku || 'Tervalidasi';
                    document.getElementById('editSetNasabah').value = st.nasabah_id || '';
                    document.getElementById('editSetJenis').value = st.jenis_sampah || '';
                    document.getElementById('editSetBerat').value = st.berat_kg || 0;
                    document.getElementById('editSetHarga').value = st.harga_per_kg || 0;
                    document.getElementById('editSetPetugas').value = st.petugas_pencatat || '';
                    document.getElementById('editSetKet').value = st.keterangan || '';
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditSetoran')).show();
                });
            });
            tbSet.querySelectorAll('.js-del-set').forEach((b) => {
                b.addEventListener('click', () => {
                    const id = b.getAttribute('data-id');
                    const trx = b.getAttribute('data-trx');
                    if (confirm(`Hapus catatan setoran "${trx}"?`)) submitJson(`${baseSetoran}/${id}`, 'DELETE');
                });
            });
        }

        // 2 Charts
        if (window.ApexCharts) {
            if (chartBidangInst) chartBidangInst.destroy();
            chartBidangInst = new ApexCharts(document.getElementById('chartBidangPenyetor'), {
                chart: { type: 'bar', height: 245, toolbar: { show: false }, foreColor: txtColor },
                series: [{ name: 'Berat (kg)', data: agg.bidangArr.map((r) => Number(r.berat_kg.toFixed(2))) }],
                xaxis: { categories: agg.bidangArr.map((r) => r.bidang.replace('Bidang ', '')) },
                plotOptions: { bar: { borderRadius: 6, horizontal: true, barHeight: '58%' } },
                colors: ['#2563eb'],
                grid: { borderColor: gridColor },
                dataLabels: { enabled: true, formatter: (v) => v + ' kg' }
            });
            chartBidangInst.render();

            if (chartJenisInst) chartJenisInst.destroy();
            chartJenisInst = new ApexCharts(document.getElementById('chartJenisSampah'), {
                chart: { type: 'donut', height: 245, foreColor: txtColor },
                labels: agg.jenisArr.map((r) => r.jenis),
                series: agg.jenisArr.map((r) => Number(r.berat_kg.toFixed(2))),
                colors: ['#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6', '#ef4444', '#14b8a6', '#64748b'],
                legend: { position: 'bottom', fontSize: '11px' },
                plotOptions: { pie: { donut: { size: '54%' } } }
            });
            chartJenisInst.render();
        }
    }

    function computeBankSig(nas, set) {
        const nsSig = (nas || []).map((n) => `${n.id}:${n.no_buku}:${n.nama_pegawai}:${n.bidang}:${n.jabatan || ''}`).join('|');
        const stSig = (set || []).map((s) => `${s.id}:${s.status_buku}:${s.nilai_rp}:${s.berat_kg}:${s.jenis_transaksi || 'Setor'}`).join('|');
        return `${nsSig}##${stSig}`;
    }
    let lastBankSig = computeBankSig(stateNasabah, stateSetoran);

    async function refreshLiveBankSampah(isSilentPoll = false) {
        try {
            const res = await fetch(apiUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const json = await res.json();
            if (json && json.status === 'success') {
                const nextNas = json.nasabah || [];
                const nextSet = json.setoran || [];
                const nextSig = computeBankSig(nextNas, nextSet);
                const syncBadge = document.getElementById('bsLiveSyncBadge');
                const hhmmss = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                if (syncBadge) syncBadge.innerHTML = `<i class="bi bi-broadcast me-1"></i>Live ${hhmmss}`;

                if (json.tarif) jenisPrices = json.tarif;
                if (nextSig !== lastBankSig) {
                    lastBankSig = nextSig;
                    stateNasabah = nextNas;
                    stateSetoran = nextSet;
                    syncDatalists();
                    renderAll();
                    if (isSilentPoll) {
                        showLiveAlert('Data Bank Sampah diperbarui otomatis (termasuk kiriman form online).');
                    }
                }
            }
        } catch (_e) {
            // Silent ignore on transient background poll failures
        }
    }

    async function submitJson(url, method, formEl = null) {
        try {
            const fd = formEl ? new FormData(formEl) : new FormData();
            if (method !== 'POST') fd.append('_method', method);
            if (!fd.has('_token')) fd.append('_token', csrfToken);

            const res = await fetch(url, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: fd
            });
            const data = await res.json();
            if (!res.ok) {
                showLiveAlert(data?.message || Object.values(data?.errors || {})[0]?.[0] || 'Gagal menyimpan data.', true);
                return false;
            }
            showLiveAlert(data.message || 'Data tersimpan ke database.');
            await refreshLiveBankSampah();
            return true;
        } catch (_err) {
            showLiveAlert('Koneksi ke server gagal.', true);
            return false;
        }
    }

    document.getElementById('formQuickSetoran')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const ok = await submitJson(this.action, 'POST', this);
        if (ok) {
            if (bsNamaInp) bsNamaInp.value = '';
            const ketEl = this.querySelector('input[name="keterangan"]');
            if (ketEl) ketEl.value = '';
        }
    });

    document.getElementById('formEditNasabahModal')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const ok = await submitJson(this.action, 'PUT', this);
        if (ok) bootstrap.Modal.getInstance(document.getElementById('modalEditNasabah'))?.hide();
    });

    document.getElementById('formEditSetoranModal')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const ok = await submitJson(this.action, 'PUT', this);
        if (ok) bootstrap.Modal.getInstance(document.getElementById('modalEditSetoran'))?.hide();
    });

    document.getElementById('formTarikSaldoModal')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const ok = await submitJson(tarikUrl, 'POST', this);
        if (ok) {
            const nom = document.getElementById('tarikNominalRp');
            if (nom) nom.value = '';
            bootstrap.Modal.getInstance(document.getElementById('modalTarikSaldo'))?.hide();
        }
    });

    document.getElementById('btnPrintBukuSlip')?.addEventListener('click', () => {
        const html = document.getElementById('bukuTabunganPrintArea')?.innerHTML || '';
        const win = window.open('', '_blank', 'width=860,height=640');
        if (!win) {
            window.print();
            return;
        }
        win.document.write(`<!doctype html><html><head><title>Cetak Buku Tabungan Bank Sampah</title><link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}"><style>body{padding:24px;font-family:Arial,sans-serif;color:#111;}@media print{.no-print{display:none!important;}}</style></head><body>${html}<script>window.onload=function(){setTimeout(function(){window.print();},250);};<\/script></body></html>`);
        win.document.close();
    });

    document.getElementById('btnAddTarifRow')?.addEventListener('click', () => {
        const tbTarif = document.getElementById('tbodyTarifEditor');
        if (!tbTarif) return;
        const tr = document.createElement('tr');
        tr.innerHTML = '<td><input type="text" name="jenis_nama[]" class="form-control form-control-sm" placeholder="Nama kategori baru" required></td><td><input type="number" min="0" step="100" name="harga_rp[]" class="form-control form-control-sm" value="2000" required></td><td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 js-del-tarif-row"><i class="bi bi-trash"></i></button></td>';
        tbTarif.appendChild(tr);
    });
    document.getElementById('tbodyTarifEditor')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-del-tarif-row');
        if (btn) btn.closest('tr')?.remove();
    });
    document.getElementById('formTarifSampahModal')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const res = await fetch(tarifUrl, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: new FormData(this)
        });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) {
            showLiveAlert(json?.message || 'Gagal menyimpan tarif harga.', true);
            return;
        }
        if (json.tarif) jenisPrices = json.tarif;
        syncDatalists();
        bootstrap.Modal.getInstance(document.getElementById('modalTarifSampah'))?.hide();
        showLiveAlert(json.message || 'Tarif harga sampah diperbarui.');
    });

    document.getElementById('searchSetoranInput')?.addEventListener('input', renderAll);
    document.getElementById('filterSetoranBidang')?.addEventListener('change', renderAll);
    document.getElementById('filterSetoranBulan')?.addEventListener('change', renderAll);

    // Helper normalisasi & simpan batch (Excel / Online / Tempel)
    function normalizeRawRows(rawRows) {
        return rawRows.map((r) => {
            const pick = (...keys) => {
                for (const k of Object.keys(r)) {
                    const kl = k.toLowerCase().trim();
                    if (keys.some((p) => kl.includes(p))) return r[k];
                }
                return '';
            };
            const tglRaw = String(pick('tanggal', 'tgl', 'date') || '').trim();
            return {
                tanggal_setor: /^\d{4}-\d{2}-\d{2}/.test(tglRaw) ? tglRaw.slice(0, 10) : new Date().toISOString().slice(0, 10),
                nama_pegawai:  String(pick('nama', 'pegawai', 'penyetor') || '').trim(),
                bidang:        String(pick('bidang', 'unit', 'bagian') || 'Bidang INFRASWIL').trim(),
                jabatan:       String(pick('jabatan') || '').trim(),
                posisi_bidang: String(pick('posisi') || '').trim(),
                jenis_sampah:  String(pick('jenis', 'sampah', 'kategori') || 'Sampah Terpilah').trim(),
                berat_kg:      parseFloat(String(pick('berat', 'kg', 'weight') || '0').replace(',', '.')) || 0,
                harga_per_kg:  parseInt(String(pick('harga', 'tarif') || '2800').replace(/[^\d]/g, ''), 10) || 2800,
                nilai_rp:      parseInt(String(pick('nilai', 'total', 'rp') || '0').replace(/[^\d]/g, ''), 10) || 0,
                status_buku:   String(pick('status') || 'Tercatat').trim(),
                keterangan:    String(pick('keterangan', 'catatan', 'notes') || '').trim(),
            };
        }).filter((row) => row.nama_pegawai !== '' && row.berat_kg > 0);
    }

    async function saveBatchRows(normalized, modalId) {
        if (!normalized.length) {
            return showLiveAlert('Tidak ada baris valid (pastikan ada Nama Pegawai dan Berat kg > 0).', true);
        }
        const res = await fetch(@json(route('bank_setoran.import')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ rows: normalized })
        });
        const data = await res.json();
        if (!res.ok) return showLiveAlert(data?.message || 'Gagal mengimpor data.', true);
        if (modalId) bootstrap.Modal.getInstance(document.getElementById(modalId))?.hide();
        showLiveAlert(data.message);
        await refreshLiveBankSampah();
    }

    document.getElementById('btnImportExcelBank')?.addEventListener('click', async () => {
        const file = document.getElementById('inpBatchExcelBank')?.files?.[0];
        if (!file) return showLiveAlert('Pilih file Excel (.xlsx/.xls/.csv) terlebih dahulu.', true);
        if (!window.XLSX) return showLiveAlert('Library Excel sedang dimuat.', true);
        const buf = await file.arrayBuffer();
        const wb = XLSX.read(buf, { type: 'array' });
        const ws = wb.Sheets[wb.SheetNames[0]];
        await saveBatchRows(normalizeRawRows(XLSX.utils.sheet_to_json(ws)), 'modalAmbilExcel');
    });

    document.getElementById('btnSyncGoogleSheet')?.addEventListener('click', async () => {
        const url = document.getElementById('inpGoogleSheetUrl')?.value?.trim() || '';
        if (!url) return showLiveAlert('Masukkan tautan link online terlebih dahulu.', true);
        const res = await fetch(@json(route('bank_setoran.fetch_sheet')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ sheet_url: url })
        });
        const data = await res.json();
        if (!res.ok) return showLiveAlert(data?.message || 'Gagal mengambil data online.', true);
        if (data.format === 'json' && Array.isArray(data.rows)) {
            await saveBatchRows(normalizeRawRows(data.rows), 'modalAmbilOnline');
        } else if (data.csv && window.XLSX) {
            const wb = XLSX.read(data.csv, { type: 'string' });
            const ws = wb.Sheets[wb.SheetNames[0]];
            await saveBatchRows(normalizeRawRows(XLSX.utils.sheet_to_json(ws)), 'modalAmbilOnline');
        }
    });

    document.getElementById('btnSavePasteData')?.addEventListener('click', async () => {
        const txt = document.getElementById('inpPasteTableData')?.value?.trim() || '';
        if (!txt) return showLiveAlert('Tempel data terlebih dahulu.', true);
        const lines = txt.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        const sep = lines[0].includes('\t') ? '\t' : (lines[0].includes(';') ? ';' : ',');
        const firstLow = lines[0].toLowerCase();
        if ((firstLow.includes('nama') || firstLow.includes('pegawai')) && lines.length > 1 && window.XLSX) {
            const wb = XLSX.read(txt, { type: 'string' });
            const ws = wb.Sheets[wb.SheetNames[0]];
            await saveBatchRows(normalizeRawRows(XLSX.utils.sheet_to_json(ws)), 'modalAmbilOnline');
            return;
        }
        const parsed = lines.map((line) => {
            const cols = line.split(line.includes('\t') ? '\t' : (line.includes(';') ? ';' : ',')).map((c) => c.trim());
            const hasDate = /^\d{4}-\d{2}-\d{2}$/.test(cols[0] || '');
            const o = hasDate ? 1 : 0;
            return {
                tanggal_setor: hasDate ? cols[0] : new Date().toISOString().slice(0, 10),
                nama_pegawai:  cols[o] || '',
                bidang:        cols.length >= o + 4 ? (cols[o + 1] || 'Bidang INFRASWIL') : 'Bidang INFRASWIL',
                jenis_sampah:  cols.length >= o + 4 ? (cols[o + 2] || 'Sampah Terpilah') : 'Sampah Terpilah',
                berat_kg:      parseFloat((cols[o + 3] || cols[o + 1] || '0').replace(',', '.')) || 0,
                harga_per_kg:  parseInt((cols[o + 4] || '2800').replace(/[^\d]/g, ''), 10) || 2800,
                nilai_rp:      0,
                status_buku:   'Tercatat',
                keterangan:    cols[o + 5] || 'Data Tempelan',
            };
        }).filter((r) => r.nama_pegawai !== '' && r.berat_kg > 0);
        await saveBatchRows(parsed, 'modalAmbilOnline');
    });

    document.getElementById('btnCopyOnlineLink')?.addEventListener('click', async () => {
        const inp = document.getElementById('inpOnlineFormUrl');
        if (!inp) return;
        try { await navigator.clipboard.writeText(inp.value); showLiveAlert('Link Formulir Online disalin!'); } catch (_) {}
    });

    document.getElementById('btnDownloadTemplateBank')?.addEventListener('click', () => {
        if (!window.XLSX) return;
        const wb = XLSX.utils.book_new();
        const sample = [
            { 'Tanggal Setor': new Date().toISOString().slice(0, 10), 'Nama Pegawai': 'Contoh Si A', 'Bidang': 'Bidang INFRASWIL', 'Jenis Sampah Terpilah': 'Kertas / Kardus / Arsip', 'Berat (kg)': 3.5, 'Harga per kg (Rp)': 2800, 'Keterangan': 'Arsip ruangan' },
            { 'Tanggal Setor': new Date().toISOString().slice(0, 10), 'Nama Pegawai': 'Contoh Si B', 'Bidang': 'Bidang INFRASWIL', 'Jenis Sampah Terpilah': 'Plastik / Botol PET', 'Berat (kg)': 2.0, 'Harga per kg (Rp)': 4000, 'Keterangan': 'Botol kemasan' },
        ];
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(sample), 'Template_Setoran');
        XLSX.writeFile(wb, 'Template_Import_Setoran_Bank_Sampah.xlsx');
    });

    document.getElementById('btnExportBankExcel')?.addEventListener('click', () => {
        if (!window.XLSX) return;
        const agg = computeAggregates();
        const wb = XLSX.utils.book_new();
        const perOrangRows = [];
        agg.bidangArr.forEach((b) => {
            b.orang.forEach((o, i) => {
                const rincian = Object.entries(o.jenis_rincian).map(([jn, jk]) => `${jn}: ${jk.toFixed(2)} kg`).join('; ');
                perOrangRows.push({
                    'Bidang': b.bidang, 'No': i + 1, 'No Buku': o.no_buku, 'Nama Penyetor': o.nama_pegawai,
                    'Jabatan': o.jabatan, 'Posisi di Bidang': o.posisi_bidang,
                    'Rincian Jenis': rincian || '-', 'Total Berat (kg)': Number(o.berat_kg.toFixed(2)), 'Saldo (Rp)': o.nilai_rp
                });
            });
        });
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(perOrangRows), 'Per_Orang_Per_Bidang');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(stateSetoran.map((s) => ({
            'No Transaksi': s.no_transaksi, 'Tanggal': s.tanggal_setor, 'Jenis Transaksi': s.jenis_transaksi || 'Setor', 'Nama': s.nasabah?.nama_pegawai || '',
            'Bidang': s.nasabah?.bidang || '', 'Jenis Sampah': s.jenis_sampah, 'Berat (kg)': s.berat_kg,
            'Nilai (Rp)': s.nilai_rp, 'Status': s.status_buku, 'Keterangan': s.keterangan
        }))), 'Buku_Setoran');
        XLSX.writeFile(wb, 'Bank_Sampah_Internal_BAPPERIDA.xlsx');
    });

    syncDatalists();
    renderAll();

    // Polling real-time ringan setiap 10 detik saat tab aktif (sinkron setoran HP & antar-admin)
    setInterval(() => {
        if (!document.hidden) {
            refreshLiveBankSampah(true);
        }
    }, 10000);
});
</script>
@endpush
