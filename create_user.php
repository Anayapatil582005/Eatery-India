<?php
// create_user.php (DEV ONLY) - run once then delete
require_once __DIR__ . '/db.php';

$email = 'demo@example.com';
$password_plain = 'password123';
$name = 'Demo User';

if (!isset($conn)) { echo "ERROR: db connection not found. Check db.php\n"; exit; }

// if already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows > 0) {
    echo "User already exists: $email\n";
    exit;
}

$hash = password_hash($password_plain, PASSWORD_DEFAULT);
$ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$ins->bind_param('sss', $name, $email, $hash);
if ($ins->execute()) {
    echo "Created user: $email with password: $password_plain\n";
} else {
    echo "Insert failed: " . $ins->error . "\n";
}
