<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('assets/img/favicon-infraswil.png') }}?v=20261207e">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=20261207e">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e">
    <title>Formulir Setoran Online - Bank Sampah Internal BAPPERIDA Kab. Jombang</title>

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}?v=20261209" rel="stylesheet">
    <style>
        .online-form-shell {
            min-height: 100vh;
            padding: 32px 16px 48px;
            background:
                radial-gradient(800px circle at 12% 8%, rgba(16, 185, 129, 0.14), transparent 55%),
                radial-gradient(760px circle at 90% 88%, rgba(37, 99, 235, 0.14), transparent 55%),
                var(--bg-body);
        }
        .online-form-card {
            max-width: 720px;
            margin: 0 auto;
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }
        .online-form-hero {
            padding: 20px 24px;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #047857 100%);
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="online-form-shell">
    <div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 720px; margin: 0 auto;">
        <a href="{{ route('bank-sampah') }}" class="btn btn-sm btn-soft-primary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i>Lihat Rekap Bank Sampah
        </a>
        <div class="theme-switcher" role="group" aria-label="Pilih Tema Tampilan">
            <button type="button" class="theme-pill-btn" data-theme-value="light"><i class="bi bi-sun-fill text-warning"></i><span>Terang</span></button>
            <button type="button" class="theme-pill-btn" data-theme-value="dark"><i class="bi bi-moon-stars-fill text-info"></i><span>Malam</span></button>
            <button type="button" class="theme-pill-btn" data-theme-value="amoled"><i class="bi bi-stars" style="color: #22d3ee;"></i><span>AMOLED</span></button>
        </div>
    </div>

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
        $jenisList = $jenisList ?? \App\Http\Controllers\DashboardController::readBankTarif();
        $pegawaiMapPayload = $nasabahList->map(fn ($n) => [
            'no_buku'       => $n->no_buku,
            'nama_pegawai'  => $n->nama_pegawai,
            'bidang'        => $n->bidang,
            'jabatan'       => $n->jabatan,
            'posisi_bidang' => $n->posisi_bidang,
            'nip'           => $n->nip,
            'telepon'       => $n->telepon,
        ])->values();
    @endphp

    <div class="online-form-card">
        <div class="online-form-hero d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" class="js-glow-logo logo-jombang" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="width: 46px; height: 46px; background: rgba(255,255,255,0.14); padding: 4px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.28); display: inline-flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/img/logo-jombang.png') }}" alt="Logo Kab. Jombang" style="width: 100%; height: 100%; object-fit: contain;">
                </button>
                <button type="button" class="js-glow-logo logo-infraswil" aria-pressed="false" title="Klik logo untuk menyalakan cahaya" style="width: 46px; height: 46px; background: rgba(16,185,129,0.2); padding: 4px; border-radius: 12px; border: 1px solid rgba(52,211,153,0.4); display: inline-flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('assets/img/favicon-infraswil-192.png') }}?v=20261207e" alt="Logo Bidang INFRASWIL" style="width: 100%; height: 100%; object-fit: contain;">
                </button>
            </div>
            <div>
                <div class="small text-warning fw-semibold text-uppercase">Bidang INFRASWIL &bull; BAPPERIDA Kabupaten Jombang</div>
                <h1 class="h5 fw-bold mb-0 hero-brand-title">Formulir Setoran Sampah Online Pegawai</h1>
                <div class="small opacity-75">Isi langsung dari HP/Laptop &mdash; otomatis tercatat ke Buku Database Bank Sampah Kantor</div>
            </div>
        </div>

        <div class="p-4">
            @if (session('online_receipt'))
                @php $rc = session('online_receipt'); @endphp
                <div class="alert alert-success rounded-3 mb-3">
                    <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i>Setoran Berhasil Dikirim Online!</div>
                    <div class="small">
                        No. Transaksi: <code>{{ $rc['no_transaksi'] }}</code> &bull;
                        No. Buku: <code>{{ $rc['no_buku'] }}</code><br>
                        Penyetor: <strong>{{ $rc['nama_pegawai'] }}</strong> ({{ $rc['bidang'] }})<br>
                        Sampah: <strong>{{ $rc['jenis_sampah'] }}</strong> &mdash; <strong>{{ number_format((float) $rc['berat_kg'], 2, ',', '.') }} kg</strong>
                        (Estimasi Tabungan: <strong class="text-success">Rp {{ number_format((int) $rc['nilai_rp'], 0, ',', '.') }}</strong>)
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('bank-sampah.online.store') }}" class="row g-3">
                @csrf
                <div class="col-12 col-md-7">
                    <label class="form-label small fw-semibold">Nama Pegawai / Penyetor <span class="text-danger">*</span></label>
                    <input id="pubNamaInput" type="text" name="nama_pegawai" list="listPegawaiPublik" class="form-control" value="{{ old('nama_pegawai') }}" placeholder="Ketik atau pilih nama pegawai BAPPERIDA..." required>
                    <datalist id="listPegawaiPublik">
                        @foreach ($nasabahList as $ns)
                            <option value="{{ $ns->nama_pegawai }}">{{ $ns->bidang }}{{ $ns->jabatan ? ' - ' . $ns->jabatan : '' }}</option>
                        @endforeach
                    </datalist>
                    <div id="pubPegawaiMatchBadge" class="small text-success fw-semibold mt-1 d-none"></div>
                </div>

                <div class="col-12 col-md-5">
                    <label class="form-label small fw-semibold">Bidang / Unit Kerja <span class="text-danger">*</span></label>
                    <input id="pubBidangInput" type="text" name="bidang" list="listBidangPublik" class="form-control" value="{{ old('bidang', 'Bidang INFRASWIL') }}" placeholder="Pilih atau ketik bidang" required>
                    <datalist id="listBidangPublik">
                        @foreach ($bidangList as $bd)
                            <option value="{{ $bd }}">
                        @endforeach
                    </datalist>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small">Jabatan (Opsional)</label>
                    <input id="pubJabatanInput" type="text" name="jabatan" class="form-control form-control-sm" value="{{ old('jabatan') }}" placeholder="Otomatis terisi untuk pegawai terdaftar">
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small">Posisi di Bidang (Opsional)</label>
                    <input id="pubPosisiInput" type="text" name="posisi_bidang" class="form-control form-control-sm" value="{{ old('posisi_bidang') }}" placeholder="Otomatis terisi untuk pegawai terdaftar">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small">NIP / Status (Opsional)</label>
                    <input id="pubNipInput" type="text" name="nip" class="form-control form-control-sm" value="{{ old('nip') }}" placeholder="198xxxxxxx / Non-ASN">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small">No. HP / WhatsApp (Opsional)</label>
                    <input id="pubTeleponInput" type="text" name="telepon" class="form-control form-control-sm" value="{{ old('telepon') }}" placeholder="08xx...">
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Setor <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_setor" class="form-control form-control-sm" value="{{ old('tanggal_setor', date('Y-m-d')) }}" required>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Jenis Sampah Terpilah (Pilih Cepat atau Ketik Manual) <span class="text-danger">*</span></label>
                    <input id="pubJenisInput" type="text" name="jenis_sampah" list="listJenisPublik" class="form-control" value="{{ old('jenis_sampah', 'Kertas / Kardus / Arsip') }}" required>
                    <datalist id="listJenisPublik">
                        @foreach ($jenisList as $jName => $jHarga)
                            <option value="{{ $jName }}">
                        @endforeach
                    </datalist>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        @foreach ($jenisList as $jName => $jHarga)
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill js-pub-jenis" data-jenis="{{ $jName }}" data-harga="{{ $jHarga }}">
                                {{ explode(' /', $jName)[0] }} (Rp {{ number_format($jHarga, 0, ',', '.') }}/kg)
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label small fw-semibold">Berat Sampah (kg) <span class="text-danger">*</span></label>
                    <input id="pubBeratInput" type="number" step="0.01" min="0.01" name="berat_kg" class="form-control" value="{{ old('berat_kg', '2.00') }}" required>
                </div>

                <div class="col-6 col-md-4">
                    <label class="form-label small fw-semibold">Harga Satuan (Rp/kg)</label>
                    <input id="pubHargaInput" type="number" min="0" name="harga_per_kg" class="form-control" value="{{ old('harga_per_kg', '2800') }}" required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small">Estimasi Tabungan</label>
                    <div id="pubNilaiPreview" class="form-control bg-body-secondary fw-bold text-success">Rp 5.600</div>
                </div>

                <div class="col-12">
                    <label class="form-label small">Keterangan / Asal Ruangan</label>
                    <input type="text" name="keterangan" class="form-control form-control-sm" value="{{ old('keterangan') }}" placeholder="Contoh: Botol minum rapat ruang INFRASWIL / Arsip lama...">
                </div>

                <div class="col-12 d-grid mt-2">
                    <button type="submit" class="btn-primary-luxury justify-content-center py-2">
                        <i class="bi bi-send-check-fill"></i><span>Kirim Setoran Sampah Online</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transparansi Data Pegawai Penyetor (Read-Only, Tanpa NIP/Kontak) -->
    <div class="online-form-card mt-3">
        <div class="p-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-eye-fill text-primary me-1"></i>Transparansi Data Pegawai yang Sudah Setor Sampah</h2>
                <span class="badge bg-success-subtle text-success rounded-pill">{{ $nasabahList->filter(fn ($n) => $n->setoran->count() > 0)->count() }} Penyetor</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:36px;">No</th>
                            <th>Nama Pegawai</th>
                            <th>Bidang, Jabatan &amp; Posisi</th>
                            <th>Kategori Sampah Apa Saja</th>
                            <th class="text-end">Total Berat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $noUrut = 0; @endphp
                        @foreach ($nasabahList->sortByDesc(fn ($n) => $n->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik')->sum('berat_kg')) as $ns)
                            @php $nsSetorOnly = $ns->setoran->filter(fn ($s) => ($s->jenis_transaksi ?? 'Setor') !== 'Tarik'); @endphp
                            @if ($nsSetorOnly->count() > 0)
                                @php
                                    $noUrut++;
                                    $byCat = $nsSetorOnly->groupBy('jenis_sampah')->map(fn ($g) => (float) $g->sum('berat_kg'));
                                @endphp
                                <tr>
                                    <td class="text-center small fw-bold">{{ $noUrut }}</td>
                                    <td class="small fw-semibold">{{ $ns->nama_pegawai }}</td>
                                    <td class="small">
                                        <span class="badge bg-primary-subtle text-primary">{{ $ns->bidang }}</span>
                                        @if ($ns->jabatan) <div class="fw-semibold mt-1">{{ $ns->jabatan }}</div> @endif
                                        @if ($ns->posisi_bidang) <div class="text-muted">Posisi: {{ $ns->posisi_bidang }}</div> @endif
                                    </td>
                                    <td>
                                        @foreach ($byCat as $catName => $catKg)
                                            <span class="badge bg-info-subtle text-info me-1 mb-1">{{ $catName }}: {{ number_format($catKg, 2, ',', '.') }} kg</span>
                                        @endforeach
                                    </td>
                                    <td class="text-end fw-bold small text-success">{{ number_format((float) $nsSetorOnly->sum('berat_kg'), 2, ',', '.') }} kg</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/theme.js') }}?v=20261208"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pegawaiList = @json($pegawaiMapPayload);
    const namaInp    = document.getElementById('pubNamaInput');
    const bidangInp  = document.getElementById('pubBidangInput');
    const jabatanInp = document.getElementById('pubJabatanInput');
    const posisiInp  = document.getElementById('pubPosisiInput');
    const nipInp     = document.getElementById('pubNipInput');
    const telpInp    = document.getElementById('pubTeleponInput');
    const matchBadge = document.getElementById('pubPegawaiMatchBadge');

    const jenisInp = document.getElementById('pubJenisInput');
    const beratInp = document.getElementById('pubBeratInput');
    const hargaInp = document.getElementById('pubHargaInput');
    const prevEl   = document.getElementById('pubNilaiPreview');

    function syncPegawaiAutoFill() {
        const q = (namaInp?.value || '').trim().toLowerCase();
        const hit = q ? pegawaiList.find((p) => (p.nama_pegawai || '').trim().toLowerCase() === q) : null;
        if (hit) {
            if (bidangInp && hit.bidang) bidangInp.value = hit.bidang;
            if (jabatanInp) jabatanInp.value = hit.jabatan || '';
            if (posisiInp) posisiInp.value = hit.posisi_bidang || '';
            if (nipInp && hit.nip) nipInp.value = hit.nip;
            if (telpInp && hit.telepon) telpInp.value = hit.telepon;
            if (matchBadge) {
                matchBadge.innerHTML = `<i class="bi bi-person-check-fill me-1"></i>Pegawai terdaftar: <code>${hit.no_buku}</code> (${hit.bidang})`;
                matchBadge.classList.remove('d-none');
            }
        } else if (matchBadge) {
            matchBadge.classList.add('d-none');
        }
    }
    namaInp?.addEventListener('input', syncPegawaiAutoFill);
    namaInp?.addEventListener('change', syncPegawaiAutoFill);

    function syncPreview() {
        const b = parseFloat(beratInp?.value || '0') || 0;
        const h = parseInt(hargaInp?.value || '0', 10) || 0;
        if (prevEl) prevEl.textContent = 'Rp ' + Math.round(b * h).toLocaleString('id-ID');
    }

    document.querySelectorAll('.js-pub-jenis').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (jenisInp) jenisInp.value = btn.getAttribute('data-jenis') || '';
            if (hargaInp) hargaInp.value = btn.getAttribute('data-harga') || '0';
            syncPreview();
        });
    });
    beratInp?.addEventListener('input', syncPreview);
    hargaInp?.addEventListener('input', syncPreview);
    syncPreview();
});
</script>
</body>
</html>
