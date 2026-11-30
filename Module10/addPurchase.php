<?php
session_start();

// Only logged-in users can view or submit this page
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}

require_once "db.php";
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}
$error = "";
$first = "";
$last = "";
$product = "";
$price = "";

// Protect the form against requests from another website
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first = trim($_POST["first"] ?? "");
    $last = trim($_POST["last"] ?? "");
    $product = trim($_POST["product"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {
        $error = "Invalid form request. Please try again.";
    } elseif (
        $first === "" || strlen($first) > 50 ||
        $last === "" || strlen($last) > 50 ||
        $product === "" || strlen($product) > 100
    ) {
        $error = "Enter a first name, last name, and product within the allowed lengths.";
    } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price)) {
        $error = "Enter a valid price, such as 25.99.";
    } else {
        $result = pg_query_params(
            $conn,
            "INSERT INTO customer_purchases (first, last, product, price)
             VALUES ($1, $2, $3, $4)
             RETURNING id",
            [$first, $last, $product, $price]
        );

        if ($result) {
            $purchase = pg_fetch_assoc($result);

            // Show the newest records first so the purchase is easy to find
             if ($purchase !== false) {
            header(
                "Location: getSortData.php?sort=id&order=desc&added=" .
                (int)$purchase["id"]
            );
            exit;
        }

        $error = "Purchase saved, but its ID could not be retrieved. Check the dashboard before trying again.";
        }else {
        $error = "Unable to save the purchase. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Module 8 - Add Customer Purchase</title>
    <link rel="stylesheet" href="styles.css?v=4">
</head>
<body>

<div class="purchase-container">
    <h1>Add Customer Purchase</h1>

    <?php if ($error !== ""): ?>
        <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="purchase-form">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label for="first">First Name:</label>
        <input type="text" id="first" name="first" maxlength="50"
               value="<?= htmlspecialchars($first) ?>" required>

        <label for="last">Last Name:</label>
        <input type="text" id="last" name="last" maxlength="50"
               value="<?= htmlspecialchars($last) ?>" required>

        <label for="product">Product:</label>
        <input type="text" id="product" name="product" maxlength="100"
               value="<?= htmlspecialchars($product) ?>" required>

        <label for="price">Price ($):</label>
        <input type="number" id="price" name="price"
               min="0" max="99999999.99" step="0.01"
               value="<?= htmlspecialchars($price) ?>" required>

        <button type="submit">Add Purchase</button>
    </form>

    <p><a href="getSortData.php" class="nav-button">Back to Dashboard</a></p>
</div>

</body>
</html>