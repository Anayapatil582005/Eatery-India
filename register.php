<?php
// register.php
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($name) || empty($email) || empty($password)) {
        echo "All fields required.";
        exit;
    }

    // Hash the password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare error: " . $conn->error);
    }
    $stmt->bind_param("sss", $name, $email, $passwordHash);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful. Please login.'); window.location='http://localhost:8080/';</script>";
        exit;
    } else {
        // likely duplicate email
        echo "<script>alert('Registration failed: " . addslashes($conn->error) . "'); window.history.back();</script>";
        exit;
    }
}
?>
