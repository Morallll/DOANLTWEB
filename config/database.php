<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = getenv('DB_NAME') ?: 'quanlyhanghoa';
$port = getenv('DB_PORT') ?: '3306';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

if (getenv('DB_HOST')) {
    $options[PDO::MYSQL_ATTR_SSL_CA] =
        '/etc/ssl/certs/ca-certificates.crt';

    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    error_log("DATABASE ERROR: " . $e->getMessage());
    http_response_code(500);
    die("Ket noi database that bai!");
}
?>