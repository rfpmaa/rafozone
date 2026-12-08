<?php
$host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
$user = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
$pass = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
$db   = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'rafozone';
$port = getenv('DB_PORT') !== false ? (int) getenv('DB_PORT') : 3306;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Database connection failed.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>