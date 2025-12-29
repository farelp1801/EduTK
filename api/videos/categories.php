<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_method('GET');

$stmt = db()->query('SELECT id, name, slug FROM categories ORDER BY name ASC');

$categories = array_map(
    fn (array $row): array => [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'slug' => $row['slug'],
    ],
    $stmt->fetchAll()
);

json_response([
    'success' => true,
    'data' => $categories,
]);

