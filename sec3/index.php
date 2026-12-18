<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(isset($_POST["controller"])) $controller = $_POST["controller"];
else $controller = $_GET["controller"] ?? "";

if(isset($_POST["action"])) $action = $_POST["action"];
else $action = $_GET["action"] ?? "";

if($controller == "" || $action == ""){
    $controller = "pages";
    $action = "home";
}

// เมนูที่ต้องไฮไลต์ (ตรงกับชื่อ controller)
$menu = array(
    'pages'          => 'หน้าหลัก',
    'callers'        => 'ผู้แจ้งเหตุ',
    'base_staff'     => 'เจ้าหน้าที่ประจำฐาน',
    'operating_base' => 'ฐานปฏิบัติการ',
    'caller_require' => 'ความต้องการของผู้แจ้งเหตุ'
);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flood Rescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar"><a href="index.php">Flood Rescue</a></header>
    <div class="shell">
        <aside class="sidebar">
            <h2>Menu</h2>
            <nav>
                <?php foreach ($menu as $key => $label) {
                    $href = ($key == 'pages') ? "index.php" : "index.php?controller=$key&action=index";
                    $isActive = ($controller == $key);
                    echo "<a href=\"$href\" class=\"" . ($isActive ? "active" : "") . "\">" . ($isActive ? "&gt; " : "") . $label . "</a>";
                } ?>
            </nav>
        </aside>
        <main class="content">
            <?php require_once("routes.php"); ?>
        </main>
    </div>
</body>
</html>
