<?php
// การเชื่อมต่อ mysqli สำหรับหน้าหรือโค้ด legacy ที่ยังเรียกใช้ไฟล์นี้
$rootDir = dirname(__DIR__);
$localConfig = $rootDir . '/database.local.php';
$exampleConfig = $rootDir . '/database.local.example.php';
$dbConfig = require is_file($localConfig) ? $localConfig : $exampleConfig;

$conn = new mysqli(
    $dbConfig['host'] ?? 'localhost',
    $dbConfig['user'] ?? 'root',
    $dbConfig['pass'] ?? '',
    $dbConfig['name'] ?? 'flood_rescue'
);

if ($conn->connect_error) {
    die('Database connection failed. Please check database.local.php.');
}
$conn->set_charset($dbConfig['charset'] ?? 'utf8mb4');
