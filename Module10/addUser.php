<?php

require_once "db.php";
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}

// Second test account
$username = "JohnIsAUser";
$password = "My18dpassIsThiz";

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Save the user in PostgreSQLa
$result = pg_query_params(
    $conn,
    "INSERT INTO users (username, password)
     VALUES ($1, $2)
     ON CONFLICT (username) DO NOTHING
     RETURNING id",
    [$username, $hashedPassword]
);

if ($result && pg_num_rows($result) === 1) {
    echo "New user created successfully!";
} elseif ($result) {
    echo "This username already exists.";
} else {
    echo "Error creating user.";
}