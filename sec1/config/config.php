<?php
// โหลดค่าฐานข้อมูลจากไฟล์ local (ถ้ามี) หรือใช้ค่าตัวอย่างที่ไม่มี credentials จริง
$rootDir = dirname(__DIR__, 2);
$localConfig = $rootDir . '/database.local.php';
$exampleConfig = $rootDir . '/database.local.example.php';
$dbConfig = require is_file($localConfig) ? $localConfig : $exampleConfig;

// ค่าฐานข้อมูล

define('DB_HOST', $dbConfig['host'] ?? 'localhost');
define('DB_NAME', $dbConfig['name'] ?? 'flood_rescue');
define('DB_USER', $dbConfig['user'] ?? 'root');
define('DB_PASS', $dbConfig['pass'] ?? '');

// ลิงก์กลับหน้ารวมของโปรเจกต์ และค่าแจ้งเตือนสต็อกต่ำ
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/sec1/index.php');
$projectRootUrl = rtrim(dirname(dirname($scriptPath)), '/');
$defaultHomeUrl = ($projectRootUrl === '' ? '' : $projectRootUrl) . '/g07/';
define('HOME_URL', $dbConfig['home_url'] ?? $defaultHomeUrl);
define('LOW_STOCK', (int)($dbConfig['low_stock'] ?? 10));

// ปิดการแสดงรายละเอียด error เป็นค่าเริ่มต้น
// เปิดเฉพาะเครื่อง local ระหว่างพัฒนาได้จาก database.local.php
define('DEBUG', (bool)($dbConfig['debug'] ?? false));

// หา path ของโฟลเดอร์นี้เอง
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
