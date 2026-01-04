<?php
// login_post_log.php - logs incoming post for debugging (DEV ONLY)
$logdir = __DIR__ . '/logs';
if (!is_dir($logdir)) @mkdir($logdir, 0755, true);
$file = $logdir . '/post_debug.log';
$entry = "[" . date('Y-m-d H:i:s') . "] " . json_encode($_POST) . " FILES:" . json_encode($_FILES) . PHP_EOL;
@file_put_contents($file, $entry, FILE_APPEND);
// return a JSON summary so frontend can show it
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success' => true, 'posted' => $_POST]);
