<?php
$host     = getenv('DB_HOST');
$db       = getenv('DB_NAME');
$user     = getenv('DB_USER');
$pass     = getenv('DB_PASS');
$port     = getenv('DB_PORT') ?: 3306;
$charset  = 'utf8mb4';

if (!$host || !$db || !$user) {
    die("<span style='color: red;'>❌ Missing required database environment variables.</span>");
}

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    echo "✅ Connected successfully to $db at $host:$port!";
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("<span style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</span>");
}
