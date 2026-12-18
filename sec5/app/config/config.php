<?php
// ใช้การตั้งค่าฐานข้อมูลร่วมจาก root ของ repository
$rootDir = dirname(__DIR__, 3);
$localConfig = $rootDir . '/database.local.php';
$exampleConfig = $rootDir . '/database.local.example.php';
$dbConfig = require is_file($localConfig) ? $localConfig : $exampleConfig;

return [
    'host'    => $dbConfig['host'] ?? 'localhost',
    'name'    => $dbConfig['name'] ?? 'flood_rescue',
    'user'    => $dbConfig['user'] ?? 'root',
    'pass'    => $dbConfig['pass'] ?? '',
    'charset' => $dbConfig['charset'] ?? 'utf8mb4',
];
