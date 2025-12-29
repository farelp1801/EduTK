<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('POST');

$user = require_auth();
$payload = json_input();

$videoId = isset($payload['videoId']) ? (int) $payload['videoId'] : 0;
$answers = $payload['answers'] ?? [];
$durationSeconds = isset($payload['durationSeconds']) ? max(0, (int) $payload['durationSeconds']) : null;

if ($videoId <= 0 || !is_array($answers) || count($answers) === 0) {
    json_response(['success' => false, 'message' => 'Data kuis tidak lengkap'], 422);
}

$pdo = db();

// Validate video exists
$videoStmt = $pdo->prepare('SELECT id, title FROM videos WHERE id = :id LIMIT 1');
$videoStmt->execute(['id' => $videoId]);
$video = $videoStmt->fetch();

if (!$video) {
    json_response(['success' => false, 'message' => 'Video tidak ditemukan'], 404);
}

// Fetch questions for the video
$questionStmt = $pdo->prepare('SELECT id FROM quiz_questions WHERE video_id = :video_id');
$questionStmt->execute(['video_id' => $videoId]);
$questionIds = array_map(fn ($row) => (int) $row['id'], $questionStmt->fetchAll());

if (count($questionIds) === 0) {
    json_response(['success' => false, 'message' => 'Kuis belum memiliki pertanyaan'], 422);
}

$answerMap = [];
foreach ($answers as $answer) {
    if (!isset($answer['questionId'], $answer['optionId'])) {
        continue;
    }
    $qId = (int) $answer['questionId'];
    $oId = (int) $answer['optionId'];
    if ($qId > 0 && $oId > 0) {
        $answerMap[$qId] = $oId;
    }
}

// Ensure user answered for all questions - optional but we can allow partial
$placeholders = implode(',', array_fill(0, count($questionIds), '?'));

// Fetch correct options
$optionStmt = $pdo->prepare(
    "SELECT question_id, id, is_correct
     FROM quiz_options
     WHERE question_id IN ($placeholders)"
);
$optionStmt->execute($questionIds);
$options = $optionStmt->fetchAll();

$correctOptionMap = [];
foreach ($options as $option) {
    if ((int) $option['is_correct'] === 1) {
        $correctOptionMap[(int) $option['question_id']] = (int) $option['id'];
    }
}

$correct = 0;
$details = [];

foreach ($questionIds as $qid) {
    $selected = $answerMap[$qid] ?? null;
    $correctOption = $correctOptionMap[$qid] ?? null;
    $isCorrect = $selected !== null && $correctOption !== null && $selected === $correctOption;

    if ($isCorrect) {
        $correct++;
    }

    $details[] = [
        'questionId' => $qid,
        'selectedOptionId' => $selected,
        'correctOptionId' => $correctOption,
        'isCorrect' => $isCorrect,
    ];
}

$totalQuestions = count($questionIds);
$score = $totalQuestions > 0 ? round(($correct / $totalQuestions) * 100, 2) : 0.0;

try {
    $pdo->beginTransaction();

    $attemptStmt = $pdo->prepare(
        'INSERT INTO quiz_attempts (user_id, video_id, total_questions, correct_answers, score, duration_seconds, created_at)
         VALUES (:user_id, :video_id, :total, :correct, :score, :duration, NOW())'
    );
    $attemptStmt->execute([
        'user_id' => $user['id'],
        'video_id' => $videoId,
        'total' => $totalQuestions,
        'correct' => $correct,
        'score' => $score,
        'duration' => $durationSeconds,
    ]);

    $attemptId = (int) $pdo->lastInsertId();

    $answerStmt = $pdo->prepare(
        'INSERT INTO quiz_attempt_answers (attempt_id, question_id, selected_option_id, correct_option_id, is_correct)
         VALUES (:attempt_id, :question_id, :selected_option_id, :correct_option_id, :is_correct)'
    );

    foreach ($details as $detail) {
        $answerStmt->execute([
            'attempt_id' => $attemptId,
            'question_id' => $detail['questionId'],
            'selected_option_id' => $detail['selectedOptionId'],
            'correct_option_id' => $detail['correctOptionId'],
            'is_correct' => $detail['isCorrect'] ? 1 : 0,
        ]);
    }

    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    json_response(['success' => false, 'message' => 'Gagal menyimpan hasil kuis', 'error' => $exception->getMessage()], 500);
}

json_response([
    'success' => true,
    'result' => [
        'attemptId' => $attemptId,
        'videoId' => $videoId,
        'score' => $score,
        'correctAnswers' => $correct,
        'totalQuestions' => $totalQuestions,
        'durationSeconds' => $durationSeconds,
        'createdAt' => date('c'),
    ],
    'answers' => $details,
]);
