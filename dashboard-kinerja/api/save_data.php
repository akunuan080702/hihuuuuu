<?php
/**
 * Save & Import Dashboard Data Endpoint (JSON POST)
 *
 * Accepts either:
 *   - { action: "import_all", satker_id?: 1, data: { ...sections... } }
 *   - { action: "save_section", section: "<name>", satker_id?: 1, tahun?: 2021, data: ... }
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$adminUser = requireAdmin(true);
verifyCsrfToken(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Method harus POST.'], 405);
}

$raw = file_get_contents('php://input');
$body = json_decode($raw ?: '', true);

if (!is_array($body)) {
    jsonResponse(['status' => 'error', 'message' => 'Payload JSON tidak valid.'], 400);
}

/**
 * Convert mixed input (including "1.234,56" or numeric values) into float.
 */
function parseDecimal($value): float
{
    if (is_int($value) || is_float($value)) {
        return (float) $value;
    }
    $str = trim((string) $value);
    if ($str === '') {
        return 0.0;
    }
    // Remove spaces and percent signs
    $str = str_replace([' ', '%'], '', $str);
    // If both dot and comma exist, assume Indonesian format: dot=thousand, comma=decimal
    if (str_contains($str, '.') && str_contains($str, ',')) {
        $str = str_replace('.', '', $str);
        $str = str_replace(',', '.', $str);
    } elseif (str_contains($str, ',')) {
        $str = str_replace(',', '.', $str);
    }
    return is_numeric($str) ? (float) $str : 0.0;
}

/**
 * Convert currency/integer strings (e.g. "34.373.701.000" or "34373701000") into int.
 */
function parseIntegerAmount($value): int
{
    if (is_int($value)) {
        return max(0, $value);
    }
    if (is_float($value)) {
        return max(0, (int) round($value));
    }
    $str = trim((string) $value);
    if ($str === '') {
        return 0;
    }
    $digits = preg_replace('/[^\d]/', '', $str);
    return $digits !== '' ? (int) $digits : 0;
}

/**
 * Convert boolean-like cell ("1", "Ya", "TRUE", "v", true) to 0 or 1.
 */
function parseFlag($value): int
{
    if (is_bool($value)) {
        return $value ? 1 : 0;
    }
    $v = strtolower(trim((string) $value));
    return in_array($v, ['1', 'ya', 'yes', 'true', 'v', 'ok', 'sudah'], true) ? 1 : 0;
}

function saveSatker(PDO $pdo, int $satkerId, array $satker): int
{
    $kode = trim((string) ($satker['kode_satker'] ?? ''));
    $nama = trim((string) ($satker['nama_satker'] ?? ''));
    $kemen = trim((string) ($satker['kementerian'] ?? ''));
    $tahun = max(2000, (int) ($satker['tahun_aktif'] ?? 2021));

    if ($kode === '' || $nama === '') {
        throw new InvalidArgumentException('Kode Satker dan Nama Satker wajib diisi.');
    }

    $stmt = $pdo->prepare(
        'UPDATE satuan_kerja
         SET kode_satker = :kode, nama_satker = :nama, kementerian = :kemen, tahun_aktif = :tahun
         WHERE id = :id'
    );
    $stmt->execute([
        ':kode'  => $kode,
        ':nama'  => $nama,
        ':kemen' => $kemen !== '' ? $kemen : 'PEMERINTAH KABUPATEN JOMBANG',
        ':tahun' => $tahun,
        ':id'    => $satkerId,
    ]);

    return $tahun;
}

function saveSmart(PDO $pdo, int $satkerId, int $tahun, array $smart): void
{
    $skorTotal = parseDecimal($smart['skor_total'] ?? 0);
    $predikat = trim((string) ($smart['predikat'] ?? 'Baik'));
    $indikator = $smart['indikator'] ?? [];

    $pdo->prepare('DELETE FROM nilai_smart WHERE satker_id = :sid AND tahun = :tahun')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun]);

    $pdo->prepare(
        'INSERT INTO nilai_smart (satker_id, tahun, skor_total, predikat) VALUES (:sid, :tahun, :skor, :pred)'
    )->execute([
        ':sid'   => $satkerId,
        ':tahun' => $tahun,
        ':skor'  => $skorTotal,
        ':pred'  => $predikat !== '' ? $predikat : '-',
    ]);

    $pdo->prepare('DELETE FROM smart_indikator WHERE satker_id = :sid AND tahun = :tahun')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun]);

    $defaultColors = ['#7cb5ec', '#434348', '#90ed7d', '#f7a35c', '#8085e9'];
    $ins = $pdo->prepare(
        'INSERT INTO smart_indikator (satker_id, tahun, nama_indikator, nilai, warna, urutan)
         VALUES (:sid, :tahun, :nama, :nilai, :warna, :urutan)'
    );

    $idx = 0;
    foreach ($indikator as $row) {
        $nama = trim((string) ($row['nama_indikator'] ?? ''));
        if ($nama === '') {
            continue;
        }
        $warna = trim((string) ($row['warna'] ?? ''));
        if ($warna === '') {
            $warna = $defaultColors[$idx % count($defaultColors)];
        }
        $ins->execute([
            ':sid'    => $satkerId,
            ':tahun'  => $tahun,
            ':nama'   => $nama,
            ':nilai'  => parseDecimal($row['nilai'] ?? 0),
            ':warna'  => $warna,
            ':urutan' => $idx + 1,
        ]);
        $idx++;
    }
}

