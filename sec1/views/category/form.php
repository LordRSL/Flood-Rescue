<?php
/*
 * ฟอร์มเพิ่ม/แก้ไขประเภทเสบียง (ใช้หน้าเดียวกัน)
 * ตัวแปรที่รับ: $item, $errors, $code
 */
?>
<?php $editing = $item['category_id'] !== ''; ?>
<h1 class="title-only"><?= e($title) ?></h1>

<?php if ($errors): ?>
    <ul class="errors"><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
<?php endif; ?>

<form class="form-card" method="post" action="<?= e($editing ? url('category', 'update', ['id' => $item['category_id']]) : url('category', 'store')) ?>">
    <?= csrf_field() ?>
    <div class="field"><span>รหัสประเภท</span>
        <input class="readonly" type="text" value="<?= e($code) ?>" readonly tabindex="-1">
        <?php if (!$editing): ?><span class="hint">ระบบกำหนดรหัสให้อัตโนมัติเมื่อบันทึก</span><?php endif; ?>
    </div>
    <label class="field"><span>ชื่อประเภทเสบียง</span>
        <input type="text" name="category_name" value="<?= e($item['category_name']) ?>" maxlength="100" placeholder="เช่น น้ำดื่ม อาหารพร้อมทาน ถุงยังชีพ" required autofocus>
    </label>
    <div class="form-actions">
        <a class="btn gray" href="<?= e(url('category')) ?>">ยกเลิก</a>
        <button class="btn" type="submit">บันทึกข้อมูล</button>
    </div>
</form>
