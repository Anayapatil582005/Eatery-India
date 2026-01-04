<?php
// db.php - mysqli connection (edit credentials as needed)

// DB settings - adjust these to match your MySQL config
$DB_HOST = '127.0.0.1';     // use 127.0.0.1 not localhost when specifying a port
$DB_PORT = 3307;            // change to 3306 if your MySQL uses default port
$DB_USER = 'root';          // your DB username
$DB_PASS = '';              // your DB password (empty if no password)
$DB_NAME = 'eatery_india';  // make sure this matches your actual DB name

// Create mysqli connection and expose $conn variable
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

// Check connection
if ($conn->connect_error) {
    // For development only - show full message. Remove/replace for production.
    die("Connection failed: (" . $conn->connect_errno . ") " . $conn->connect_error);
}

// Set charset
if (! $conn->set_charset("utf8mb4")) {
    // optional: log or handle error, but don't block execution
    // error_log("Failed to set charset: " . $conn->error);
}
