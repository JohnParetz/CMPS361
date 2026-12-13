<?php

header("Content-Type: application/json");

$category = trim($_GET["category"] ?? "");

if ($category === "") {
    http_response_code(400);

    echo json_encode([
        "error" => "Please select a category."
    ]);

    exit;
}

try {
    require "database.php";

    $stmt = $pdo->prepare(
        "SELECT question FROM chatbot_knowledge
         WHERE category = :category
         ORDER BY id"
    );

    $stmt->execute([
        "category" => $category
    ]);

    $questions = $stmt->fetchAll();

    echo json_encode($questions);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to retrieve questions."
    ]);
}