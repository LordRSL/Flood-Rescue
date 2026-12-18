<?php
/*
 * ฟอร์มเพิ่ม/แก้ไขเสบียงประจำฐาน (ใช้หน้าเดียวกัน: $editing บอกว่ากำลังแก้หรือเพิ่ม)
 * ตัวแปรที่รับ: $item (ค่าในฟอร์ม), $errors (ข้อความผิดพลาด), $code (รหัส BS-xxx แสดงอย่างเดียว), $bases, $categories (drop-down)
 * ส่งแบบ POST ไป store หรือ update พร้อม CSRF token
 */
?>
<?php $editing = $item['base_supply_id'] !== ''; ?>
<h1 class="title-only"><?= e($title) ?></h1>

<?php if ($errors): ?>
    <ul class="errors"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>

<form class="form-card" method="post" action="<?= e($editing ? url('base_supply', 'update', ['id' => $item['base_supply_id']]) : url('base_supply', 'store')) ?>">
    <?= csrf_field() ?>
    <div class="field"><span>รหัสเสบียงประจำฐาน</span>
        <input class="readonly" type="text" value="<?= e($code) ?>" readonly tabindex="-1">
        <?php if (!$editing): ?><span class="hint">ระบบกำหนดรหัสให้อัตโนมัติเมื่อบันทึก</span><?php endif; ?>
    </div>
    <label class="field"><span>ฐานปฏิบัติการ</span>
        <select name="base_id" required>
            <option value="">เลือกฐานปฏิบัติการ</option>
            <?php foreach ($bases as $b): ?>
                <option value="<?= (int)$b['base_id'] ?>" <?= (string)$item['base_id'] === (string)$b['base_id'] ? 'selected' : '' ?>><?= e($b['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="field"><span>ประเภท</span>
        <select name="category_id" required>
            <option value=""></option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['category_id'] ?>" <?= (string)$item['category_id'] === (string)$c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option>
            <?php endforeach; ?>
        </select>
        <span class="hint">ฐานหนึ่งมีได้ประเภทละหนึ่งรายการ ถ้ามีแล้วให้แก้จำนวนของรายการเดิม</span>
    </label>
    <label class="field"><span>จำนวน</span>
        <input type="number" name="quantity" min="0" step="1" value="<?= e($item['quantity']) ?>" placeholder="กรอกจำนวนเสบียง" required>
    </label>
    <div class="form-actions">
        <a class="btn gray" href="<?= e(url('base_supply')) ?>">ยกเลิก</a>
        <button class="btn" type="submit">บันทึกข้อมูล</button>
    </div>
</form>
