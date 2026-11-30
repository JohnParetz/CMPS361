<?php
session_start();

require_once "db.php";

// Make sure the database connection is available
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Find the account using a parameterized query
$result = pg_query_params(
    $conn,
    "SELECT id, username, password FROM users WHERE username = $1",
    [$username]
);

if ($result !== false) {
    $user = pg_fetch_assoc($result);

    // Check that a user record was returned before accessing it
    if ($user !== false && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];

        header("Location: getSortData.php");
        exit;
    }
}

// Invalid username or password
header("Location: index.php?error=1");
exit;