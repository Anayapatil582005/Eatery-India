<?php
// user_lookup.php (DEV ONLY)
require_once __DIR__ . '/db.php';
$email = isset($_GET['email']) ? $_GET['email'] : 'demo@example.com';
header('Content-Type: text/plain; charset=utf-8');

if (!isset($conn)) { echo "ERROR: db connection not found. Check db.php\n"; exit; }

$stmt = $conn->prepare("SELECT id, name, email, password, created_at FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res && $res->num_rows === 1) {
    $u = $res->fetch_assoc();
    echo "Found user:\n";
    echo "id: " . $u['id'] . "\n";
    echo "name: " . $u['name'] . "\n";
    echo "email: " . $u['email'] . "\n";
    echo "password (stored): " . $u['password'] . "\n"; // hash shown for debugging
    echo "created_at: " . ($u['created_at'] ?? '') . "\n";
} else {
    echo "No user found with email: $email\n";
}
