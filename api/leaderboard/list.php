<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_method('GET');

$categoryId = isset($_GET['categoryId']) ? (int) $_GET['categoryId'] : null;

$pdo = db();

$where = '';
$params = [];

if ($categoryId) {
    $where = 'WHERE v.category_id = :category_id';
    $params['category_id'] = $categoryId;
}

$sql = <<<SQL
    WITH ranked_attempts AS (
        SELECT
            qa.id,
            qa.user_id,
            qa.video_id,
            qa.total_questions,
            qa.correct_answers,
            qa.score,
            qa.duration_seconds,
            qa.created_at,
            u.username,
            v.category_id,
            ROW_NUMBER() OVER (
                PARTITION BY qa.user_id
                ORDER BY qa.score DESC, qa.correct_answers DESC, qa.duration_seconds ASC, qa.created_at ASC
            ) AS ranking
        FROM quiz_attempts qa
        INNER JOIN users u ON u.id = qa.user_id
        INNER JOIN videos v ON v.id = qa.video_id
        $where
    )
    SELECT
        r.user_id,
        r.username,
        r.score,
        r.correct_answers,
        r.total_questions,
        r.duration_seconds,
        r.created_at,
        c.id AS category_id,
        c.name AS category_name
    FROM ranked_attempts r
    INNER JOIN videos v ON v.id = r.video_id
    INNER JOIN categories c ON c.id = v.category_id
    WHERE r.ranking = 1
    ORDER BY r.score DESC, r.duration_seconds ASC, r.created_at ASC
    LIMIT 10
SQL;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$rows = $stmt->fetchAll();

$leaderboard = array_map(
    fn (array $row, int $index): array => [
        'rank' => $index + 1,
        'userId' => (int) $row['user_id'],
        'username' => $row['username'],
        'score' => (float) $row['score'],
        'correctAnswers' => (int) $row['correct_answers'],
        'totalQuestions' => (int) $row['total_questions'],
        'category' => [
            'id' => (int) $row['category_id'],
            'name' => $row['category_name'],
        ],
        'durationSeconds' => $row['duration_seconds'] !== null ? (int) $row['duration_seconds'] : null,
        'attemptedAt' => date('c', strtotime($row['created_at'])),
    ],
    $rows,
    array_keys($rows)
);

json_response([
    'success' => true,
    'data' => $leaderboard,
]);

