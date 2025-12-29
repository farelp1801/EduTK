<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('POST');

$payload = json_input();
$username = clean($payload['username'] ?? '');
$password = (string) ($payload['password'] ?? '');

if ($username === '' || $password === '') {
    json_response(['success' => false, 'message' => 'Username dan password wajib diisi'], 422);
}

$stmt = db()->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :username LIMIT 1');
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    json_response(['success' => false, 'message' => 'Kredensial tidak valid'], 401);
}

$_SESSION['user_id'] = (int) $user['id'];

json_response([
    'success' => true,
    'user' => [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
    ],
]);

