<link rel="stylesheet" href="styles.css?v=2">

<?php
session_start();

if (isset($_SESSION["username"])) {
    header("Location: getSortData.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Records - Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="login-container">
    <h1>Customer Records System</h1>
    <h2>Login</h2>

    <?php if (isset($_GET["error"])): ?>
        <p style="color: red;">Invalid username or password.</p>
    <?php endif; ?>

    <form action="authenticate.php" method="POST" class="login-form">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>