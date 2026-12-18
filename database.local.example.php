<?php
/**
 * ตัวอย่างการตั้งค่าฐานข้อมูลสำหรับเครื่องของคุณ
 * คัดลอกไฟล์นี้เป็น database.local.php แล้วแก้ค่าตามเครื่องที่ใช้งาน
 * database.local.php ถูกเพิ่มไว้ใน .gitignore เพื่อไม่ให้อัปโหลด credentials
 */
return [
    'host'      => 'localhost',
    'name'      => 'flood_rescue',
    'user'      => 'root',
    'pass'      => '',
    'charset'   => 'utf8mb4',
    'debug'     => false,
    'low_stock' => 10,
];
