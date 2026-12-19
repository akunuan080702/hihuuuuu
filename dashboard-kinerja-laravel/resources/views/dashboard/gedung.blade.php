@extends('layouts.app', [
    'activePage'  => 'gedung',
    'breadcrumb'  => 'Gedung BAPPERIDA',
    'heading'     => 'GEDUNG KANTOR BAPPERIDA KAB. JOMBANG',
    'subtitle'    => 'Profil Gedung Kantor Utama (d/h BAPPEDA) — Jl. KH. Wahid Hasyim No. 141, Kepanjen, Jombang',
    'showFilters' => false,
])

@section('content')
@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
    $pg = $profilGedung ?? \App\Http\Controllers\DashboardController::readProfilGedung();
@endphp
<section class="row g-3">
    <div class="col-12">
        <div class="dash-card building-showcase-card">
            <div class="dash-card-header flex-wrap gap-2">
                <span class="fw-semibold small"><i class="bi bi-building-check text-warning me-1"></i>Gedung Kantor BAPPERIDA Kab. Jombang</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="header-period">Kantor Utama</span>
                    @if ($isAdmin)
                        <button type="button" class="btn btn-sm btn-soft-primary no-print py-0 px-2" data-bs-toggle="modal" data-bs-target="#editProfilGedungModal">
                            <i class="bi bi-pencil-square me-1"></i>Edit Profil
                        </button>
                    @endif
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-soft-secondary no-print py-0 px-2">
                        <i class="bi bi-printer-fill"></i><span>PDF</span>
                    </button>
                </div>
            </div>
            <div class="row g-0 align-items-stretch">
                <div class="col-12 col-lg-6">
                    <div class="building-photo-wrap" style="min-height: 360px;" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#buildingPhotoModal" title="Klik untuk memperbesar foto gedung">
                        <img src="{{ asset('assets/img/gedung-bapperida-jombang.jpg') }}?v=20261217b" alt="Foto Gedung Kantor BAPPERIDA Kabupaten Jombang" class="building-photo-img">
                        <div class="building-photo-overlay">
                            <span class="badge rounded-pill bg-dark bg-opacity-75 text-white border border-light border-opacity-25">
                                <i class="bi bi-building-check text-warning me-1"></i>Foto Gedung Resmi &bull; Klik Perbesar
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
                            {{ $pg['nama_lembaga'] }}
                        </h2>
                        <p class="mb-4" style="color: var(--text-secondary);">
                            {{ $pg['deskripsi'] }}
                        </p>
                        <div class="d-flex flex-column gap-2 small">
                            <div class="building-info-chip"><i class="bi bi-geo-alt-fill text-danger"></i><span>{{ $pg['alamat'] }}</span></div>
                            <div class="building-info-chip"><i class="bi bi-telephone-fill text-success"></i><span>Telepon: {{ $pg['telepon'] }}</span></div>
                            <div class="building-info-chip"><i class="bi bi-envelope-fill text-info"></i><span>Pos-el: {{ $pg['email'] }}</span></div>
                            <div class="building-info-chip"><i class="bi bi-globe text-primary"></i><span>Laman Resmi: {{ $pg['website'] }}</span></div>
                        </div>
                        <div class="mt-3 no-print">
                            <a href="{{ route('profil-infraswil') }}" class="btn btn-sm btn-soft-primary rounded-pill px-3">
                                <i class="bi bi-compass-fill me-1"></i>Lihat Cerita &amp; Profil Animasi Bidang INFRASWIL &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Profil Struktur Bidang INFRASWIL -->
