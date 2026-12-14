<?php

$dbInfo = json_decode(file_get_contents(__DIR__ . "/../db/env.json"), true);
$DB_HOST = $dbInfo["DB_HOST"];
$DB_PORT = $dbInfo["DB_PORT"];
$DB_USER = $dbInfo["DB_USER"];
$DB_PASSWORD = $dbInfo["DB_PASSWORD"];
$DB_DATABASE = $dbInfo["DB_DATABASE"];

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_DATABASE;charset=utf8mb4",
        $DB_USER,
        $DB_PASSWORD
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}