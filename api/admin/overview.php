<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

$admin = require_admin();

$pdo = db();

$stats = [
    'totalUsers' => 0,
    'totalAdmins' => 0,
    'totalLearners' => 0,
    'totalVideos' => 0,
    'totalCategories' => 0,
    'totalQuestions' => 0,
    'totalAttempts' => 0,
    'totalQuizParticipants' => 0,
    'averageScore' => 0.0,
    'recentAttempts' => [],
];

$userCounts = $pdo->query(
    "SELECT role, COUNT(*) AS total
     FROM users
     GROUP BY role"
)->fetchAll();

$totalUsers = 0;
$totalAdmins = 0;
$totalLearners = 0;
foreach ($userCounts as $row) {
    $totalUsers += (int) $row['total'];
    if ($row['role'] === 'admin') {
        $totalAdmins = (int) $row['total'];
    } else {
        $totalLearners += (int) $row['total'];
    }
}

$stats['totalUsers'] = $totalUsers;
$stats['totalAdmins'] = $totalAdmins;
$stats['totalLearners'] = $totalLearners;

$videoCounts = $pdo->query('SELECT COUNT(*) AS totalVideos FROM videos')->fetch();
$stats['totalVideos'] = (int) ($videoCounts['totalVideos'] ?? 0);

$categoryCounts = $pdo->query('SELECT COUNT(*) AS totalCategories FROM categories')->fetch();
$stats['totalCategories'] = (int) ($categoryCounts['totalCategories'] ?? 0);

$questionCounts = $pdo->query('SELECT COUNT(*) AS totalQuestions FROM quiz_questions')->fetch();
$stats['totalQuestions'] = (int) ($questionCounts['totalQuestions'] ?? 0);

$attemptCounts = $pdo->query('SELECT COUNT(*) AS totalAttempts, COALESCE(AVG(score), 0) AS avgScore FROM quiz_attempts')->fetch();
$stats['totalAttempts'] = (int) ($attemptCounts['totalAttempts'] ?? 0);
$stats['averageScore'] = round((float) ($attemptCounts['avgScore'] ?? 0.0), 2);

$participantCounts = $pdo->query('SELECT COUNT(DISTINCT user_id) AS totalParticipants FROM quiz_attempts')->fetch();
$stats['totalQuizParticipants'] = (int) ($participantCounts['totalParticipants'] ?? 0);

$recentAttemptsStmt = $pdo->query(
    "SELECT qa.id,
            qa.user_id,
            u.username,
            qa.video_id,
            v.title AS video_title,
            qa.score,
            qa.correct_answers,
            qa.total_questions,
            qa.created_at
     FROM quiz_attempts qa
     INNER JOIN users u ON u.id = qa.user_id
     INNER JOIN videos v ON v.id = qa.video_id
     ORDER BY qa.created_at DESC
     LIMIT 10"
);

$stats['recentAttempts'] = array_map(
    fn (array $row): array => [
        'id' => (int) $row['id'],
        'userId' => (int) $row['user_id'],
        'username' => $row['username'],
        'videoId' => (int) $row['video_id'],
        'videoTitle' => $row['video_title'],
        'score' => (float) $row['score'],
        'correctAnswers' => (int) $row['correct_answers'],
        'totalQuestions' => (int) $row['total_questions'],
        'createdAt' => date('c', strtotime($row['created_at'])),
    ],
    $recentAttemptsStmt->fetchAll()
);

$timezone = new DateTimeZone('Asia/Jakarta');
$monthCursor = new DateTimeImmutable('first day of this month', $timezone);
$userGrowthWindow = [];
$earliestMonth = null;
for ($i = 5; $i >= 0; $i--) {
    $target = $monthCursor->sub(new DateInterval("P{$i}M"));
    $key = $target->format('Y-m');
    if ($earliestMonth === null) {
        $earliestMonth = $target;
    }
    $userGrowthWindow[$key] = [
        'label' => $target->format('M Y'),
        'value' => 0,
    ];
}

$userGrowthStmt = $pdo->prepare(
    'SELECT DATE_FORMAT(created_at, "%Y-%m") AS month_key, COUNT(*) AS total
     FROM users
     WHERE created_at >= :startDate
     GROUP BY month_key
     ORDER BY month_key ASC'
);
$userGrowthStmt->execute([
    'startDate' => $earliestMonth?->format('Y-m-01 00:00:00') ?? $monthCursor->format('Y-m-01 00:00:00'),
]);

foreach ($userGrowthStmt->fetchAll() as $row) {
    $key = $row['month_key'];
    if (isset($userGrowthWindow[$key])) {
        $userGrowthWindow[$key]['value'] = (int) $row['total'];
    }
}

$userGrowthSeries = array_values($userGrowthWindow);

$weekCursor = new DateTimeImmutable('monday this week', $timezone);
$weeklyWindow = [];
$earliestWeekStart = null;
for ($i = 5; $i >= 0; $i--) {
    $start = $weekCursor->sub(new DateInterval("P{$i}W"));
    if ($earliestWeekStart === null) {
        $earliestWeekStart = $start;
    }
    $end = $start->add(new DateInterval('P6D'));
    $key = $start->format('oW');
    $weeklyWindow[$key] = [
        'label' => sprintf('%s-%s', $start->format('d M'), $end->format('d M')),
        'value' => 0,
    ];
}

$quizCompletionStmt = $pdo->prepare(
    'SELECT DATE_FORMAT(created_at, "%x%v") AS week_key, COUNT(*) AS total
     FROM quiz_attempts
     WHERE created_at >= :startDate
     GROUP BY week_key
     ORDER BY week_key ASC'
);
$quizCompletionStmt->execute([
    'startDate' => $earliestWeekStart?->format('Y-m-d 00:00:00') ?? $weekCursor->format('Y-m-d 00:00:00'),
]);

foreach ($quizCompletionStmt->fetchAll() as $row) {
    $key = $row['week_key'];
    if (isset($weeklyWindow[$key])) {
        $weeklyWindow[$key]['value'] = (int) $row['total'];
    }
}

$weeklySeries = array_values($weeklyWindow);

$categoryDistributionStmt = $pdo->query(
    'SELECT c.name, COUNT(v.id) AS total
     FROM categories c
     LEFT JOIN videos v ON v.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY total DESC, c.name ASC'
);

$categoryRows = $categoryDistributionStmt->fetchAll();
$categoryLabels = array_column($categoryRows, 'name');
$categoryValues = array_map(static fn ($row) => (int) $row['total'], $categoryRows);

$stats['charts'] = [
    'userGrowth' => [
        'labels' => array_column($userGrowthSeries, 'label'),
        'values' => array_column($userGrowthSeries, 'value'),
    ],
    'quizCompletion' => [
        'labels' => array_column($weeklySeries, 'label'),
        'values' => array_column($weeklySeries, 'value'),
    ],
    'categoryDistribution' => [
        'labels' => $categoryLabels,
        'values' => $categoryValues,
    ],
];

json_response([
    'success' => true,
    'data' => $stats,
    'admin' => [
        'id' => (int) $admin['id'],
        'username' => $admin['username'],
    ],
]);
