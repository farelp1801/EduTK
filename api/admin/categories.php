<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_admin();
$pdo = db();

$method = request_method();

switch ($method) {
    case 'GET':
        handle_get_categories($pdo);
        break;
    case 'POST':
        handle_post_category($pdo);
        break;
    case 'PUT':
    case 'PATCH':
        handle_patch_category($pdo);
        break;
    case 'DELETE':
        handle_delete_category($pdo);
        break;
    default:
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

function normalize_slug(string $value): string
{
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $value), '-'));
    return $slug;
}

function handle_get_categories(PDO $pdo): void
{
    $stmt = $pdo->query('SELECT id, name, slug, created_at FROM categories ORDER BY name ASC');
    $categories = array_map(
        fn (array $row): array => [
            'id' => (int) $row['id'],
            'name' => $row['name'],
            'slug' => $row['slug'],
            'createdAt' => date('c', strtotime($row['created_at'])),
        ],
        $stmt->fetchAll()
    );
    json_response(['success' => true, 'data' => $categories]);
}

function handle_post_category(PDO $pdo): void
{
    $payload = json_input();
    $name = clean((string) ($payload['name'] ?? ''));
    $slug = clean((string) ($payload['slug'] ?? ''));

    if ($name === '') {
        json_response(['success' => false, 'message' => 'Nama kategori wajib diisi'], 422);
    }

    if ($slug === '') {
        $slug = normalize_slug($name);
    } else {
        $slug = normalize_slug($slug);
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE slug = :slug');
    $stmt->execute(['slug' => $slug]);
    if ((int) $stmt->fetchColumn() > 0) {
        json_response(['success' => false, 'message' => 'Slug kategori sudah digunakan'], 409);
    }

    $insert = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
    $insert->execute(['name' => $name, 'slug' => $slug]);

    json_response([
        'success' => true,
        'message' => 'Kategori berhasil ditambahkan',
        'data' => [
            'id' => (int) $pdo->lastInsertId(),
            'name' => $name,
            'slug' => $slug,
        ],
    ], 201);
}

function handle_patch_category(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : 0;
    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID kategori tidak valid'], 422);
    }

    $stmt = $pdo->prepare('SELECT id, name, slug FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $category = $stmt->fetch();
    if (!$category) {
        json_response(['success' => false, 'message' => 'Kategori tidak ditemukan'], 404);
    }

    $name = array_key_exists('name', $payload) ? clean((string) $payload['name']) : $category['name'];
    $slug = array_key_exists('slug', $payload) ? clean((string) $payload['slug']) : $category['slug'];

    if ($name === '') {
        json_response(['success' => false, 'message' => 'Nama kategori wajib diisi'], 422);
    }

    if ($slug === '') {
        $slug = normalize_slug($name);
    } else {
        $slug = normalize_slug($slug);
    }

    $existsStmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE slug = :slug AND id <> :id');
    $existsStmt->execute(['slug' => $slug, 'id' => $id]);
    if ((int) $existsStmt->fetchColumn() > 0) {
        json_response(['success' => false, 'message' => 'Slug kategori sudah digunakan'], 409);
    }

    if ($name === $category['name'] && $slug === $category['slug']) {
        json_response(['success' => true, 'message' => 'Tidak ada perubahan yang diterapkan']);
    }

    $update = $pdo->prepare('UPDATE categories SET name = :name, slug = :slug WHERE id = :id');
    $update->execute([
        'name' => $name,
        'slug' => $slug,
        'id' => $id,
    ]);

    json_response(['success' => true, 'message' => 'Kategori berhasil diperbarui']);
}

function handle_delete_category(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);
    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID kategori tidak valid'], 422);
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ((int) $stmt->fetchColumn() === 0) {
        json_response(['success' => false, 'message' => 'Kategori tidak ditemukan'], 404);
    }

    $usageStmt = $pdo->prepare('SELECT COUNT(*) FROM videos WHERE category_id = :id');
    $usageStmt->execute(['id' => $id]);
    if ((int) $usageStmt->fetchColumn() > 0) {
        json_response(['success' => false, 'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh materi'], 409);
    }

    $delete = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $delete->execute(['id' => $id]);

    json_response(['success' => true, 'message' => 'Kategori berhasil dihapus']);
}
