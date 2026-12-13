<?php

// Database connection settings
$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: "5432";
$dbname = getenv("DB_NAME") ?: "chatbot_db";
$username = getenv("DB_USER") ?: "chatbot_user";
$password = getenv("DB_PASSWORD");

// PostgreSQL connection string
$dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

// Establish database connection
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);