<?php
// หน้าแนะนำส่วนต่าง ๆ ของโปรเจกต์ (ไม่มีข้อมูลส่วนตัวของสมาชิก)
$sections = [
    ['name' => 'Section 1 — คลังและเบิกจ่ายเสบียง', 'link' => '../sec1/'],
    ['name' => 'Section 2 — ยานพาหนะและการจัดส่ง', 'link' => '../sec2/'],
    ['name' => 'Section 3 — ฐานปฏิบัติการและเจ้าหน้าที่', 'link' => '../sec3/'],
    ['name' => 'Section 4 — เหตุการณ์ รายงาน และความต้องการ', 'link' => '../sec4/'],
    ['name' => 'Section 5 — ทีมและการมอบหมายงาน', 'link' => '../sec5/'],
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flood Rescue — Project Sections</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500;600&family=Sarabun:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --deep:#0f3b57; --water:#1f7a99; --mist:#eaf2f6; --vest:#ff7a1a; --ink:#17303f; --line:#cfdfe7; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--mist); color:var(--ink); font-family:"Sarabun","Tahoma",sans-serif; font-size:18px; line-height:1.6; }
        header { background:var(--deep); color:#fff; padding:54px 24px 36px; }
        .head-inner, main { max-width:760px; margin:0 auto; }
        .label { display:inline-block; background:var(--vest); color:#fff; font-family:"Prompt",sans-serif; font-weight:600; font-size:14px; padding:2px 14px; border-radius:999px; margin-bottom:14px; }
        h1,h2 { font-family:"Prompt","Sarabun",sans-serif; }
        h1 { font-size:clamp(26px,5vw,38px); line-height:1.35; margin:0 0 10px; }
        .sub { margin:0; color:#bcd6e3; }
        main { padding:32px 24px 60px; }
        h2 { font-size:20px; color:var(--deep); margin:0 0 16px; }
        ul { list-style:none; margin:0; padding:0; display:grid; gap:12px; }
        a.section { display:flex; align-items:center; gap:14px; padding:15px 18px; background:#fff; border:1px solid var(--line); border-left:5px solid var(--water); border-radius:10px; color:var(--ink); text-decoration:none; transition:transform .15s,box-shadow .15s; }
        a.section:hover { border-left-color:var(--vest); box-shadow:0 6px 18px rgba(15,59,87,.12); transform:translateY(-2px); }
        .number { flex:none; width:38px; height:38px; display:grid; place-items:center; border-radius:50%; background:var(--deep); color:#fff; font-family:"Prompt",sans-serif; font-weight:600; }
        .go { margin-left:auto; color:var(--water); font-size:15px; }
        footer { text-align:center; color:#6b8794; font-size:14px; padding:0 20px 28px; }
        @media (prefers-reduced-motion:reduce) { a.section { transition:none; } a.section:hover { transform:none; } }
    </style>
</head>
<body>
<header>
    <div class="head-inner">
        <span class="label">GROUP PROJECT</span>
        <h1>ระบบฐานข้อมูลศูนย์สั่งการและประสานงานปฏิบัติการกู้ภัยน้ำท่วมหาดใหญ่</h1>
        <p class="sub">เลือกส่วนของระบบเพื่อดูการทำงานของแต่ละโมดูล</p>
    </div>
</header>
<main>
    <h2>Project Sections</h2>
    <ul>
        <?php foreach ($sections as $i => $section): ?>
        <li>
            <a class="section" href="<?= htmlspecialchars($section['link'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="number"><?= $i + 1 ?></span>
                <span><?= htmlspecialchars($section['name'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="go">เปิดส่วนนี้ →</span>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</main>
<footer>Flood Rescue Operations Database System · Academic Group Project</footer>
</body>
</html>
