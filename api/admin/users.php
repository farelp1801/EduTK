<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

$admin = require_admin();
$pdo = db();

$method = request_method();

switch ($method) {
    case 'GET':
        handle_get($pdo);
        break;
    case 'POST':
        handle_post($pdo);
        break;
    case 'PUT':
    case 'PATCH':
        handle_patch($pdo);
        break;
    case 'DELETE':
        handle_delete($pdo);
        break;
    default:
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

function handle_get(PDO $pdo): void
{
    $search = isset($_GET['search']) ? clean((string) $_GET['search']) : '';

    $query = "
        SELECT u.id,
               u.username,
               u.role,
               u.created_at,
               COUNT(qa.id) AS attempts
        FROM users u
        LEFT JOIN quiz_attempts qa ON qa.user_id = u.id
    ";

    $conditions = [];
    $params = [];

    if ($search !== '') {
        $conditions[] = '(u.username LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }

    if ($conditions) {
        $query .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $query .= ' GROUP BY u.id ORDER BY u.created_at DESC';

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    $users = array_map(
        fn (array $row): array => [
            'id' => (int) $row['id'],
            'username' => $row['username'],
            'role' => $row['role'],
            'createdAt' => date('c', strtotime($row['created_at'])),
            'attempts' => (int) $row['attempts'],
        ],
        $stmt->fetchAll()
    );

    json_response(['success' => true, 'data' => $users]);
}

function handle_post(PDO $pdo): void
{
    $payload = json_input();
    $username = clean((string) ($payload['username'] ?? ''));
    $password = (string) ($payload['password'] ?? '');
    $role = clean((string) ($payload['role'] ?? 'learner'));

    if ($username === '' || $password === '') {
        json_response(['success' => false, 'message' => 'Username dan password wajib diisi'], 422);
    }

    if (!preg_match('/^[a-zA-Z0-9_]{3,32}$/', $username)) {
        json_response(['success' => false, 'message' => 'Format username tidak valid'], 422);
    }

    if (!in_array($role, ['learner', 'admin'], true)) {
        json_response(['success' => false, 'message' => 'Role tidak valid'], 422);
    }

    if (strlen($password) < 6) {
        json_response(['success' => false, 'message' => 'Password minimal 6 karakter'], 422);
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    if ((int) $stmt->fetchColumn() > 0) {
        json_response(['success' => false, 'message' => 'Username sudah digunakan'], 409);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)');
    $insert->execute([
        'username' => $username,
        'hash' => $hash,
        'role' => $role,
    ]);

    json_response([
        'success' => true,
        'message' => 'Pengguna berhasil dibuat',
        'data' => [
            'id' => (int) $pdo->lastInsertId(),
            'username' => $username,
            'role' => $role,
        ],
    ], 201);
}

function handle_patch(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : 0;

    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID pengguna tidak valid'], 422);
    }

    $fields = [];
    $params = ['id' => $id];

    if (isset($payload['role'])) {
        $role = clean((string) $payload['role']);
        if (!in_array($role, ['learner', 'admin'], true)) {
            json_response(['success' => false, 'message' => 'Role tidak valid'], 422);
        }
        $fields[] = 'role = :role';
        $params['role'] = $role;
    }

    if (isset($payload['password']) && $payload['password'] !== '') {
        $password = (string) $payload['password'];
        if (strlen($password) < 6) {
            json_response(['success' => false, 'message' => 'Password minimal 6 karakter'], 422);
        }
        $fields[] = 'password_hash = :password_hash';
        $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
    }

    if (!$fields) {
        json_response(['success' => false, 'message' => 'Tidak ada perubahan diterapkan'], 422);
    }

    $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    json_response(['success' => true, 'message' => 'Pengguna berhasil diperbarui']);
}

function handle_delete(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);

    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID pengguna tidak valid'], 422);
    }

    if (isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $id) {
        json_response(['success' => false, 'message' => 'Tidak dapat menghapus akun yang sedang digunakan'], 422);
    }

    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);

    json_response(['success' => true, 'message' => 'Pengguna berhasil dihapus']);
}
