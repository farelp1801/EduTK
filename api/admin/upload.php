<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/helpers.php';

require_admin();

if (request_method() !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

if (!isset($_FILES['file']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
    json_response(['success' => false, 'message' => 'Tidak ada berkas yang diunggah.'], 400);
}

$file = $_FILES['file'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    json_response(['success' => false, 'message' => 'Gagal mengunggah berkas.'], 400);
}

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
];

$mimeType = mime_content_type($file['tmp_name']);
if (!isset($allowedTypes[$mimeType])) {
    json_response(['success' => false, 'message' => 'Format gambar tidak didukung.'], 422);
}

$extension = $allowedTypes[$mimeType];
$uploadsDir = realpath(__DIR__ . '/../../assets');
if ($uploadsDir === false) {
    json_response(['success' => false, 'message' => 'Direktori assets tidak ditemukan.'], 500);
}

$targetDir = $uploadsDir . DIRECTORY_SEPARATOR . 'uploads';
if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
    json_response(['success' => false, 'message' => 'Gagal membuat direktori upload.'], 500);
}

$filename = uniqid('thumb_', true) . '.' . $extension;
$destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    json_response(['success' => false, 'message' => 'Gagal menyimpan berkas.'], 500);
}

$relativePath = 'assets/uploads/' . $filename;

json_response([
    'success' => true,
    'message' => 'Thumbnail berhasil diunggah.',
    'path' => $relativePath,
]);
