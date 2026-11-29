<?php

$conn = pg_connect(
    "host=localhost port=5432 dbname=cmps361_test user=postgres password=jmparet"
);

if (!$conn) {
    die("Database connection failed.");
}