function saveIkpa(PDO $pdo, int $satkerId, int $tahun, array $ikpa): void
{
    $bulan = trim((string) ($ikpa['bulan'] ?? 'Desember'));
    if ($bulan === '') {
        $bulan = 'Desember';
    }
    $skorTotal = parseDecimal($ikpa['skor_total'] ?? 0);
    $indikator = $ikpa['indikator'] ?? [];

    $pdo->prepare('DELETE FROM nilai_ikpa WHERE satker_id = :sid AND tahun = :tahun AND bulan = :bulan')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun, ':bulan' => $bulan]);

    $pdo->prepare(
        'INSERT INTO nilai_ikpa (satker_id, tahun, bulan, skor_total) VALUES (:sid, :tahun, :bulan, :skor)'
    )->execute([
        ':sid'   => $satkerId,
        ':tahun' => $tahun,
        ':bulan' => $bulan,
        ':skor'  => $skorTotal,
    ]);

    $pdo->prepare('DELETE FROM ikpa_indikator WHERE satker_id = :sid AND tahun = :tahun AND bulan = :bulan')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun, ':bulan' => $bulan]);

    $ins = $pdo->prepare(
        'INSERT INTO ikpa_indikator (satker_id, tahun, bulan, nama_indikator, nilai, urutan)
         VALUES (:sid, :tahun, :bulan, :nama, :nilai, :urutan)'
    );

    $idx = 0;
    foreach ($indikator as $row) {
        $nama = trim((string) ($row['nama_indikator'] ?? ''));
        if ($nama === '') {
            continue;
        }
        $ins->execute([
            ':sid'    => $satkerId,
            ':tahun'  => $tahun,
            ':bulan'  => $bulan,
            ':nama'   => $nama,
            ':nilai'  => parseDecimal($row['nilai'] ?? 0),
            ':urutan' => $idx + 1,
        ]);
        $idx++;
    }
}

function savePaguTahunan(PDO $pdo, int $satkerId, array $rows): void
{
    $pdo->prepare('DELETE FROM pagu_realisasi_tahunan WHERE satker_id = :sid')
        ->execute([':sid' => $satkerId]);

    $ins = $pdo->prepare(
        'INSERT INTO pagu_realisasi_tahunan (satker_id, tahun, pagu_miliar, realisasi_miliar)
         VALUES (:sid, :tahun, :pagu, :realisasi)'
    );

    foreach ($rows as $row) {
        $tahun = (int) ($row['tahun'] ?? 0);
        if ($tahun < 1990) {
            continue;
        }
        $ins->execute([
            ':sid'       => $satkerId,
            ':tahun'     => $tahun,
            ':pagu'      => parseDecimal($row['pagu_miliar'] ?? 0),
            ':realisasi' => parseDecimal($row['realisasi_miliar'] ?? 0),
        ]);
    }
}

function savePenyerapanBulanan(PDO $pdo, int $satkerId, int $tahun, array $rows): void
{
    $pdo->prepare('DELETE FROM penyerapan_bulanan WHERE satker_id = :sid AND tahun = :tahun')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun]);

    $ins = $pdo->prepare(
        'INSERT INTO penyerapan_bulanan
         (satker_id, tahun, bulan_ke, nama_bulan, rencana_awal_triliun, realisasi_triliun, rencana_revisi_triliun)
         VALUES (:sid, :tahun, :ke, :nama, :awal, :real, :revisi)'
    );

    $idx = 1;
    foreach ($rows as $row) {
        $namaBulan = trim((string) ($row['nama_bulan'] ?? ''));
        if ($namaBulan === '') {
            continue;
        }
        $bulanKe = (int) ($row['bulan_ke'] ?? $idx);
        $ins->execute([
            ':sid'    => $satkerId,
            ':tahun'  => $tahun,
            ':ke'     => $bulanKe,
            ':nama'   => $namaBulan,
            ':awal'   => parseDecimal($row['rencana_awal_triliun'] ?? 0),
            ':real'   => parseDecimal($row['realisasi_triliun'] ?? 0),
            ':revisi' => parseDecimal($row['rencana_revisi_triliun'] ?? 0),
        ]);
        $idx++;
    }
}

