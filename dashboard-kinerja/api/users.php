<?php
/**
 * User Management, Password Change & Audit Log API
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/auth.php';

$user = requireAuth(true);
$pdo  = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $isAdmin = ($user['role'] ?? '') === 'admin';
        $users = [];
        $logs  = [];

        if ($isAdmin) {
            $users = $pdo->query(
                'SELECT id, username, nama_lengkap, role, created_at FROM users ORDER BY id ASC'
            )->fetchAll();

            $logs = $pdo->query(
                'SELECT id, username, action, section, satker_kode, tahun, detail, created_at
                 FROM audit_logs
                 ORDER BY id DESC
                 LIMIT 25'
            )->fetchAll();
        }

        jsonResponse([
            'status' => 'success',
            'data'   => [
                'current_user' => $user,
                'users'        => $users,
                'audit_logs'   => $logs,
            ],
        ]);
    } catch (Throwable $e) {
        jsonResponse(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['status' => 'error', 'message' => 'Method tidak diizinkan.'], 405);
}

verifyCsrfToken(true);

$body = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($body)) {
    jsonResponse(['status' => 'error', 'message' => 'Payload JSON tidak valid.'], 400);
}

$action = (string) ($body['action'] ?? '');

try {
    if ($action === 'change_my_password') {
        $oldPass = (string) ($body['old_password'] ?? '');
        $newPass = (string) ($body['new_password'] ?? '');

        if (strlen($newPass) < 6) {
            throw new InvalidArgumentException('Password baru minimal 6 karakter.');
        }

        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $user['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($oldPass, (string) $row['password_hash'])) {
            throw new InvalidArgumentException('Password lama tidak sesuai.');
        }

        $upd = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $upd->execute([
            ':hash' => password_hash($newPass, PASSWORD_DEFAULT),
            ':id'   => $user['id'],
        ]);

        recordAuditLog($pdo, $user, 'UPDATE', 'password', '', null, 'Mengubah password sendiri');
        jsonResponse(['status' => 'success', 'message' => 'Password Anda berhasil diperbarui.']);
    }

    // All actions below require Admin
    requireAdmin(true);

    if ($action === 'create_user') {
        $username = trim((string) ($body['username'] ?? ''));
        $nama     = trim((string) ($body['nama_lengkap'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $role     = ($body['role'] ?? 'viewer') === 'admin' ? 'admin' : 'viewer';

        if (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $username)) {
            throw new InvalidArgumentException('Username harus 3-40 karakter (huruf, angka, titik, garis bawah).');
        }
        if ($nama === '' || strlen($password) < 6) {
            throw new InvalidArgumentException('Nama lengkap wajib diisi dan password minimal 6 karakter.');
        }

        $dup = $pdo->prepare('SELECT id FROM users WHERE username = :u LIMIT 1');
        $dup->execute([':u' => $username]);
        if ($dup->fetch()) {
            throw new InvalidArgumentException('Username sudah digunakan.');
        }

        $ins = $pdo->prepare(
            'INSERT INTO users (username, password_hash, nama_lengkap, role) VALUES (:u, :h, :n, :r)'
        );
        $ins->execute([
            ':u' => $username,
            ':h' => password_hash($password, PASSWORD_DEFAULT),
            ':n' => $nama,
            ':r' => $role,
        ]);

        recordAuditLog($pdo, $user, 'CREATE', 'users', '', null, "Menambah user {$username} ({$role})");
        jsonResponse(['status' => 'success', 'message' => "User '{$username}' berhasil ditambahkan."]);
    }

    if ($action === 'update_user') {
        $targetId = (int) ($body['id'] ?? 0);
        $nama     = trim((string) ($body['nama_lengkap'] ?? ''));
        $role     = ($body['role'] ?? 'viewer') === 'admin' ? 'admin' : 'viewer';
        $password = (string) ($body['password'] ?? '');

        if ($targetId <= 0 || $nama === '') {
            throw new InvalidArgumentException('Data user tidak lengkap.');
        }
        if ($targetId === (int) $user['id'] && $role !== 'admin') {
            throw new InvalidArgumentException('Tidak dapat menurunkan role akun Anda sendiri.');
        }

        if ($password !== '') {
            if (strlen($password) < 6) {
                throw new InvalidArgumentException('Password baru minimal 6 karakter.');
            }
            $upd = $pdo->prepare(
                'UPDATE users SET nama_lengkap = :n, role = :r, password_hash = :h WHERE id = :id'
            );
            $upd->execute([
                ':n'  => $nama,
                ':r'  => $role,
                ':h'  => password_hash($password, PASSWORD_DEFAULT),
                ':id' => $targetId,
            ]);
        } else {
            $upd = $pdo->prepare('UPDATE users SET nama_lengkap = :n, role = :r WHERE id = :id');
            $upd->execute([':n' => $nama, ':r' => $role, ':id' => $targetId]);
        }

        recordAuditLog($pdo, $user, 'UPDATE', 'users', '', null, "Mengubah user ID {$targetId} ({$role})");
        jsonResponse(['status' => 'success', 'message' => 'Data user berhasil diperbarui.']);
    }

    if ($action === 'delete_user') {
        $targetId = (int) ($body['id'] ?? 0);
        if ($targetId <= 0) {
            throw new InvalidArgumentException('ID user tidak valid.');
        }
        if ($targetId === (int) $user['id']) {
            throw new InvalidArgumentException('Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        $del = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $del->execute([':id' => $targetId]);

        recordAuditLog($pdo, $user, 'DELETE', 'users', '', null, "Menghapus user ID {$targetId}");
        jsonResponse(['status' => 'success', 'message' => 'User berhasil dihapus.']);
    }

    throw new InvalidArgumentException('Action tidak dikenal.');
} catch (Throwable $e) {
    $code = $e instanceof InvalidArgumentException ? 400 : 500;
    jsonResponse(['status' => 'error', 'message' => $e->getMessage()], $code);
}
