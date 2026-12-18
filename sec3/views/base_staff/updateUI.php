<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="form-card">
    <div class="form-card-head">
        <h2>แก้ไขรายการ · Base_Staff</h2>
        <a class="close" href="index.php?controller=base_staff&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลเจ้าหน้าที่ประจำฐาน • ตรวจสอบข้อมูลก่อนบันทึก</p>

    <form method="POST" action="">
        <div class="field">
            <label>Staff_ID</label>
            <input type="text" value="<?= $h(BaseStaff::label($staff->id)) ?>" disabled>
            <input type="hidden" name="staffID" value="<?= (int)$staff->id ?>"/>
            <small>รหัสเจ้าหน้าที่ (แก้ไขไม่ได้)</small>
        </div>

        <div class="field">
            <label for="staffName">Name *</label>
            <input type="text" id="staffName" name="staffName" value="<?= $h($staff->name) ?>" maxlength="100">
            <small>ชื่อ-นามสกุลเจ้าหน้าที่</small>
            <?php if (!empty($errors['name'])): ?><div class="field-error"><?= $h($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="baseID">Base_ID *</label>
            <select id="baseID" name="baseID">
                <option value="">— เลือกฐานปฏิบัติการ —</option>
                <?php foreach ($base_list as $base) {
                    $selected = ($base->id == $staff->baseID) ? 'selected' : '';
                    echo "<option value=\"".(int)$base->id."\" $selected>".$h(OperatingBase::label($base->id)." · ".mb_strimwidth($base->address, 0, 40, '…', 'UTF-8'))."</option>";
                } ?>
            </select>
            <small>ฐานปฏิบัติการที่เจ้าหน้าที่สังกัด</small>
            <?php if (!empty($errors['baseID'])): ?><div class="field-error"><?= $h($errors['baseID']) ?></div><?php endif; ?>
        </div>

        <input type="hidden" name="controller" value="base_staff"/>
        <div class="form-actions">
            <a class="btn btn-light" href="index.php?controller=base_staff&amp;action=index">ยกเลิก</a>
            <button type="submit" class="btn btn-dark" name="action" value="update">บันทึกรายการ</button>
        </div>
    </form>
</div>
