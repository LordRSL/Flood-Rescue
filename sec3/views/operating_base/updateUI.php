<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="form-card">
    <div class="form-card-head">
        <h2>แก้ไขรายการ · Operating_Base</h2>
        <a class="close" href="index.php?controller=operating_base&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลฐานปฏิบัติการ • ตรวจสอบข้อมูลก่อนบันทึก</p>

    <form method="POST" action="">
        <div class="field">
            <label>Base_ID</label>
            <input type="text" value="<?= $h(OperatingBase::label($base->id)) ?>" disabled>
            <input type="hidden" name="baseID" value="<?= (int)$base->id ?>"/>
            <small>รหัสฐาน (แก้ไขไม่ได้)</small>
        </div>

        <div class="field">
            <label for="basePhone">Phone *</label>
            <input type="text" id="basePhone" name="basePhone" value="<?= $h(preg_match('/^\d{9,10}$/', (string)$base->phone) ? OperatingBase::phoneLabel($base->phone) : $base->phone) ?>" inputmode="tel" maxlength="14" placeholder="074-201-001">
            <small>เบอร์โทรฐาน 9-10 หลัก</small>
            <?php if (!empty($errors['phone'])): ?><div class="field-error"><?= $h($errors['phone']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="baseAddress">Address_Description *</label>
            <textarea id="baseAddress" name="baseAddress" rows="3" maxlength="255"><?= $h($base->address) ?></textarea>
            <small>ที่อยู่หรือคำอธิบายที่ตั้งฐาน</small>
            <?php if (!empty($errors['address'])): ?><div class="field-error"><?= $h($errors['address']) ?></div><?php endif; ?>
        </div>

        <input type="hidden" name="controller" value="operating_base"/>
        <div class="form-actions">
            <a class="btn btn-light" href="index.php?controller=operating_base&amp;action=index">ยกเลิก</a>
            <button type="submit" class="btn btn-dark" name="action" value="update">บันทึกรายการ</button>
        </div>
    </form>
</div>