function saveVolumeRo(PDO $pdo, int $satkerId, int $tahun, array $volumeRo): void
{
    $pdo->prepare('DELETE FROM volume_ro WHERE satker_id = :sid AND tahun = :tahun')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun]);

    $ket = trim((string) ($volumeRo['keterangan'] ?? ''));
    $pdo->prepare(
        'INSERT INTO volume_ro (satker_id, tahun, persentase, keterangan)
         VALUES (:sid, :tahun, :pct, :ket)'
    )->execute([
        ':sid'   => $satkerId,
        ':tahun' => $tahun,
        ':pct'   => parseDecimal($volumeRo['persentase'] ?? 0),
        ':ket'   => $ket !== '' ? $ket : 'Realisasi Volume RO / Target Volume RO',
    ]);
}

function saveKomposisiAkun(PDO $pdo, int $satkerId, int $tahun, array $rows): void
{
    $pdo->prepare('DELETE FROM komposisi_akun WHERE satker_id = :sid AND tahun = :tahun')
        ->execute([':sid' => $satkerId, ':tahun' => $tahun]);

    $defaultColors = ['#7cb5ec', '#434348', '#90ed7d', '#f7a35c', '#8085e9', '#f15c80'];
    $ins = $pdo->prepare(
        'INSERT INTO komposisi_akun
         (satker_id, tahun, kode_akun, nama_akun, alokasi, realisasi, warna, urutan)
         VALUES (:sid, :tahun, :kode, :nama, :alokasi, :realisasi, :warna, :urutan)'
    );

    $idx = 0;
    foreach ($rows as $row) {
        $nama = trim((string) ($row['nama_akun'] ?? ''));
        $kode = trim((string) ($row['kode_akun'] ?? ''));
        if ($nama === '' && $kode === '') {
            continue;
        }
        if ($kode === '' && preg_match('/^(\d+)/', $nama, $m)) {
            $kode = $m[1];
        }
        if ($nama === '') {
            $nama = $kode;
        }
        $warna = trim((string) ($row['warna'] ?? ''));
        if ($warna === '') {
            $warna = $defaultColors[$idx % count($defaultColors)];
        }
        $ins->execute([
            ':sid'       => $satkerId,
            ':tahun'     => $tahun,
            ':kode'      => $kode,
            ':nama'      => $nama,
            ':alokasi'   => parseIntegerAmount($row['alokasi'] ?? 0),
            ':realisasi' => parseIntegerAmount($row['realisasi'] ?? 0),
            ':warna'     => $warna,
            ':urutan'    => $idx + 1,
        ]);
        $idx++;
    }
}

function savePartisipasi(PDO $pdo, int $tahun, array $rows): void
{
    $pdo->prepare('DELETE FROM partisipasi_satker WHERE tahun = :tahun')
        ->execute([':tahun' => $tahun]);

    $findSatker = $pdo->prepare('SELECT id FROM satuan_kerja WHERE kode_satker = :kode LIMIT 1');
    $createSatker = $pdo->prepare(
        'INSERT INTO satuan_kerja (kode_satker, nama_satker, kementerian, tahun_aktif)
         VALUES (:kode, :nama, :kemen, :tahun)'
    );
    $ins = $pdo->prepare(
        'INSERT INTO partisipasi_satker
         (satker_id, tahun, jan, feb, mar, apr, mei, jun, jul, ags, sep, okt, nov, des)
         VALUES (:sid, :tahun, :jan, :feb, :mar, :apr, :mei, :jun, :jul, :ags, :sep, :okt, :nov, :des)'
    );

    foreach ($rows as $row) {
        $kode = trim((string) ($row['kode_satker'] ?? ''));
        $nama = trim((string) ($row['nama_satker'] ?? ''));
        if ($kode === '') {
            continue;
        }

        $findSatker->execute([':kode' => $kode]);
        $existing = $findSatker->fetch();

        if ($existing) {
            $sid = (int) $existing['id'];
        } else {
            $createSatker->execute([
                ':kode'  => $kode,
                ':nama'  => $nama !== '' ? $nama : $kode,
                ':kemen' => 'PEMERINTAH KABUPATEN JOMBANG',
                ':tahun' => $tahun,
            ]);
            $sid = (int) $pdo->lastInsertId();
        }

        $ins->execute([
            ':sid'   => $sid,
            ':tahun' => $tahun,
            ':jan'   => parseFlag($row['jan'] ?? 0),
            ':feb'   => parseFlag($row['feb'] ?? 0),
            ':mar'   => parseFlag($row['mar'] ?? 0),
            ':apr'   => parseFlag($row['apr'] ?? 0),
            ':mei'   => parseFlag($row['mei'] ?? 0),
            ':jun'   => parseFlag($row['jun'] ?? 0),
            ':jul'   => parseFlag($row['jul'] ?? 0),
            ':ags'   => parseFlag($row['ags'] ?? 0),
            ':sep'   => parseFlag($row['sep'] ?? 0),
            ':okt'   => parseFlag($row['okt'] ?? 0),
            ':nov'   => parseFlag($row['nov'] ?? 0),
            ':des'   => parseFlag($row['des'] ?? 0),
        ]);
    }
}

