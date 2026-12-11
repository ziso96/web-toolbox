<?php
// A small endpoint that keeps the reminders in a JSON file (GET: read, POST: write).
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$file = __DIR__ . '/reminders.json';
if (!is_file($file)) {
    file_put_contents($file, '[]');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    readfile($file);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input', false, null, 0, 200000); // max ~200 KB
    $data = json_decode((string) $raw, true);
    if (!is_array($data) || !array_is_list($data) || count($data) > 500) {
        http_response_code(400);
        echo json_encode(['status' => 'error']);
        exit;
    }
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    echo json_encode(['status' => 'ok']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'method not allowed']);
