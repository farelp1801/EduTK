<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_method('GET');
ensure_session();

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$slug = isset($_GET['slug']) ? clean($_GET['slug']) : null;

if (!$id && !$slug) {
    json_response(['success' => false, 'message' => 'Parameter id atau slug diperlukan'], 422);
}

$pdo = db();

if ($id) {
    $stmt = $pdo->prepare(
        'SELECT v.id, v.title, v.slug, v.description, v.embed_url, v.thumbnail_url, v.duration_minutes, c.id AS category_id, c.name AS category_name
         FROM videos v
         INNER JOIN categories c ON c.id = v.category_id
         WHERE v.id = :id
         LIMIT 1'
    );
    $stmt->execute(['id' => $id]);
} else {
    $stmt = $pdo->prepare(
        'SELECT v.id, v.title, v.slug, v.description, v.embed_url, v.thumbnail_url, v.duration_minutes, c.id AS category_id, c.name AS category_name
         FROM videos v
         INNER JOIN categories c ON c.id = v.category_id
         WHERE v.slug = :slug
         LIMIT 1'
    );
    $stmt->execute(['slug' => $slug]);
}

$video = $stmt->fetch();

if (!$video) {
    json_response(['success' => false, 'message' => 'Video tidak ditemukan'], 404);
}

$questionStmt = $pdo->prepare(
    'SELECT id, question_text, question_order
     FROM quiz_questions
     WHERE video_id = :video_id
     ORDER BY question_order ASC, id ASC'
);
$questionStmt->execute(['video_id' => $video['id']]);
$questions = $questionStmt->fetchAll();

$questionIds = array_map(fn ($q) => (int) $q['id'], $questions);
$optionsByQuestion = [];

if ($questionIds) {
    $placeholders = implode(',', array_fill(0, count($questionIds), '?'));
    $optionStmt = $pdo->prepare(
        "SELECT id, question_id, option_text, is_correct
         FROM quiz_options
         WHERE question_id IN ($placeholders)
         ORDER BY question_id ASC, id ASC"
    );
    $optionStmt->execute($questionIds);
    $options = $optionStmt->fetchAll();

    foreach ($options as $option) {
        $optionsByQuestion[(int) $option['question_id']][] = [
            'id' => (int) $option['id'],
            'text' => $option['option_text'],
        ];
    }
}

$quiz = array_map(
    function (array $question) use ($optionsByQuestion): array {
        $qid = (int) $question['id'];
        return [
            'id' => $qid,
            'text' => $question['question_text'],
            'order' => (int) $question['question_order'],
            'options' => $optionsByQuestion[$qid] ?? [],
        ];
    },
    $questions
);

json_response([
    'success' => true,
    'data' => [
        'id' => (int) $video['id'],
        'title' => $video['title'],
        'slug' => $video['slug'],
        'description' => $video['description'],
        'embedUrl' => $video['embed_url'],
        'thumbnailUrl' => $video['thumbnail_url'],
        'durationMinutes' => $video['duration_minutes'] !== null ? (int) $video['duration_minutes'] : null,
        'category' => [
            'id' => (int) $video['category_id'],
            'name' => $video['category_name'],
        ],
        'quiz' => $quiz,
        'totalQuestions' => count($quiz),
    ],
]);

