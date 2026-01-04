<?php
// DEV ONLY - create user via URL params then delete file.
// Usage: create_user_dynamic.php?email=test@example.com&pass=Secret123
require_once __DIR__ . '/db.php';
$email = isset($_GET['email']) ? trim($_GET['email']) : '';
$pass  = isset($_GET['pass'])  ? $_GET['pass'] : 'password123';
$name  = isset($_GET['name'])  ? $_GET['name'] : 'Auto Created';

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Bad email. Usage: ?email=test@example.com&pass=yourpass\n"; exit;
}
if (!isset($conn)) { echo "DB connection missing\n"; exit; }

$email_norm = strtolower(trim($email));

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email_norm);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows > 0) {
    echo "User already exists: $email_norm\n"; exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$ins->bind_param('sss', $name, $email_norm, $hash);
if ($ins->execute()) {
    echo "Created user: $email_norm with password: $pass\n";
} else {
    echo "Insert failed: " . $ins->error . "\n";
}
