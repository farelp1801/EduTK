<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_admin();
$pdo = db();

$method = request_method();

switch ($method) {
    case 'GET':
        handle_get_videos($pdo);
        break;
    case 'POST':
        handle_post_video($pdo);
        break;
    case 'PUT':
    case 'PATCH':
        handle_patch_video($pdo);
        break;
    case 'DELETE':
        handle_delete_video($pdo);
        break;
    default:
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

function handle_get_videos(PDO $pdo): void
{
    try {
        $stmt = $pdo->query(
            "SELECT v.id,
                    v.title,
                    v.slug,
                    v.description,
                    v.embed_url,
                    v.thumbnail_url,
                    v.duration_minutes,
                    v.created_at,
                    c.id AS category_id,
                    c.name AS category_name,
                    (
                        SELECT COUNT(*)
                        FROM quiz_questions qq
                        WHERE qq.video_id = v.id
                    ) AS question_count
             FROM videos v
             INNER JOIN categories c ON c.id = v.category_id
             ORDER BY v.created_at DESC"
        );
    } catch (\PDOException $exception) {
        json_response(
            [
                'success' => false,
                'message' => 'Gagal memuat daftar materi.',
                'error' => $exception->getCode(),
            ],
            500
        );
    }

    $videos = array_map(
        fn (array $row): array => [
            'id' => (int) $row['id'],
            'title' => $row['title'],
            'slug' => $row['slug'],
            'description' => $row['description'],
            'embedUrl' => $row['embed_url'],
            'thumbnailUrl' => $row['thumbnail_url'],
            'durationMinutes' => $row['duration_minutes'] !== null ? (int) $row['duration_minutes'] : null,
            'category' => [
                'id' => (int) $row['category_id'],
                'name' => $row['category_name'],
            ],
            'questionCount' => (int) $row['question_count'],
            'createdAt' => date('c', strtotime($row['created_at'])),
        ],
        $stmt->fetchAll()
    );

    json_response(['success' => true, 'data' => $videos]);
}

function handle_post_video(PDO $pdo): void
{
    $payload = json_input();

    $categoryId = isset($payload['categoryId']) ? (int) $payload['categoryId'] : 0;
    $title = clean((string) ($payload['title'] ?? ''));
    $slug = clean((string) ($payload['slug'] ?? ''));
    $description = trim((string) ($payload['description'] ?? ''));
    $embedUrl = trim((string) ($payload['embedUrl'] ?? ''));
    $thumbnailUrl = trim((string) ($payload['thumbnailUrl'] ?? ''));
    $duration = isset($payload['durationMinutes']) ? (int) $payload['durationMinutes'] : null;

    if ($categoryId <= 0 || $title === '' || $embedUrl === '') {
        json_response(['success' => false, 'message' => 'Kategori, judul, dan URL embed wajib diisi'], 422);
    }

    if ($slug === '') {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    }

    // Ensure unique slug
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM videos WHERE slug = :slug');
    $stmt->execute(['slug' => $slug]);
    if ((int) $stmt->fetchColumn() > 0) {
        json_response(['success' => false, 'message' => 'Slug video sudah digunakan'], 409);
    }

    try {
        $insert = $pdo->prepare(
            'INSERT INTO videos (category_id, title, slug, description, embed_url, thumbnail_url, duration_minutes)
             VALUES (:category_id, :title, :slug, :description, :embed_url, :thumbnail_url, :duration)'
        );
        $insert->execute([
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'embed_url' => $embedUrl,
            'thumbnail_url' => $thumbnailUrl,
            'duration' => $duration,
        ]);
    } catch (\PDOException $exception) {
        json_response(
            [
                'success' => false,
                'message' => 'Gagal menyimpan materi baru. Pastikan data valid dan tidak melebihi batas.',
                'error' => $exception->getCode(),
            ],
            500
        );
    }

    json_response([
        'success' => true,
        'message' => 'Video berhasil ditambahkan',
        'data' => [
            'id' => (int) $pdo->lastInsertId(),
            'slug' => $slug,
        ],
    ], 201);
}

function handle_patch_video(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : 0;

    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID video tidak valid'], 422);
    }

    $fields = [];
    $params = ['id' => $id];

    if (isset($payload['title'])) {
        $title = clean((string) $payload['title']);
        if ($title === '') {
            json_response(['success' => false, 'message' => 'Judul tidak boleh kosong'], 422);
        }
        $fields[] = 'title = :title';
        $params['title'] = $title;
    }

    if (isset($payload['slug'])) {
        $slug = clean((string) $payload['slug']);
        if ($slug === '') {
            json_response(['success' => false, 'message' => 'Slug tidak boleh kosong'], 422);
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM videos WHERE slug = :slug AND id <> :id');
        $stmt->execute(['slug' => $slug, 'id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            json_response(['success' => false, 'message' => 'Slug video sudah digunakan'], 409);
        }
        $fields[] = 'slug = :slug';
        $params['slug'] = $slug;
    }

    if (isset($payload['categoryId'])) {
        $categoryId = (int) $payload['categoryId'];
        if ($categoryId <= 0) {
            json_response(['success' => false, 'message' => 'Kategori tidak valid'], 422);
        }
        $fields[] = 'category_id = :category_id';
        $params['category_id'] = $categoryId;
    }

    if (isset($payload['description'])) {
        $fields[] = 'description = :description';
        $params['description'] = trim((string) $payload['description']);
    }

    if (isset($payload['embedUrl'])) {
        $embed = trim((string) $payload['embedUrl']);
        if ($embed === '') {
            json_response(['success' => false, 'message' => 'URL embed tidak boleh kosong'], 422);
        }
        $fields[] = 'embed_url = :embed_url';
        $params['embed_url'] = $embed;
    }

    if (isset($payload['thumbnailUrl'])) {
        $fields[] = 'thumbnail_url = :thumbnail_url';
        $params['thumbnail_url'] = trim((string) $payload['thumbnailUrl']);
    }

    if (array_key_exists('durationMinutes', $payload)) {
        $duration = $payload['durationMinutes'];
        if ($duration === null || $duration === '') {
            $fields[] = 'duration_minutes = NULL';
        } else {
            $durationInt = (int) $duration;
            if ($durationInt < 0) {
                json_response(['success' => false, 'message' => 'Durasi tidak valid'], 422);
            }
            $fields[] = 'duration_minutes = :duration';
            $params['duration'] = $durationInt;
        }
    }

    if (!$fields) {
        json_response(['success' => false, 'message' => 'Tidak ada perubahan diterapkan'], 422);
    }

    $sql = 'UPDATE videos SET ' . implode(', ', $fields) . ' WHERE id = :id';
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } catch (\PDOException $exception) {
        json_response(
            [
                'success' => false,
                'message' => 'Gagal memperbarui materi.',
                'error' => $exception->getCode(),
            ],
            500
        );
    }

    json_response(['success' => true, 'message' => 'Video berhasil diperbarui']);
}

function handle_delete_video(PDO $pdo): void
{
    $payload = json_input();
    $id = isset($payload['id']) ? (int) $payload['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);

    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID video tidak valid'], 422);
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM videos WHERE id = :id');
        $stmt->execute(['id' => $id]);
    } catch (PDOException $exception) {
        json_response(
            [
                'success' => false,
                'message' => 'Gagal menghapus materi.',
                'error' => $exception->getCode(),
            ],
            500
        );
    }

    json_response(['success' => true, 'message' => 'Video berhasil dihapus']);
}
