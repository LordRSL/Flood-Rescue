<!doctype html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'Dispatchteam') ?> · Dispatchteam</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= u('home') ?>"><?= e($title ?? 'Dispatchteam') ?></a>
  <button class="burger" id="burger" type="button" aria-label="เมนู" aria-expanded="false"><?= icon('menu', 26) ?></button>
</header>
<nav class="drawer" id="drawer" hidden>
  <a href="<?= u('home') ?>">หน้าแรก</a>
  <a href="<?= u('team') ?>">ชุดปฏิบัติการ (Team)</a>
  <a href="<?= u('member') ?>">สมาชิก (Member)</a>
  <a href="<?= u('member', 'history') ?>">ประวัติสมาชิกทีม</a>
  <a href="<?= u('frontline_staff') ?>">เจ้าหน้าที่ภาคสนาม (Frontline_Staff)</a>
  <a href="<?= u('dispatch') ?>">ส่งทีมปฏิบัติการ (DispatchTeam)</a>
</nav>
<main class="wrap">
  <?php if (!empty($flash)): ?>
    <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div>
  <?php endif; ?>
  <?= $content ?>
</main>

<div class="modal" id="confirm" hidden>
  <div class="dialog" role="dialog" aria-modal="true">
    <p id="confirm-text">คุณต้องการลบข้อมูลนี้ใช่หรือไม่</p>
    <div class="actions">
      <button type="button" class="btn ghost" id="confirm-no">ไม่</button>
      <button type="button" class="btn primary" id="confirm-yes">ใช่</button>
    </div>
  </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
