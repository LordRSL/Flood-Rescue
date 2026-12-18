<?php
/*
 * หน้ารายการประเภทเสบียง: ค้นหา, ตาราง (รหัส SC-xxx, ชื่อ, จำนวนรายการที่ใช้), ปุ่มแก้ไข/ลบ, แบ่งหน้า
 * ตัวแปรที่รับ: $rows, $pg, $q
 */
?>
<div class="page-head">
    <div>
        <h1>Supply Category</h1>
        <p>ประเภทเสบียง</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= e(url('category', 'create')) ?>"><?= icon('plus') ?> เพิ่มประเภทเสบียง</a>
    </div>
</div>

<form class="filters" method="get" action="<?= e(BASE_URL) ?>/index.php">
    <input type="hidden" name="controller" value="category">
    <input type="hidden" name="action" value="index">
    <label class="field grow"><span>ค้นหาประเภทเสบียง</span>
        <span class="with-icon"><?= icon('search') ?>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="รหัสประเภท หรือชื่อประเภทเสบียง">
        </span>
    </label>
</form>

<section class="card">
    <div class="card-head">
        <h2>รายการประเภทเสบียง</h2>
        <span class="meta"><?= (int)$pg['total'] ?> รายการ</span>
    </div>
    <?php if (!$rows): ?>
        <div class="empty"><?= $q !== '' ? 'ไม่พบประเภทเสบียงที่ตรงกับ "' . e($q) . '"' : 'ยังไม่มีประเภทเสบียง กด "เพิ่มประเภทเสบียง" เพื่อเริ่มต้น' ?></div>
    <?php else: ?>
    <div class="table-wrap">
    <table class="data">
        <thead><tr><th>รหัสประเภท</th><th>ชื่อประเภทเสบียง</th><th class="num">ใช้ในเสบียงประจำฐาน (รายการ)</th><th>จัดการ</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td class="strong"><?= e(code('SC', $r['category_id'])) ?></td>
                <td class="strong"><?= e($r['category_name']) ?></td>
                <td class="num"><?= fmt_int($r['used_count']) ?></td>
                <td>
                    <div class="row-actions">
                        <a class="link-btn" href="<?= e(url('category', 'edit', ['id' => $r['category_id']])) ?>"><?= icon('edit') ?> แก้ไขข้อมูล</a>
                        <a class="link-btn del" href="<?= e(url('category', 'confirmDelete', ['id' => $r['category_id']])) ?>"><?= icon('trash') ?> ลบ</a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php include __DIR__ . '/../layout/pager.php'; ?>
    <?php endif; ?>
</section>
