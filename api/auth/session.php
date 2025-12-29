<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('GET');

$user = current_user();

if (!$user) {
    json_response(['authenticated' => false]);
}

json_response([
    'authenticated' => true,
    'user' => [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
    ],
]);

