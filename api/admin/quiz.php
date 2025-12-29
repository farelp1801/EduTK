<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_admin();
$pdo = db();

$method = request_method();

switch ($method) {
    case 'GET':
        quiz_get($pdo);
        break;
    case 'POST':
        quiz_post($pdo);
        break;
    case 'PUT':
    case 'PATCH':
        quiz_patch($pdo);
        break;
    case 'DELETE':
        quiz_delete($pdo);
        break;
    default:
        json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

function quiz_get(PDO $pdo): void
{
    $videoId = isset($_GET['videoId']) ? (int) $_GET['videoId'] : 0;
    if ($videoId <= 0) {
        json_response(['success' => false, 'message' => 'Video ID tidak valid'], 422);
    }

    $videoStmt = $pdo->prepare('SELECT id, title FROM videos WHERE id = :id');
    $videoStmt->execute(['id' => $videoId]);
    $video = $videoStmt->fetch();
    if (!$video) {
        json_response(['success' => false, 'message' => 'Video tidak ditemukan'], 404);
    }

    $questionsStmt = $pdo->prepare(
        'SELECT id, question_text, question_order
         FROM quiz_questions
         WHERE video_id = :video_id
         ORDER BY question_order ASC, id ASC'
    );
    $questionsStmt->execute(['video_id' => $videoId]);
    $questions = $questionsStmt->fetchAll();

    $questionIds = array_map(fn ($row) => (int) $row['id'], $questions);
    $options = [];
    if ($questionIds) {
        $placeholder = implode(',', array_fill(0, count($questionIds), '?'));
        $optionsStmt = $pdo->prepare(
            "SELECT id, question_id, option_text, is_correct
             FROM quiz_options
             WHERE question_id IN ($placeholder)
             ORDER BY question_id ASC, id ASC"
        );
        $optionsStmt->execute($questionIds);
        foreach ($optionsStmt->fetchAll() as $option) {
            $qid = (int) $option['question_id'];
            $options[$qid][] = [
                'id' => (int) $option['id'],
                'text' => $option['option_text'],
                'isCorrect' => (bool) $option['is_correct'],
            ];
        }
    }

    $response = array_map(
        fn (array $row): array => [
            'id' => (int) $row['id'],
            'questionText' => $row['question_text'],
            'order' => (int) $row['question_order'],
            'options' => $options[(int) $row['id']] ?? [],
        ],
        $questions
    );

    json_response(['success' => true, 'data' => $response]);
}

function quiz_post(PDO $pdo): void
{
    $payload = json_input();
    $videoId = isset($payload['videoId']) ? (int) $payload['videoId'] : 0;
    $questionText = trim((string) ($payload['questionText'] ?? ''));
    $options = $payload['options'] ?? [];
    $order = isset($payload['order']) ? (int) $payload['order'] : null;

    if ($videoId <= 0 || $questionText === '') {
        json_response(['success' => false, 'message' => 'Video dan pertanyaan wajib diisi'], 422);
    }

    if (!is_array($options) || count($options) < 2) {
        json_response(['success' => false, 'message' => 'Minimal dua opsi jawaban'], 422);
    }

    $correctCount = 0;
    foreach ($options as $opt) {
        if (!isset($opt['text'])) {
            json_response(['success' => false, 'message' => 'Teks opsi wajib diisi'], 422);
        }
        if (!empty($opt['isCorrect'])) {
            $correctCount++;
        }
    }

    if ($correctCount === 0) {
        json_response(['success' => false, 'message' => 'Tandai minimal satu jawaban benar'], 422);
    }

    $videoStmt = $pdo->prepare('SELECT id FROM videos WHERE id = :id');
    $videoStmt->execute(['id' => $videoId]);
    if (!$videoStmt->fetch()) {
        json_response(['success' => false, 'message' => 'Video tidak ditemukan'], 404);
    }

    if ($order === null) {
        $orderStmt = $pdo->prepare('SELECT COALESCE(MAX(question_order), 0) + 1 FROM quiz_questions WHERE video_id = :video_id');
        $orderStmt->execute(['video_id' => $videoId]);
        $order = (int) $orderStmt->fetchColumn();
    }

    try {
        $pdo->beginTransaction();

        $insertQuestion = $pdo->prepare(
            'INSERT INTO quiz_questions (video_id, question_text, question_order)
             VALUES (:video_id, :question_text, :question_order)'
        );
        $insertQuestion->execute([
            'video_id' => $videoId,
            'question_text' => $questionText,
            'question_order' => $order,
        ]);

        $questionId = (int) $pdo->lastInsertId();

        $insertOption = $pdo->prepare(
            'INSERT INTO quiz_options (question_id, option_text, is_correct)
             VALUES (:question_id, :option_text, :is_correct)'
        );

        foreach ($options as $option) {
            $insertOption->execute([
                'question_id' => $questionId,
                'option_text' => trim((string) $option['text']),
                'is_correct' => !empty($option['isCorrect']) ? 1 : 0,
            ]);
        }

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        json_response(['success' => false, 'message' => 'Gagal menyimpan pertanyaan', 'error' => $exception->getMessage()], 500);
    }

    json_response([
        'success' => true,
        'message' => 'Pertanyaan berhasil ditambahkan',
        'data' => ['id' => $questionId],
    ], 201);
}

function quiz_patch(PDO $pdo): void
{
    $payload = json_input();
    $questionId = isset($payload['id']) ? (int) $payload['id'] : 0;

    if ($questionId <= 0) {
        json_response(['success' => false, 'message' => 'ID pertanyaan tidak valid'], 422);
    }

    $fields = [];
    $params = ['id' => $questionId];

    if (isset($payload['questionText'])) {
        $text = trim((string) $payload['questionText']);
        if ($text === '') {
            json_response(['success' => false, 'message' => 'Pertanyaan tidak boleh kosong'], 422);
        }
        $fields[] = 'question_text = :question_text';
        $params['question_text'] = $text;
    }

    if (isset($payload['order'])) {
        $order = (int) $payload['order'];
        if ($order <= 0) {
            json_response(['success' => false, 'message' => 'Urutan tidak valid'], 422);
        }
        $fields[] = 'question_order = :question_order';
        $params['question_order'] = $order;
    }

    if ($fields) {
        $sql = 'UPDATE quiz_questions SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    }

    if (isset($payload['options']) && is_array($payload['options'])) {
        $options = $payload['options'];
        $correctCount = 0;
        foreach ($options as $opt) {
            if (!empty($opt['isCorrect'])) {
                $correctCount++;
            }
        }
        if ($correctCount === 0) {
            json_response(['success' => false, 'message' => 'Tandai minimal satu jawaban benar'], 422);
        }

        $updateOption = $pdo->prepare(
            'UPDATE quiz_options
             SET option_text = :option_text, is_correct = :is_correct
             WHERE id = :id AND question_id = :question_id'
        );

        foreach ($options as $opt) {
            if (empty($opt['id'])) {
                json_response(['success' => false, 'message' => 'ID opsi wajib diisi untuk pembaruan'], 422);
            }
            $updateOption->execute([
                'option_text' => trim((string) $opt['text']),
                'is_correct' => !empty($opt['isCorrect']) ? 1 : 0,
                'id' => (int) $opt['id'],
                'question_id' => $questionId,
            ]);
        }
    }

    json_response(['success' => true, 'message' => 'Pertanyaan berhasil diperbarui']);
}

function quiz_delete(PDO $pdo): void
{
    $payload = json_input();
    $questionId = isset($payload['id']) ? (int) $payload['id'] : (isset($_GET['id']) ? (int) $_GET['id'] : 0);

    if ($questionId <= 0) {
        json_response(['success' => false, 'message' => 'ID pertanyaan tidak valid'], 422);
    }

    $stmt = $pdo->prepare('DELETE FROM quiz_questions WHERE id = :id');
    $stmt->execute(['id' => $questionId]);

    json_response(['success' => true, 'message' => 'Pertanyaan berhasil dihapus']);
}
