<?php
/*
 * ฟอร์มบันทึก/แก้ไขการเบิก: เลือกทีม, เลือกเสบียงของฐาน (แสดงจำนวนคงเหลือ), กรอกจำนวนที่เบิก
 * ตัวแปรที่รับ: $item, $errors, $code, $teams, $stock
 * ไม่แสดงวันที่หรือเวลาการเบิก เนื่องจาก SEC5 ไม่มีข้อมูลเวลาส่งทีม
 */
?>
<div class="dispatch-supply-page">
<?php $editing = $item['dispatch_supply_id'] !== ''; ?>
<h1 class="title-only"><?= e($title) ?></h1>

<?php if ($errors): ?>
    <ul class="errors"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>

<form class="form-card" method="post" action="<?= e($editing ? url('dispatch_supply', 'update', ['id' => $item['dispatch_supply_id']]) : url('dispatch_supply', 'store')) ?>">
    <?= csrf_field() ?>
    <div class="field"><span>รหัสการเบิก</span>
        <input class="readonly" type="text" value="<?= e($code) ?>" readonly tabindex="-1">
        <?php if (!$editing): ?><span class="hint">ระบบกำหนดรหัสการเบิกและบันทึกเวลาที่เบิกให้อัตโนมัติเมื่อบันทึก</span><?php endif; ?>
    </div>
    <label class="field"><span>ใบสั่งการ / ทีมที่รับเสบียง</span>
        <select name="dispatch_team_id" required>
            <option value="">เลือกใบสั่งการจาก SEC5</option>
            <?php foreach ($teams as $t): ?>
                <option value="<?= (int)$t['dispatch_team_id'] ?>" <?= (string)$item['dispatch_team_id'] === (string)$t['dispatch_team_id'] ? 'selected' : '' ?>><?= e($t['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="field"><span>เบิกจากเสบียงประจำฐาน</span>
        <select name="base_supply_id" required>
            <option value="">เลือกฐานและประเภทเสบียง</option>
            <?php foreach ($stock as $s): ?>
                <option value="<?= (int)$s['base_supply_id'] ?>" <?= (string)$item['base_supply_id'] === (string)$s['base_supply_id'] ? 'selected' : '' ?>>
                    <?= e($s['label'] . ' (เหลือ ' . $s['quantity'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if ($editing): ?>
            <span class="hint">เมื่อบันทึก ระบบคืนจำนวนเดิมเข้าฐานก่อน แล้วหักตามจำนวนใหม่ ตัวเลข "เหลือ" ด้านบนยังไม่รวมการคืนนี้</span>
        <?php endif; ?>
    </label>
    <label class="field"><span>จำนวนที่เบิก</span>
        <input type="number" name="quantity" min="1" step="1" value="<?= e($item['quantity']) ?>" placeholder="กรอกจำนวนที่เบิก" required>
    </label>
    <div class="form-actions">
        <a class="btn gray" href="<?= e(url('dispatch_supply')) ?>">ยกเลิก</a>
        <button class="btn" type="submit">บันทึกข้อมูล</button>
    </div>
</form>
</div>
