<?php
/**
 * Front controller: ทุกหน้าของระบบเข้าผ่านไฟล์นี้ไฟล์เดียว
 *
 * รูปแบบ URL:  index.php?controller=<controller>&action=<action>&id=<id>
 *   ตัวอย่าง:  index.php?controller=base_supply&action=edit&id=3
 *              (= ไปที่ BaseSupplyController แล้วเรียก method edit() ด้วย id 3)
 *
 * ลำดับการทำงานของทุกคำขอ:
 *   1) โหลดการตั้งค่าและไฟล์พื้นฐาน  2) ตรวจว่า controller/action ที่ขอมีอยู่จริง
 *   3) สร้าง controller แล้วเรียก action  4) controller เรียก model ดึงข้อมูล แล้ว render view
 */
// เริ่ม session ไว้เก็บข้อความแจ้งเตือน (flash) และ CSRF token
session_start();
// ตั้งเวลาของ PHP เป็นเวลาไทย
date_default_timezone_set('Asia/Bangkok');

// โหลดไฟล์พื้นฐานตามลำดับ: ตั้งค่า -> คลาสต่อฐานข้อมูล -> ฟังก์ชันช่วย -> คลาสแม่ของ controller
require __DIR__ . '/config/config.php';
require __DIR__ . '/core/Database.php';
require __DIR__ . '/core/helpers.php';
require __DIR__ . '/core/Controller.php';
require __DIR__ . '/route.php';   // ตารางเส้นทาง + ฟังก์ชัน dispatch()

// โหลดไฟล์ model ให้อัตโนมัติเมื่อมีการเรียกคลาส เช่น new SupplyCategory() จะไปหยิบ models/SupplyCategory.php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/models/' . $class . '.php';
    if (is_file($file)) require $file;
});

// สร้าง CSRF token ครั้งแรก ใช้ยืนยันว่าฟอร์ม POST มาจากเว็บเราเอง (ตรวจใน csrf_verify())
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// อ่าน controller/action จาก URL แล้วเรียกใช้งานตาม route.php
dispatch($routes);
