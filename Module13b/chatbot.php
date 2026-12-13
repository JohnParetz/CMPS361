<?php

header("Content-Type: application/json");

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "answer" => "Method not allowed."
    ]);
    exit;
}

// Receive user input
$data = json_decode(file_get_contents("php://input"), true);

// Validate input
if (!is_array($data) || !is_string($data["question"] ?? null)) {
    http_response_code(400);
    echo json_encode([
        "answer" => "Please enter a valid question."
    ]);
    exit;
}

// Convert question to lowercase and remove punctuation
$question = trim(strtolower($data["question"]));
$question = rtrim(rtrim($question, "?!.")); 

// Validate question length
if ($question === "" || strlen($question) > 255) {
    http_response_code(400);
    echo json_encode([
        "answer" => "Please enter a question between 1 and 255 characters."
    ]);
    exit;
}

try {
    require "database.php";

    // Search the database for a matching question
    $stmt = $pdo->prepare(
        "SELECT answer FROM chatbot_knowledge
         WHERE LOWER(question) = :question
         LIMIT 1"
    );

    $stmt->execute(["question" => $question]);

    $result = $stmt->fetch();

    // Return the answer or fallback response
    echo json_encode([
        "answer" => $result["answer"]
            ?? "I'm sorry, I don't know the answer to that."
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "answer" => "The chatbot is temporarily unavailable."
    ]);
}