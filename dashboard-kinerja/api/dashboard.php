<?php
/**
 * Dashboard Monitoring Anggaran & Kinerja - JSON API Endpoint
 *
 * Query params (optional):
 *   - kode_satker (default: '532101')
 *   - tahun       (default: satker.tahun_aktif or 2021)
 *   - bulan       (default: 'Desember')
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

requireAuth(true);

try {
    $pdo = getDbConnection();

    $satker = false;
    if (isset($_GET['kode_satker']) && trim((string) $_GET['kode_satker']) !== '') {
        $kodeSatker = trim((string) $_GET['kode_satker']);
        $satkerStmt = $pdo->prepare(
            'SELECT id, kode_satker, nama_satker, kementerian, tahun_aktif
             FROM satuan_kerja
             WHERE kode_satker = :kode
             LIMIT 1'
        );
        $satkerStmt->execute([':kode' => $kodeSatker]);
        $satker = $satkerStmt->fetch();
    }

    if (!$satker) {
        $satker = $pdo->query(
            'SELECT id, kode_satker, nama_satker, kementerian, tahun_aktif
             FROM satuan_kerja
             ORDER BY id ASC
             LIMIT 1'
        )->fetch();
    }

    if (!$satker) {
        jsonResponse([
            'status'  => 'error',
            'message' => 'Data satuan kerja tidak ditemukan.',
        ], 404);
    }

    $satkerId = (int) $satker['id'];
    $tahun    = isset($_GET['tahun']) && (int) $_GET['tahun'] > 0
        ? (int) $_GET['tahun']
        : (int) $satker['tahun_aktif'];
    $bulan    = isset($_GET['bulan']) && $_GET['bulan'] !== ''
        ? trim((string) $_GET['bulan'])
        : 'Desember';

    // 1. Nilai SMART
    $smartHeaderStmt = $pdo->prepare(
        'SELECT skor_total, predikat FROM nilai_smart WHERE satker_id = :sid AND tahun = :tahun LIMIT 1'
    );
    $smartHeaderStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $smartHeader = $smartHeaderStmt->fetch() ?: ['skor_total' => 0, 'predikat' => '-'];

    $smartIndikatorStmt = $pdo->prepare(
        'SELECT nama_indikator, nilai, warna
         FROM smart_indikator
         WHERE satker_id = :sid AND tahun = :tahun
         ORDER BY urutan ASC'
    );
    $smartIndikatorStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $smartIndikator = array_map(static fn(array $r): array => [
        'nama_indikator' => $r['nama_indikator'],
        'nilai'          => (float) $r['nilai'],
        'warna'          => $r['warna'],
    ], $smartIndikatorStmt->fetchAll());

    // 2. Nilai IKPA
    $ikpaHeaderStmt = $pdo->prepare(
        'SELECT bulan, skor_total FROM nilai_ikpa WHERE satker_id = :sid AND tahun = :tahun AND bulan = :bulan LIMIT 1'
    );
    $ikpaHeaderStmt->execute([':sid' => $satkerId, ':tahun' => $tahun, ':bulan' => $bulan]);
    $ikpaHeader = $ikpaHeaderStmt->fetch() ?: ['bulan' => $bulan, 'skor_total' => 0];

    $ikpaIndikatorStmt = $pdo->prepare(
        'SELECT nama_indikator, nilai
         FROM ikpa_indikator
         WHERE satker_id = :sid AND tahun = :tahun AND bulan = :bulan
         ORDER BY urutan ASC'
    );
    $ikpaIndikatorStmt->execute([':sid' => $satkerId, ':tahun' => $tahun, ':bulan' => $bulan]);
    $ikpaIndikator = array_map(static fn(array $r): array => [
        'nama_indikator' => $r['nama_indikator'],
        'nilai'          => (float) $r['nilai'],
    ], $ikpaIndikatorStmt->fetchAll());

    // 3. Pagu dan Realisasi Anggaran (Multi-tahun)
    $paguStmt = $pdo->prepare(
        'SELECT tahun, pagu_miliar, realisasi_miliar
         FROM pagu_realisasi_tahunan
         WHERE satker_id = :sid
         ORDER BY tahun ASC'
    );
    $paguStmt->execute([':sid' => $satkerId]);
    $paguTahunan = array_map(static fn(array $r): array => [
        'tahun'            => (int) $r['tahun'],
        'pagu_miliar'      => (float) $r['pagu_miliar'],
        'realisasi_miliar' => (float) $r['realisasi_miliar'],
    ], $paguStmt->fetchAll());

    // 4. Penyerapan Anggaran Bulanan
    $penyerapanStmt = $pdo->prepare(
        'SELECT bulan_ke, nama_bulan, rencana_awal_triliun, realisasi_triliun, rencana_revisi_triliun
         FROM penyerapan_bulanan
         WHERE satker_id = :sid AND tahun = :tahun
         ORDER BY bulan_ke ASC'
    );
    $penyerapanStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $penyerapanBulanan = array_map(static fn(array $r): array => [
        'bulan_ke'               => (int) $r['bulan_ke'],
        'nama_bulan'             => $r['nama_bulan'],
        'rencana_awal_triliun'   => (float) $r['rencana_awal_triliun'],
        'realisasi_triliun'      => (float) $r['realisasi_triliun'],
        'rencana_revisi_triliun' => (float) $r['rencana_revisi_triliun'],
    ], $penyerapanStmt->fetchAll());

    // 5. Persentase Volume RO
    $roStmt = $pdo->prepare(
        'SELECT persentase, keterangan
         FROM volume_ro
         WHERE satker_id = :sid AND tahun = :tahun
         LIMIT 1'
    );
    $roStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $volumeRoRow = $roStmt->fetch();
    $volumeRo = [
        'persentase' => $volumeRoRow ? (float) $volumeRoRow['persentase'] : 0.0,
        'keterangan' => $volumeRoRow ? $volumeRoRow['keterangan'] : 'Realisasi Volume RO / Target Volume RO',
    ];

    // 6. Komposisi Alokasi dan Realisasi Anggaran
    $komposisiStmt = $pdo->prepare(
        'SELECT kode_akun, nama_akun, alokasi, realisasi, warna
         FROM komposisi_akun
         WHERE satker_id = :sid AND tahun = :tahun
         ORDER BY urutan ASC'
    );
    $komposisiStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $komposisiRows = $komposisiStmt->fetchAll();

    $totalAlokasi   = array_sum(array_column($komposisiRows, 'alokasi'));
    $totalRealisasi = array_sum(array_column($komposisiRows, 'realisasi'));

    $komposisi = array_map(static function (array $row) use ($totalAlokasi, $totalRealisasi): array {
        $alokasi   = (float) $row['alokasi'];
        $realisasi = (float) $row['realisasi'];

        $persenSerap = $alokasi > 0 ? round(($realisasi / $alokasi) * 100, 2) : null;
        $porsiAlokasi   = $totalAlokasi > 0 ? round(($alokasi / $totalAlokasi) * 100, 1) : 0.0;
        $porsiRealisasi = $totalRealisasi > 0 ? round(($realisasi / $totalRealisasi) * 100, 1) : 0.0;

        return [
            'kode_akun'       => $row['kode_akun'],
            'nama_akun'       => $row['nama_akun'],
            'alokasi'         => (int) $row['alokasi'],
            'realisasi'       => (int) $row['realisasi'],
            'persentase'      => $persenSerap,
            'porsi_alokasi'   => $porsiAlokasi,
            'porsi_realisasi' => $porsiRealisasi,
            'warna'           => $row['warna'],
        ];
    }, $komposisiRows);

    // 7. Partisipasi Satuan Kerja
    $partisipasiStmt = $pdo->prepare(
        'SELECT sk.kode_satker, sk.nama_satker,
                p.jan, p.feb, p.mar, p.apr, p.mei, p.jun,
                p.jul, p.ags, p.sep, p.okt, p.nov, p.des
         FROM partisipasi_satker p
         INNER JOIN satuan_kerja sk ON sk.id = p.satker_id
         WHERE p.tahun = :tahun
         ORDER BY sk.kode_satker ASC'
    );
    $partisipasiStmt->execute([':tahun' => $tahun]);
    $partisipasi = $partisipasiStmt->fetchAll();

    // 8. Filter options (Satker, Tahun, Bulan IKPA)
    $allSatker = $pdo->query(
        'SELECT id, kode_satker, nama_satker, tahun_aktif FROM satuan_kerja ORDER BY id ASC'
    )->fetchAll();

    $yearsStmt = $pdo->prepare(
        'SELECT DISTINCT tahun FROM (
            SELECT tahun FROM nilai_smart WHERE satker_id = :sid1
            UNION
            SELECT tahun FROM komposisi_akun WHERE satker_id = :sid2
            UNION
            SELECT :tahun_aktif AS tahun
         ) t ORDER BY tahun DESC'
    );
    $yearsStmt->execute([
        ':sid1'        => $satkerId,
        ':sid2'        => $satkerId,
        ':tahun_aktif' => (int) $satker['tahun_aktif'],
    ]);
    $availableYears = array_map(static fn(array $r): int => (int) $r['tahun'], $yearsStmt->fetchAll());

    $monthsStmt = $pdo->prepare(
        'SELECT DISTINCT bulan FROM nilai_ikpa WHERE satker_id = :sid AND tahun = :tahun'
    );
    $monthsStmt->execute([':sid' => $satkerId, ':tahun' => $tahun]);
    $availableMonths = array_column($monthsStmt->fetchAll(), 'bulan');
    if (empty($availableMonths)) {
        $availableMonths = [$bulan];
    }

    $totalPersenSerap = $totalAlokasi > 0 ? round(($totalRealisasi / $totalAlokasi) * 100, 2) : 0.0;

    jsonResponse([
        'status' => 'success',
        'meta'   => [
            'satker'            => $satker,
            'tahun'             => $tahun,
            'bulan'             => $bulan,
            'available_satker'  => $allSatker,
            'available_years'   => $availableYears,
            'available_months'  => $availableMonths,
        ],
        'data'   => [
            'smart' => [
                'skor_total' => (float) $smartHeader['skor_total'],
                'predikat'   => $smartHeader['predikat'],
                'indikator'  => $smartIndikator,
            ],
            'ikpa' => [
                'bulan'      => $ikpaHeader['bulan'],
                'skor_total' => (float) $ikpaHeader['skor_total'],
                'indikator'  => $ikpaIndikator,
            ],
            'pagu_realisasi_tahunan' => $paguTahunan,
            'penyerapan_bulanan'     => $penyerapanBulanan,
            'volume_ro'              => $volumeRo,
            'komposisi_akun'         => $komposisi,
            'komposisi_total'        => [
                'alokasi'    => (int) $totalAlokasi,
                'realisasi'  => (int) $totalRealisasi,
                'persentase' => $totalPersenSerap,
            ],
            'partisipasi_satker'     => $partisipasi,
        ],
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'status'  => 'error',
        'message' => 'Koneksi atau query database gagal: ' . $e->getMessage(),
    ], 500);
}
