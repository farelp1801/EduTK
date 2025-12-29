<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('POST');

$payload = json_input();
$username = clean($payload['username'] ?? '');
$password = (string) ($payload['password'] ?? '');
$confirm = (string) ($payload['confirmPassword'] ?? $payload['confirm_password'] ?? '');

if ($username === '' || $password === '' || $confirm === '') {
    json_response(['success' => false, 'message' => 'Semua field wajib diisi'], 422);
}

if (strlen($username) < 3 || strlen($username) > 32 || !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    json_response(['success' => false, 'message' => 'Username harus 3-32 karakter dan hanya huruf, angka, atau underscore'], 422);
}

if ($password !== $confirm) {
    json_response(['success' => false, 'message' => 'Password dan konfirmasi tidak sama'], 422);
}

if (strlen($password) < 6) {
    json_response(['success' => false, 'message' => 'Password minimal 6 karakter'], 422);
}

$pdo = db();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
$stmt->execute(['username' => $username]);

if ($stmt->fetchColumn() > 0) {
    json_response(['success' => false, 'message' => 'Username sudah digunakan'], 409);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (:username, :password_hash, :role)');
$stmt->execute([
    'username' => $username,
    'password_hash' => $hash,
    'role' => 'learner',
]);

$userId = (int) $pdo->lastInsertId();
$_SESSION['user_id'] = $userId;

json_response([
    'success' => true,
    'user' => [
        'id' => $userId,
        'username' => $username,
        'role' => 'learner',
    ],
]);

