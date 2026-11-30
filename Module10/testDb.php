<?php

$conn = pg_connect(
    "host=localhost port=5432 dbname=cmps361_test user=postgres password=jmparet"
);

if ($conn) {
    echo "Successfully connected to PostgreSQL!";
} else {
    echo "Database connection failed.";
}