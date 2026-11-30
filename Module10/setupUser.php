<?php

require_once "db.php";
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}

// Test account
$username = "student";
$password = "Student123!";

// Hash the password before saving it
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Add user to PostgreSQL
$result = pg_query_params(
    $conn,
    "INSERT INTO users (username, password)
     VALUES ($1, $2)
     ON CONFLICT (username) DO NOTHING",
    [$username, $hashedPassword]
);

if ($result) {
    echo "Test user setup completed!";
} else {
    echo "Unable to create test user.";
}