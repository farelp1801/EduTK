<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('GET');

$user = require_auth();
$videoId = isset($_GET['videoId']) ? (int) $_GET['videoId'] : null;
$attemptId = isset($_GET['attemptId']) ? (int) $_GET['attemptId'] : null;

$pdo = db();

$params = ['user_id' => $user['id']];

if ($attemptId) {
    $sql = <<<SQL
        SELECT
            qa.id,
            qa.video_id,
            qa.total_questions,
            qa.correct_answers,
            qa.score,
            qa.duration_seconds,
            qa.created_at,
            v.title AS video_title,
            v.slug AS video_slug,
            c.id AS category_id,
            c.name AS category_name
        FROM quiz_attempts qa
        INNER JOIN videos v ON v.id = qa.video_id
        INNER JOIN categories c ON c.id = v.category_id
        WHERE qa.user_id = :user_id AND qa.id = :attempt_id
        LIMIT 1
    SQL;
    $params['attempt_id'] = $attemptId;
} else {
    $sql = <<<SQL
        SELECT
            qa.id,
            qa.video_id,
            qa.total_questions,
            qa.correct_answers,
            qa.score,
            qa.duration_seconds,
            qa.created_at,
            v.title AS video_title,
            v.slug AS video_slug,
            c.id AS category_id,
            c.name AS category_name
        FROM quiz_attempts qa
        INNER JOIN videos v ON v.id = qa.video_id
        INNER JOIN categories c ON c.id = v.category_id
        WHERE qa.user_id = :user_id
    SQL;

    if ($videoId) {
        $sql .= ' AND qa.video_id = :video_id';
        $params['video_id'] = $videoId;
    }

    $sql .= ' ORDER BY qa.created_at DESC LIMIT 1';
}

$attemptStmt = $pdo->prepare($sql);
$attemptStmt->execute($params);
$attempt = $attemptStmt->fetch();

if (!$attempt) {
    json_response(['success' => false, 'message' => 'Belum ada hasil kuis'], 404);
}

$breakdownStmt = $pdo->prepare(
    'SELECT
        q.id AS question_id,
        q.question_text,
        q.question_order,
        qa.is_correct,
        qa.selected_option_id,
        qa.correct_option_id,
        selected.option_text AS selected_option_text,
        correct.option_text AS correct_option_text
     FROM quiz_attempt_answers qa
     INNER JOIN quiz_questions q ON q.id = qa.question_id
     LEFT JOIN quiz_options selected ON selected.id = qa.selected_option_id
     LEFT JOIN quiz_options correct ON correct.id = qa.correct_option_id
     WHERE qa.attempt_id = :attempt_id
     ORDER BY q.question_order ASC, q.id ASC'
);
$breakdownStmt->execute(['attempt_id' => $attempt['id']]);

$breakdown = array_map(
    fn (array $row): array => [
        'questionId' => (int) $row['question_id'],
        'questionText' => $row['question_text'],
        'isCorrect' => (bool) $row['is_correct'],
        'selectedOption' => $row['selected_option_id'] ? [
            'id' => (int) $row['selected_option_id'],
            'text' => $row['selected_option_text'],
        ] : null,
        'correctOption' => $row['correct_option_id'] ? [
            'id' => (int) $row['correct_option_id'],
            'text' => $row['correct_option_text'],
        ] : null,
    ],
    $breakdownStmt->fetchAll()
);

json_response([
    'success' => true,
    'attempt' => [
        'id' => (int) $attempt['id'],
        'videoId' => (int) $attempt['video_id'],
        'totalQuestions' => (int) $attempt['total_questions'],
        'correctAnswers' => (int) $attempt['correct_answers'],
        'score' => (float) $attempt['score'],
        'durationSeconds' => $attempt['duration_seconds'] !== null ? (int) $attempt['duration_seconds'] : null,
        'createdAt' => date('c', strtotime($attempt['created_at'])),
    ],
    'video' => [
        'id' => (int) $attempt['video_id'],
        'title' => $attempt['video_title'],
        'slug' => $attempt['video_slug'],
        'category' => [
            'id' => (int) $attempt['category_id'],
            'name' => $attempt['category_name'],
        ],
    ],
    'breakdown' => $breakdown,
]);
