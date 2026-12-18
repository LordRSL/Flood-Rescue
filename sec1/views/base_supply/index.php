<?php
/*
 * หน้ารายการเสบียงประจำฐาน
 * ตัวแปรที่รับ: $rows (แถวของหน้านี้), $pg (ข้อมูลแบ่งหน้า), $bases (drop-down ฐาน), $q/$base/$status (ตัวกรองปัจจุบัน), $baseName
 * ส่วนประกอบ: หัวหน้า + ปุ่มเพิ่ม -> ฟอร์มกรอง (GET) -> การ์ดตาราง จัดกลุ่มตามฐาน -> ปุ่มแก้ไข/ลบ -> แบ่งหน้า
 */
?>
<div class="page-head">
    <div>
        <h1>Base Supply</h1>
        <p>เสบียงประจำฐานปฏิบัติการ</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= e(url('base_supply', 'create', $base ? ['base' => $base] : [])) ?>"><?= icon('plus') ?> เพิ่มเสบียงประจำฐาน</a>
    </div>
</div>

<form class="filters" method="get" action="<?= e(BASE_URL) ?>/index.php">
    <input type="hidden" name="controller" value="base_supply">
    <input type="hidden" name="action" value="index">
    <label class="field grow"><span>ค้นหารายการเสบียง</span>
        <span class="with-icon"><?= icon('search') ?>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="รหัสเสบียงประจำฐาน หรือชื่อประเภทเสบียง">
        </span>
    </label>
    <label class="field"><span>ฐานปฏิบัติการ</span>
        <select name="base" onchange="this.form.submit()">
            <option value="0">ทั้งหมด</option>
            <?php foreach ($bases as $b): ?>
                <option value="<?= (int)$b['base_id'] ?>" <?= $base === (int)$b['base_id'] ? 'selected' : '' ?>><?= e($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="field"><span>สถานะ</span>
        <select name="status" onchange="this.form.submit()">
            <option value="">ทั้งหมด</option>
            <option value="ok"  <?= $status === 'ok'  ? 'selected' : '' ?>>พร้อมเบิก</option>
            <option value="low" <?= $status === 'low' ? 'selected' : '' ?>>ใกล้หมด</option>
            <option value="out" <?= $status === 'out' ? 'selected' : '' ?>>หมด</option>
        </select>
    </label>
</form>

<section class="card">
    <div class="card-head">
        <h2>รายการเสบียงประจำฐาน</h2>
        <span class="meta"><?= (int)$pg['total'] ?> รายการ<?= $baseName !== '' ? ' • ' . e($baseName) : '' ?></span>
    </div>
    <?php if (!$rows): ?>
        <div class="empty">ไม่พบรายการเสบียง ลองล้างตัวกรอง หรือกด "เพิ่มเสบียงประจำฐาน" เพื่อบันทึกเสบียงที่ฐานมีอยู่</div>
    <?php else: ?>
    <div class="table-wrap">
    <table class="data">
        <thead><tr>
            <th>รหัสเสบียงประจำฐาน</th><th>ประเภทเสบียง</th><th class="num">จำนวนคงเหลือ</th><th>สถานะ</th><th>จัดการ</th>
        </tr></thead>
        <tbody>
        <?php $lastBase = null; foreach ($rows as $r): ?>
            <?php if ($lastBase !== $r['base_id']): $lastBase = $r['base_id']; ?>
            <tr class="group"><td colspan="5">
                <div class="group-row">
                    <span><?= icon('building') ?><b><?= e($r['base_name'] ?: 'ฐานปฏิบัติการ') ?></b><small><?= e(code('OB', $r['base_id'], 2)) ?></small></span>
                    <?php if ($r['base_phone']): ?><small><?= e($r['base_phone']) ?></small><?php endif; ?>
                </div>
            </td></tr>
            <?php endif; ?>
            <tr>
                <td class="strong"><?= e(code('BS', $r['base_supply_id'])) ?></td>
                <td class="strong"><?= e($r['category_name']) ?></td>
                <td class="num"><?= fmt_int($r['quantity']) ?></td>
                <td><span class="pill <?= e($r['status']['key']) ?>"><?= e($r['status']['label']) ?></span></td>
                <td>
                    <div class="row-actions">
                        <a class="link-btn" href="<?= e(url('base_supply', 'edit', ['id' => $r['base_supply_id']])) ?>"><?= icon('edit') ?> แก้ไขข้อมูล</a>
                        <a class="link-btn del" href="<?= e(url('base_supply', 'confirmDelete', ['id' => $r['base_supply_id']])) ?>"><?= icon('trash') ?> ลบ</a>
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
