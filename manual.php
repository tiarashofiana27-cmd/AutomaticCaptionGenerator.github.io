<?php
header('Content-Type: application/json; charset=utf-8');

$manualFile = __DIR__ . '/MANUAL_BOOK.txt';
if (!file_exists($manualFile)) {
    http_response_code(404);
    echo json_encode(['error' => 'Manual book tidak ditemukan']);
    exit;
}

$content = file_get_contents($manualFile);
if ($content === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Gagal membaca manual book']);
    exit;
}

echo json_encode(['content' => $content], JSON_UNESCAPED_UNICODE);

