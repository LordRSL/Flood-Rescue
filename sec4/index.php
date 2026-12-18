<?php
// เริ่ม output buffering + session ก่อนมี output ใดๆ
// (ใช้กับการ redirect หลังบันทึก และ token กันการส่งฟอร์มซ้ำ)
ob_start();
if (session_status() === PHP_SESSION_NONE) { @session_start(); }
// index.php มีหน้าที่ตรวจสอบ controller และ action ที่รับเข้ามา (จาก POST หรือ GET)
// หากไม่ได้กำหนดมาให้ ใช้หน้าแรก (controller = pages, action = home) เสมอ
if (isset($_POST["controller"])) $controller = $_POST["controller"];
else $controller = isset($_GET["controller"]) ? $_GET["controller"] : "";
if (isset($_POST["action"])) $action = $_POST["action"];
else $action = isset($_GET["action"]) ? $_GET["action"] : "";

if (!is_string($controller)) $controller = "";
if (!is_string($action)) $action = "";
if ($controller == "" || $action == "") {
    $controller = 'pages';
    $action = 'home';
}

require_once("helpers.php");
$nav = array(
    'pages'       => array('หน้าหลัก',   url('pages', 'home')),
    'report'      => array('รายงาน',     url('report', 'index')),
    'incident'    => array('เหตุการณ์',   url('incident', 'index')),
    'requirement' => array('ความต้องการ', url('requirement', 'index')),
);
$css_version = (int) @filemtime(__DIR__ . '/assets/style.css');
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ศูนย์สั่งการกู้ภัยน้ำท่วมหาดใหญ่</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;600&family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=<?php echo $css_version; ?>">
</head>
<body>
<header class="top">
    <div class="wrap">
        <a class="brand" href="<?php echo h(url('pages', 'home')); ?>">ศูนย์สั่งการกู้ภัยน้ำท่วมหาดใหญ่</a>
        <nav>
            <?php foreach ($nav as $key => $item) {
                $on = ($controller === $key) ? 'on' : '';
                echo "<a href='" . h($item[1]) . "' class='" . $on . "'>" . h($item[0]) . "</a>";
            } ?>
        </nav>
    </div>
</header>
<main class="wrap">
    <?php require_once("routes.php"); ?>
</main>
</body>
</html>
