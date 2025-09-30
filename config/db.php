<?php
/**
 * config/db.php
 * PDO connection for the Recipe App.
 * Works with XAMPP on macOS (default MySQL root user has empty password).
 * If you change credentials, update the env vars or the values below.
 */


// change this according to ur db connection

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'recipe_app';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // associative arrays
  PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared stmts
];

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  // In production, avoid echoing $e->getMessage() to the user.
  http_response_code(500);
  exit('Database connection failed.');
}
