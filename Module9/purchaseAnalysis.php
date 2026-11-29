<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}

require_once "db.php";
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}

$analysis = $_GET["analysis"] ?? "";
$records = [];
$average = null;
$error = "";

if ($analysis === "highest") {
    $result = pg_query(
        $conn,
        "SELECT id, first, last, product, price
         FROM customer_purchases
         WHERE price = (SELECT MAX(price) FROM customer_purchases)
         ORDER BY id"
    );
} elseif ($analysis === "lowest") {
    $result = pg_query(
        $conn,
        "SELECT id, first, last, product, price
         FROM customer_purchases
         WHERE price = (SELECT MIN(price) FROM customer_purchases)
         ORDER BY id"
    );
} elseif ($analysis === "average") {
    $result = pg_query(
        $conn,
        "SELECT AVG(price) AS average_price
         FROM customer_purchases"
    );
} else {
    $result = null;
}

if ($result === false) {
    $error = "Unable to load purchase analysis.";
} elseif ($result !== null) {
    if ($analysis === "average") {
        $row = pg_fetch_assoc($result);
    if ($row === false) {
    $error = "Unable to retrieve the average purchase.";
    } else {
    $average = $row["average_price"];
    }
    } else {
        while ($row = pg_fetch_assoc($result)) {
            $records[] = $row;
        }
    }
}

// Repeat Customer Analysis
$repeatNames = [];
$matchingRecords = [];
$matchingTotal = 0;
$repeatError = "";

$selectedFirst = $_GET["first"] ?? "";
$selectedLast = $_GET["last"] ?? "";

if (!is_string($selectedFirst) || !is_string($selectedLast)) {
    $selectedFirst = "";
    $selectedLast = "";
}

// Find first and last names appearing on multiple purchases
$repeatResult = pg_query(
    $conn,
    "SELECT LOWER(TRIM(first)) AS first_key,
            LOWER(TRIM(last)) AS last_key,
            MIN(TRIM(first)) AS first_name,
            MIN(TRIM(last)) AS last_name,
            COUNT(*) AS purchase_count
     FROM customer_purchases
     GROUP BY LOWER(TRIM(first)), LOWER(TRIM(last))
     HAVING COUNT(*) > 1
     ORDER BY first_key, last_key"
);

if (!$repeatResult) {
    $repeatError = "Unable to load repeat customer names.";
} else {
    while ($row = pg_fetch_assoc($repeatResult)) {
        $repeatNames[] = $row;
    }
}

// Display purchases for the selected matching name
if ($selectedFirst !== "" && $selectedLast !== "") {
    $matchingResult = pg_query_params(
        $conn,
        "SELECT id, first, last, product, price,
                SUM(price) OVER () AS total_spent
         FROM customer_purchases
         WHERE LOWER(TRIM(first)) = $1
           AND LOWER(TRIM(last)) = $2
         ORDER BY id",
        [$selectedFirst, $selectedLast]
    );

    if (!$matchingResult) {
        $repeatError = "Unable to load matching purchases.";
    } else {
        while ($row = pg_fetch_assoc($matchingResult)) {
            $matchingRecords[] = $row;
            $matchingTotal = $row["total_spent"];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Analysis</title>
    <link rel="stylesheet" href="styles.css?v=6">
</head>
<body>

<h1>Purchase Analysis</h1>
<p>Select the purchase information you would like to view.</p>

<form method="GET" class="analysis-form">
    <label for="analysis">Analysis Type:</label>

    <select id="analysis" name="analysis" required>
        <option value="">Select an option</option>
        <option value="highest"
            <?= $analysis === "highest" ? "selected" : "" ?>>
            Highest Purchase
        </option>
        <option value="lowest"
            <?= $analysis === "lowest" ? "selected" : "" ?>>
            Lowest Purchase
        </option>
        <option value="average"
            <?= $analysis === "average" ? "selected" : "" ?>>
            Average Purchase
        </option>
    </select>

    <button type="submit" class="nav-button">Show Results</button>
</form>

<?php if ($error !== ""): ?>
    <p class="form-error"><?= htmlspecialchars($error) ?></p>

<?php elseif ($analysis === "average"): ?>
    <h2>Average Purchase</h2>

    <?php if ($average === null): ?>
        <p>No purchases found.</p>
    <?php else: ?>
        <p>Average Price: <strong>$<?= number_format((float)$average, 2) ?></strong></p>
    <?php endif; ?>

<?php elseif ($analysis === "highest" || $analysis === "lowest"): ?>
    <h2><?= $analysis === "highest" ? "Highest Purchase" : "Lowest Purchase" ?></h2>

    <?php if (empty($records)): ?>
        <p>No purchases found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Purchase ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Product</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= (int)$record["id"] ?></td>
                        <td><?= htmlspecialchars($record["first"]) ?></td>
                        <td><?= htmlspecialchars($record["last"]) ?></td>
                        <td><?= htmlspecialchars($record["product"]) ?></td>
                        <td>$<?= number_format((float)$record["price"], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php endif; ?>

<h2>Repeat Customer Analysis</h2>
<p>Select a matching name to view its purchases.</p>

<?php if ($repeatError !== ""): ?>
    <p class="form-error"><?= htmlspecialchars($repeatError) ?></p>

<?php elseif (empty($repeatNames)): ?>
    <p>No repeat customer names found.</p>

<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Purchases</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($repeatNames as $name): ?>
                <tr>
                    <td><?= htmlspecialchars($name["first_name"]) ?></td>
                    <td><?= htmlspecialchars($name["last_name"]) ?></td>
                    <td><?= (int)$name["purchase_count"] ?></td>
                    <td>
                        <a class="nav-button"
                           href="?<?= htmlspecialchars(http_build_query([
                               "first" => $name["first_key"],
                               "last" => $name["last_key"]
                           ])) ?>">
                            View Purchases
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if ($repeatError === "" && !empty($matchingRecords)): ?>
    <h2>
        Matching Purchase Records for:
        <?= htmlspecialchars($matchingRecords[0]["first"]) ?>
        <?= htmlspecialchars($matchingRecords[0]["last"]) ?>
    </h2>

    <table>
        <thead>
            <tr>
                <th>Purchase ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Product</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($matchingRecords as $record): ?>
                <tr>
                    <td><?= (int)$record["id"] ?></td>
                    <td><?= htmlspecialchars($record["first"]) ?></td>
                    <td><?= htmlspecialchars($record["last"]) ?></td>
                    <td><?= htmlspecialchars($record["product"]) ?></td>
                    <td>$<?= number_format((float)$record["price"], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><strong>Total Purchases:</strong> <?= count($matchingRecords) ?></p>
    <p><strong>Total Spent:</strong>
        $<?= number_format((float)$matchingTotal, 2) ?>
    </p>
<?php endif; ?>

<p>
    <a href="getSortData.php" class="nav-button">Back</a>
    <a href="getSortData.php" class="nav-button">Home</a>
</p>

</body>
</html>