<?php
ob_start(); // ให้ header("Location: ...") ใน controller ทำงานได้ แม้ HTML ด้านบนถูกพิมพ์ไปแล้ว

if (isset($_GET['controller']) && isset($_GET['action'])) {
    $controller = $_GET['controller'];
    $action = $_GET['action'];
} else {
    $controller = 'dashboard';
    $action = 'index';
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle - Flood Rescue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="menu">
        <a href="index.php?controller=dashboard&action=index" class="<?php echo $controller == 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        <a href="index.php?controller=vehicle&action=index" class="<?php echo $controller == 'vehicle' ? 'active' : ''; ?>">ยานพาหนะ</a>
        <a href="index.php?controller=vehicleType&action=index" class="<?php echo $controller == 'vehicleType' ? 'active' : ''; ?>">ประเภทยานพาหนะ</a>
        <a href="index.php?controller=dispatch&action=index" class="<?php echo $controller == 'dispatch' && $action != 'sent' ? 'active' : ''; ?>">ส่งยานพาหนะ</a>
        <a href="index.php?controller=dispatch&action=sent" class="<?php echo $controller == 'dispatch' && $action == 'sent' ? 'active' : ''; ?>">ยานพาหนะที่ส่งไปแล้ว</a>
    </nav>

    <?php if (isset($_GET['msg'])) { ?>
        <div class="message"><?php echo htmlspecialchars($_GET['msg']); ?></div>
    <?php } ?>

    <?php require("routes.php"); ?>
</body>
</html>
