<?php
/**
 * ตารางเส้นทาง (routes) และตัวส่งคำขอไปยัง controller/action
 *
 * รูปแบบ URL:  index.php?controller=<controller>&action=<action>&id=<id>
 *   ตัวอย่าง:  index.php?controller=base_supply&action=edit&id=3
 *              (= ไปที่ BaseSupplyController แล้วเรียก method edit() ด้วย id 3)
 *
 * ถ้าจะเพิ่มหน้าใหม่ ให้เพิ่ม controller/action ในตาราง $routes ด้านล่างที่เดียว
 */

// ตารางเส้นทาง (whitelist): ชื่อ controller => [ชื่อคลาส, รายการ action ที่อนุญาต]
// ถ้าไม่ได้ลงทะเบียนไว้ที่นี่ จะเรียกไม่ได้
$routes = [
    'dashboard'       => ['DashboardController',      ['index']],
    'category'        => ['CategoryController',       ['index', 'create', 'store', 'edit', 'update', 'confirmDelete', 'delete']],
    'base_supply'     => ['BaseSupplyController',     ['index', 'create', 'store', 'edit', 'update', 'confirmDelete', 'delete']],
    'dispatch_supply' => ['DispatchSupplyController', ['index', 'create', 'store', 'edit', 'update', 'confirmDelete', 'delete']],
];

// controller/action เริ่มต้น เมื่อเปิดเว็บโดยไม่ระบุ (หน้าสรุป)
const DEFAULT_CONTROLLER = 'dashboard';
const DEFAULT_ACTION     = 'index';

/**
 * อ่าน controller และ action จาก URL แล้วเรียกใช้งาน
 * - ไม่อยู่ในตารางเส้นทาง => ตอบ 404
 * - เกิด error ระหว่างทำงาน => ตอบ 500 (DEBUG = true จะแสดงรายละเอียด)
 */
function dispatch(array $routes): void
{
    $controller = $_GET['controller'] ?? DEFAULT_CONTROLLER;
    $action     = $_GET['action']     ?? DEFAULT_ACTION;

    // กันค่าที่ไม่ใช่ข้อความ (เช่น ?controller[]=x) และเรียก method มั่ว
    if (!is_string($controller) || !is_string($action)
        || !isset($routes[$controller]) || !in_array($action, $routes[$controller][1], true)) {
        http_response_code(404);
        exit('ไม่พบหน้าที่ต้องการ');
    }

    try {
        $class = $routes[$controller][0];
        require __DIR__ . '/controllers/' . $class . '.php';
        (new $class())->$action();
    } catch (Throwable $e) {
        // DEBUG = true แสดงรายละเอียดให้แก้บั๊ก, false แสดงข้อความกลางๆ ไม่เผยข้อมูลภายใน
        http_response_code(500);
        echo '<h1>เกิดข้อผิดพลาด</h1>';
        echo DEBUG ? '<pre>' . htmlspecialchars($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>'
                   : '<p>กรุณาลองใหม่อีกครั้ง หรือแจ้งผู้ดูแลระบบ</p>';
    }
}
