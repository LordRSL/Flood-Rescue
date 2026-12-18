<?php
// Front controller: index.php?c=<controller>&a=<action>
require __DIR__ . '/../app/bootstrap.php';

$c = preg_replace('/[^a-z_]/', '', strtolower($_GET['c'] ?? '')) ?: 'home';
$a = preg_replace('/[^a-z_]/', '', strtolower($_GET['a'] ?? '')) ?: 'index';
$class = str_replace(' ', '', ucwords(str_replace('_', ' ', $c))) . 'Controller';

try {
    if (!class_exists($class) || !is_subclass_of($class, 'Controller')) { throw new NotFoundException(); }
    $ctrl = new $class();
    if (!is_callable([$ctrl, $a])) { throw new NotFoundException(); }
    $ctrl->$a();
} catch (NotFoundException) {
    http_response_code(404);
    echo 'ไม่พบหน้าที่ต้องการ';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'ติดต่อฐานข้อมูลไม่ได้ — ตรวจสอบ app/config/config.php<br><small>' . e($e->getMessage()) . '</small>';
}
