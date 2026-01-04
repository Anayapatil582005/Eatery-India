<?php
// login_debug.php - developer/debug version
// WARNING: This exposes error details. Remove/turn off in production.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
session_start();

// simple logger function
function dev_log($msg) {
    $logdir = __DIR__ . '/logs';
    if (!is_dir($logdir)) @mkdir($logdir, 0755, true);
    $file = $logdir . '/login_errors.log';
    $entry = "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL;
    @file_put_contents($file, $entry, FILE_APPEND);
}

// helper to send JSON and log
function json_resp($success, $message = '', $extra = []) {
    $payload = array_merge([
        'success' => $success,
        'message' => $message
    ], $extra);
    echo json_encode($payload);
    exit;
}

// Wrap everything to catch fatal-ish errors
try {
    // require DB - check path carefully
    $dbPath = __DIR__ . '/db.php';
    if (!file_exists($dbPath)) {
        dev_log("db.php NOT FOUND at: $dbPath");
        json_resp(false, "Server error: DB config not found (dev). Check logs.");
    }

    require_once $dbPath; // your db.php should set $conn (mysqli)

    // ensure $conn exists and is valid
    if (!isset($conn) || !($conn instanceof mysqli)) {
        $info = isset($conn) ? json_encode($conn) : 'no $conn variable';
        dev_log("Invalid DB connection object: " . $info);
        json_resp(false, "Server error: DB connection missing or invalid (dev). Check logs.");
    }

    // Only accept POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_resp(false, 'Invalid request method.');
    }

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $password === '') {
        json_resp(false, 'Please provide email and password.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_resp(false, 'Invalid email format.');
    }

    // Prepare statement
    $sql = "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1";
    if (!($stmt = $conn->prepare($sql))) {
        $err = $conn->error;
        dev_log("Prepare failed: " . $err . " | SQL: " . $sql);
        json_resp(false, "Server error: DB prepare failed (dev). Check logs.");
    }

    $stmt->bind_param('s', $email);
    if (!$stmt->execute()) {
        $err = $stmt->error;
        dev_log("Execute failed: " . $err);
        json_resp(false, "Server error: DB execute failed (dev). Check logs.");
    }

    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // If password in DB is not hashed you will need to change this for testing (but do NOT store plaintext in prod)
        if (!isset($user['password'])) {
            dev_log("User record missing password column: " . json_encode($user));
            json_resp(false, "Server error: User record invalid (dev). Check logs.");
        }

        if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            json_resp(true, 'Login successful.', ['redirect' => 'dashboard.php']);
        } else {
            json_resp(false, 'Invalid credentials.');
        }
    } else {
        // no user or multiple
        json_resp(false, 'Invalid credentials.');
    }

} catch (Throwable $t) {
    // Catch all fatal / exceptions
    $err = $t->getMessage() . ' in ' . $t->getFile() . ':' . $t->getLine();
    dev_log("Unhandled exception: " . $err . "\nTrace: " . $t->getTraceAsString());
    json_resp(false, 'Server error (exception). Check logs.');
}
