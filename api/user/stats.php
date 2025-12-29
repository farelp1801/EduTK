<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

ensure_session();
require_method('GET');

$user = require_auth();
$pdo = db();

$summaryStmt = $pdo->prepare(
    'SELECT
        COUNT(*) AS attempts,
        COALESCE(AVG(score), 0) AS average_score,
        COALESCE(MAX(score), 0) AS best_score,
        COALESCE(SUM(duration_seconds), 0) AS total_duration
     FROM quiz_attempts
     WHERE user_id = :user_id'
);
$summaryStmt->execute(['user_id' => $user['id']]);
$summary = $summaryStmt->fetch();

$latestStmt = $pdo->prepare(
    'SELECT
        qa.id,
        qa.video_id,
        qa.score,
        qa.correct_answers,
        qa.total_questions,
        qa.duration_seconds,
        qa.created_at,
        v.title AS video_title,
        c.name AS category_name
     FROM quiz_attempts qa
     INNER JOIN videos v ON v.id = qa.video_id
     INNER JOIN categories c ON c.id = v.category_id
     WHERE qa.user_id = :user_id
     ORDER BY qa.created_at DESC
     LIMIT 1'
);
$latestStmt->execute(['user_id' => $user['id']]);
$latest = $latestStmt->fetch();

json_response([
    'success' => true,
    'user' => [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
    ],
    'summary' => [
        'totalAttempts' => (int) $summary['attempts'],
        'averageScore' => round((float) $summary['average_score'], 2),
        'bestScore' => round((float) $summary['best_score'], 2),
        'totalStudyMinutes' => (int) ceil(((int) $summary['total_duration']) / 60),
    ],
    'latest' => $latest ? [
        'attemptId' => (int) $latest['id'],
        'videoId' => (int) $latest['video_id'],
        'score' => (float) $latest['score'],
        'correctAnswers' => (int) $latest['correct_answers'],
        'totalQuestions' => (int) $latest['total_questions'],
        'durationSeconds' => $latest['duration_seconds'] !== null ? (int) $latest['duration_seconds'] : null,
        'attemptedAt' => date('c', strtotime($latest['created_at'])),
        'videoTitle' => $latest['video_title'],
        'categoryName' => $latest['category_name'],
    ] : null,
]);

