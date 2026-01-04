<?php
require_once __DIR__ . '/db.php';
$email = isset($_GET['email']) ? $_GET['email'] : 'demo@example.com';
$plain = isset($_GET['pass']) ? $_GET['pass'] : 'password123';

$stmt = $conn->prepare("SELECT password FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows !== 1) { echo "User not found.\n"; exit; }
$row = $res->fetch_assoc();
$hash = $row['password'];
echo "Stored hash: $hash\n";
echo "password_verify('{$plain}', hash) => ";
var_export(password_verify($plain, $hash));
echo "\n";
