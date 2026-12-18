<?php
/*
 * โครงหน้าเว็บ (layout) ที่ใช้ร่วมทุกหน้า: <head>, แถบเมนูบน (FLOOD RESCUE), ข้อความแจ้งเตือน (flash)
 * และตำแหน่งที่แทรกเนื้อหาของแต่ละหน้า (include $viewFile)
 * รับตัวแปรจาก Controller::render(): $title (ชื่อหน้า), $viewFile (ไฟล์ view ที่จะแสดง)
 */
$cur   = $_GET['controller'] ?? 'dashboard';
$flash = get_flash();
$nav   = [
    'dashboard'       => 'ภาพรวม',
    'category'        => 'ประเภทเสบียง',
    'base_supply'     => 'เสบียงประจำฐาน',
    'dispatch_supply' => 'การเบิกเสบียง',
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Flood Rescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="topbar-in">
        <a class="wordmark" href="<?= e(url('dashboard')) ?>">FLOOD RESCUE</a>
        <nav aria-label="เมนูหลัก">
            <?php foreach ($nav as $key => $label): ?>
                <a href="<?= e(url($key)) ?>" class="<?= $cur === $key ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="back" href="<?= e(HOME_URL) ?>">หน้ารวมกลุ่ม</a>
        </nav>
    </div>
</header>
<main class="container">
    <?php if ($flash): ?>
        <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div>
    <?php endif; ?>
    <?php include $viewFile; ?>
</main>
</body>
</html>