<section class="row g-3 mt-1">
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="fw-semibold small"><i class="bi bi-diagram-3-fill text-primary me-1"></i>Struktur Organisasi Bidang INFRASWIL — BAPPERIDA Kabupaten Jombang</span>
                <span class="header-period">Bidang Teknis</span>
            </div>
            <div class="dash-card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                            <div class="badge bg-primary-subtle text-primary mb-2">Kepala Bidang INFRASWIL</div>
                            <h3 class="h6 fw-bold mb-1">{{ $pg['kabid_nama'] }}</h3>
                            <p class="small text-muted mb-0">{{ $pg['kabid_tugas'] }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                            <div class="badge bg-info-subtle text-info mb-2">Unit 351702 &bull; Subbidang</div>
                            <h3 class="h6 fw-bold mb-1">{{ $pg['subbid1_judul'] }}</h3>
                            <p class="small text-muted mb-0">{{ $pg['subbid1_ket'] }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 rounded-3 border h-100" style="background: var(--bg-surface-alt); border-color: var(--border-color) !important;">
                            <div class="badge bg-success-subtle text-success mb-2">Unit 351703 &bull; Subbidang</div>
                            <h3 class="h6 fw-bold mb-1">{{ $pg['subbid2_judul'] }}</h3>
                            <p class="small text-muted mb-0">{{ $pg['subbid2_ket'] }}</p>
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
                <img src="{{ asset('assets/img/gedung-bapperida-jombang.jpg') }}?v=20261217b" alt="Foto Gedung Kantor BAPPERIDA Kabupaten Jombang" class="w-100 d-block" style="max-height: 75vh; object-fit: cover;">
            </div>
            <div class="modal-footer justify-content-between py-2 px-3 small" style="border-top-color: var(--border-soft); color: var(--text-muted);">
                <span><i class="bi bi-geo-alt-fill text-danger me-1"></i>Jl. KH. Wahid Hasyim No. 141, Kepanjen, Kabupaten Jombang</span>
                <button type="button" class="btn btn-sm btn-soft-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@if ($isAdmin)
<div class="modal fade no-print" id="editProfilGedungModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="{{ route('crud.gedung_profil.save') }}" class="modal-content" style="background:var(--bg-surface); color:var(--text-main);">
            @csrf
            <input type="hidden" name="redirect_to" value="gedung">
            <div class="modal-header">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-building-gear text-primary me-1"></i>Edit Profil Gedung &amp; Bidang INFRASWIL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-12"><label class="form-label small fw-semibold">Nama Lembaga</label><input type="text" name="nama_lembaga" class="form-control form-control-sm" value="{{ $pg['nama_lembaga'] }}" required></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Deskripsi Kantor</label><textarea name="deskripsi" rows="2" class="form-control form-control-sm" required>{{ $pg['deskripsi'] }}</textarea></div>
                    <div class="col-12"><label class="form-label small fw-semibold">Alamat Lengkap</label><input type="text" name="alamat" class="form-control form-control-sm" value="{{ $pg['alamat'] }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Telepon</label><input type="text" name="telepon" class="form-control form-control-sm" value="{{ $pg['telepon'] }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Pos-el</label><input type="text" name="email" class="form-control form-control-sm" value="{{ $pg['email'] }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Website Resmi</label><input type="text" name="website" class="form-control form-control-sm" value="{{ $pg['website'] }}" required></div>
                    <div class="col-md-5"><label class="form-label small fw-semibold">Nama Kepala Bidang INFRASWIL</label><input type="text" name="kabid_nama" class="form-control form-control-sm" value="{{ $pg['kabid_nama'] }}" required></div>
                    <div class="col-md-7"><label class="form-label small fw-semibold">Tugas Kepala Bidang</label><input type="text" name="kabid_tugas" class="form-control form-control-sm" value="{{ $pg['kabid_tugas'] }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Judul Subbidang 1</label><input type="text" name="subbid1_judul" class="form-control form-control-sm" value="{{ $pg['subbid1_judul'] }}" required></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Uraian Subbidang 1</label><input type="text" name="subbid1_ket" class="form-control form-control-sm" value="{{ $pg['subbid1_ket'] }}" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Judul Subbidang 2</label><input type="text" name="subbid2_judul" class="form-control form-control-sm" value="{{ $pg['subbid2_judul'] }}" required></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Uraian Subbidang 2</label><input type="text" name="subbid2_ket" class="form-control form-control-sm" value="{{ $pg['subbid2_ket'] }}" required></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-primary-luxury"><i class="bi bi-save"></i><span>Simpan Profil</span></button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
