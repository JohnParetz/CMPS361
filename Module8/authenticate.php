<link rel="stylesheet" href="styles.css?v=2">

<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

$result = pg_query_params(
    $conn,
    "SELECT id, username, password FROM users WHERE username = $1",
    [$username]
);

if ($result && pg_num_rows($result) > 0) {
    $user = pg_fetch_assoc($result);

    if (password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["username"] = $user["username"];

        header("Location: getSortData.php");
        exit;
    }
}

header("Location: index.php?error=1");
exit;