try {
    $pdo = getDbConnection();

    $primarySatker = $pdo->query('SELECT id, tahun_aktif FROM satuan_kerja ORDER BY id ASC LIMIT 1')->fetch();
    if (!$primarySatker) {
        jsonResponse(['status' => 'error', 'message' => 'Master satuan kerja belum tersedia di database.'], 404);
    }

    $satkerId = (int) ($body['satker_id'] ?? $primarySatker['id']);
    $tahun = (int) ($body['tahun'] ?? $primarySatker['tahun_aktif']);
    $action = (string) ($body['action'] ?? 'save_section');
    $payload = $body['data'] ?? [];

    if (!is_array($payload)) {
        jsonResponse(['status' => 'error', 'message' => 'Format data tidak valid.'], 400);
    }

    $pdo->beginTransaction();

    $satkerKodeStmt = $pdo->prepare('SELECT kode_satker FROM satuan_kerja WHERE id = :id LIMIT 1');
    $satkerKodeStmt->execute([':id' => $satkerId]);
    $satkerKode = (string) ($satkerKodeStmt->fetchColumn() ?: '');

    if ($action === 'create_satker') {
        $kode  = trim((string) ($payload['kode_satker'] ?? ''));
        $nama  = trim((string) ($payload['nama_satker'] ?? ''));
        $kemen = trim((string) ($payload['kementerian'] ?? 'PEMERINTAH KABUPATEN JOMBANG'));
        $tahunBaru = max(2000, (int) ($payload['tahun_aktif'] ?? date('Y')));

        if ($kode === '' || $nama === '') {
            throw new InvalidArgumentException('Kode Satker dan Nama Satker wajib diisi.');
        }

        $dup = $pdo->prepare('SELECT id FROM satuan_kerja WHERE kode_satker = :k LIMIT 1');
        $dup->execute([':k' => $kode]);
        if ($dup->fetch()) {
            throw new InvalidArgumentException("Kode Satker '{$kode}' sudah terdaftar.");
        }

        $insSatker = $pdo->prepare(
            'INSERT INTO satuan_kerja (kode_satker, nama_satker, kementerian, tahun_aktif)
             VALUES (:k, :n, :km, :t)'
        );
        $insSatker->execute([
            ':k'  => $kode,
            ':n'  => $nama,
            ':km' => $kemen !== '' ? $kemen : 'PEMERINTAH KABUPATEN JOMBANG',
            ':t'  => $tahunBaru,
        ]);
        $newId = (int) $pdo->lastInsertId();

        $pdo->prepare('INSERT INTO partisipasi_satker (satker_id, tahun) VALUES (:sid, :t)')
            ->execute([':sid' => $newId, ':t' => $tahunBaru]);

        $pdo->commit();
        recordAuditLog($pdo, $adminUser, 'CREATE', 'satuan_kerja', $kode, $tahunBaru, "Menambah satker {$nama}");

        jsonResponse([
            'status'      => 'success',
            'message'     => "Satker '{$kode} - {$nama}' berhasil ditambahkan.",
            'kode_satker' => $kode,
        ]);
    } elseif ($action === 'delete_satker') {
        $totalSatker = (int) $pdo->query('SELECT COUNT(*) FROM satuan_kerja')->fetchColumn();
        if ($totalSatker <= 1) {
            throw new InvalidArgumentException('Minimal harus tersisa 1 Satuan Kerja di sistem.');
        }

        $pdo->prepare('DELETE FROM satuan_kerja WHERE id = :id')->execute([':id' => $satkerId]);
        $pdo->commit();
        recordAuditLog($pdo, $adminUser, 'DELETE', 'satuan_kerja', $satkerKode, null, "Menghapus satker {$satkerKode}");

        jsonResponse([
            'status'  => 'success',
            'message' => "Satuan Kerja '{$satkerKode}' berhasil dihapus.",
        ]);
    } elseif ($action === 'import_all') {
        $updatedSections = [];

        if (!empty($payload['satker']) && is_array($payload['satker'])) {
            $tahun = saveSatker($pdo, $satkerId, $payload['satker']);
            $updatedSections[] = 'Identitas Satker';
        }
        if (!empty($payload['smart']) && is_array($payload['smart'])) {
            saveSmart($pdo, $satkerId, $tahun, $payload['smart']);
            $updatedSections[] = 'Nilai SMART';
        }
        if (!empty($payload['ikpa']) && is_array($payload['ikpa'])) {
            saveIkpa($pdo, $satkerId, $tahun, $payload['ikpa']);
            $updatedSections[] = 'Nilai IKPA';
        }
        if (isset($payload['pagu_realisasi_tahunan']) && is_array($payload['pagu_realisasi_tahunan'])) {
            savePaguTahunan($pdo, $satkerId, $payload['pagu_realisasi_tahunan']);
            $updatedSections[] = 'Pagu & Realisasi Tahunan';
        }
        if (isset($payload['penyerapan_bulanan']) && is_array($payload['penyerapan_bulanan'])) {
            savePenyerapanBulanan($pdo, $satkerId, $tahun, $payload['penyerapan_bulanan']);
            $updatedSections[] = 'Penyerapan Bulanan';
        }
        if (!empty($payload['volume_ro']) && is_array($payload['volume_ro'])) {
            saveVolumeRo($pdo, $satkerId, $tahun, $payload['volume_ro']);
            $updatedSections[] = 'Volume RO';
        }
        if (isset($payload['komposisi_akun']) && is_array($payload['komposisi_akun'])) {
            saveKomposisiAkun($pdo, $satkerId, $tahun, $payload['komposisi_akun']);
            $updatedSections[] = 'Komposisi Akun';
        }
        if (isset($payload['partisipasi_satker']) && is_array($payload['partisipasi_satker'])) {
            savePartisipasi($pdo, $tahun, $payload['partisipasi_satker']);
            $updatedSections[] = 'Partisipasi Satker';
        }

        if (empty($updatedSections)) {
            throw new InvalidArgumentException('Tidak ada sheet/data yang cocok untuk diimpor.');
        }

        $pdo->commit();
        $summaryText = implode(', ', $updatedSections);
        recordAuditLog($pdo, $adminUser, 'IMPORT', 'excel', $satkerKode, $tahun, "Impor Excel: {$summaryText}");

        jsonResponse([
            'status'  => 'success',
            'message' => 'Berhasil mengimpor: ' . $summaryText . '.',
        ]);
    } elseif ($action === 'save_section') {
        $section = (string) ($body['section'] ?? '');
        switch ($section) {
            case 'satker':
                saveSatker($pdo, $satkerId, $payload);
                break;
            case 'smart':
                saveSmart($pdo, $satkerId, $tahun, $payload);
                break;
            case 'ikpa':
                saveIkpa($pdo, $satkerId, $tahun, $payload);
                break;
            case 'pagu_realisasi_tahunan':
                savePaguTahunan($pdo, $satkerId, $payload);
                break;
            case 'penyerapan_bulanan':
                savePenyerapanBulanan($pdo, $satkerId, $tahun, $payload);
                break;
            case 'volume_ro':
                saveVolumeRo($pdo, $satkerId, $tahun, $payload);
                break;
            case 'komposisi_akun':
                saveKomposisiAkun($pdo, $satkerId, $tahun, $payload);
                break;
            case 'partisipasi_satker':
                savePartisipasi($pdo, $tahun, $payload);
                break;
            default:
                throw new InvalidArgumentException('Section tidak dikenal.');
        }

        $pdo->commit();
        recordAuditLog($pdo, $adminUser, 'SAVE', $section, $satkerKode, $tahun, "Simpan manual bagian {$section}");

        jsonResponse([
            'status'  => 'success',
            'message' => 'Data berhasil disimpan ke database.',
        ]);
    } else {
        throw new InvalidArgumentException('Action tidak valid.');
    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $code = $e instanceof InvalidArgumentException ? 400 : 500;
    jsonResponse([
        'status'  => 'error',
        'message' => $e->getMessage(),
    ], $code);
}
