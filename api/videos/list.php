<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_method('GET');
ensure_session();

$categoryId = isset($_GET['categoryId']) ? (int) $_GET['categoryId'] : null;
$search = clean($_GET['search'] ?? '');
$limit = max(1, min(50, (int) ($_GET['limit'] ?? 12)));
$page = max(1, (int) ($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

if ($categoryId) {
    $where[] = 'v.category_id = :categoryId';
    $params['categoryId'] = $categoryId;
}

if ($search !== '') {
    $where[] = '(v.title LIKE :keyword OR v.description LIKE :keyword)';
    $params['keyword'] = '%' . $search . '%';
}

$sql = <<<SQL
    SELECT
        v.id,
        v.title,
        v.slug,
        v.description,
        v.embed_url,
        v.thumbnail_url,
        v.duration_minutes,
        c.id AS category_id,
        c.name AS category_name,
        (
            SELECT COUNT(*)
            FROM quiz_questions qq
            WHERE qq.video_id = v.id
        ) AS question_count
    FROM videos v
    INNER JOIN categories c ON c.id = v.category_id
SQL;

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY v.created_at DESC, v.id DESC LIMIT :limit OFFSET :offset';

$stmt = db()->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
$stmt->execute();

$videos = array_map(
    function (array $row): array {
        return [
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
        ];
    },
    $stmt->fetchAll()
);

json_response([
    'success' => true,
    'data' => $videos,
    'pagination' => [
        'limit' => $limit,
        'page' => $page,
        'count' => count($videos),
        'hasMore' => count($videos) === $limit,
    ],
]);
