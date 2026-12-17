<?php
declare(strict_types=1);

// =========================================================================
// DATABASE CONFIGURATION (MySQL / MariaDB via PDO)
// =========================================================================
$DB_HOST = 'sql113.infinityfree.com';
$DB_NAME = 'if0_43646496_lca_family_expenses';
$DB_USER = 'if0_43646496';
$DB_PASS = 'bM6WxOOecZrYQf';
$DB_CHARSET = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'error'   => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit;
}
