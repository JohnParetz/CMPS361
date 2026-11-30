

<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit;
}
// Connect to PostgreSQL
require_once "db.php";
if (!isset($conn) || $conn === false) {
    http_response_code(500);
    exit("Database connection unavailable.");
}

// Retrieve customer purchases
$result = pg_query(
    $conn,
    "SELECT id, first, last, product, price
     FROM customer_purchases
     ORDER BY id"
);

if (!$result) {
    http_response_code(500);
    exit("Unable to load customer records.");
}

$customers = [];

while ($row = pg_fetch_assoc($result)) {
    $row["id"] = (int)$row["id"];
    $row["price"] = (float)$row["price"];
    $customers[] = $row;
}

// Get sorting options from the URL
$sort = $_GET["sort"] ?? "id";
$order = $_GET["order"] ?? "asc";

// Only allow valid columns
$columns = ["id", "first", "last", "product", "price"];

if (!in_array($sort, $columns)) {
    $sort = "id";
}

$order = $order === "desc" ? "desc" : "asc";

// Sort the customer records
usort($customers, function($a, $b) use ($sort, $order) {
    $result = $a[$sort] <=> $b[$sort];
    return $order === "asc" ? $result : -$result;
});

 // Pagination - 5 customers per page only
$limit = 5;
$totalPages = max(1, (int)ceil(count($customers) / $limit));

$page = max(1, (int)($_GET["page"] ?? 1));
$page = min($page, $totalPages);

$start = ($page - 1) * $limit;
$records = array_slice($customers, $start, $limit);

// Create sorting links
function sortLink(
    string $column,
    string $title,
    string $sort,
    string $order,
    int $page
): string {
    $nextOrder = ($sort === $column && $order === "asc") ? "desc" : "asc";
    return "<a href='?sort=$column&order=$nextOrder&page=$page'>$title</a>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Module 6 - Customer Records</title>
    <link rel="stylesheet" href="styles.css?v=5">
    <script src="searchTable.js" defer></script>
</head>
<body>

<div class="dashboard-header">
    <div>
        <h1>CMPS 361 - Module 9</h1>
        <p>Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>!</p>
    </div>

    <form action="logout.php" method="POST">
        <button type="submit" class="logout-button">Log Out</button>
    </form>
</div>

<h2>Customer Purchase Records</h2>
<p><a href="addPurchase.php" class="nav-button">+ Add Purchase</a></p>
<p><a href="purchaseAnalysis.php" class="nav-button">Purchase Analysis</a></p>

<?php
$added = $_GET["added"] ?? null;
?>

<?php if (is_string($added) && ctype_digit($added)): ?>
    <p class="success-message">
        Purchase #<?= htmlspecialchars($added) ?> saved successfully!
    </p>
<?php endif; ?>

<p>Click a column heading to sort the records.</p>
<label for="search">Search For Customers:</label>
<input type="text" id="search" placeholder="Search by name, product, ID or Price...">

<table>
    <thead>
        <tr>
            <th><?= sortLink("id", "Customer ID", $sort, $order, $page) ?></th>
            <th><?= sortLink("first", "First Name", $sort, $order, $page) ?></th>
            <th><?= sortLink("last", "Last Name", $sort, $order, $page) ?></th>
            <th><?= sortLink("product", "Product", $sort, $order, $page) ?></th>
            <th><?= sortLink("price", "Price", $sort, $order, $page) ?></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($records as $customer): ?>
        <tr>
            <td><?= $customer["id"] ?></td>
            <td><?= htmlspecialchars($customer["first"]) ?></td>
            <td><?= htmlspecialchars($customer["last"]) ?></td>
            <td><?= htmlspecialchars($customer["product"]) ?></td>
            <td>$<?= number_format($customer["price"], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="pagination">

    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&sort=<?= $sort ?>&order=<?= $order ?>">
            Previous
        </a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&sort=<?= $sort ?>&order=<?= $order ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>&sort=<?= $sort ?>&order=<?= $order ?>">
            Next
        </a>
    <?php endif; ?>
</div>

<p>Page <?= $page ?> of <?= $totalPages ?></p>

<p><strong>Total Records: <?= count($customers) ?></strong></p>

<script>
    const customers = <?= json_encode($customers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>

<h2>Compare Customers Spendings</h2>

<div class="comparison">
    <select id="customer1">
        <option value="">Select first customer</option>
    </select>

    <select id="customer2">
        <option value="">Select second customer</option>
    </select>

    <button id="compareBtn">Compare</button>

    <p id="compareResult"></p>
</div>

</body>
</html>
