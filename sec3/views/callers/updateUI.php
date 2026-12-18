<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="form-card">
    <div class="form-card-head">
        <h2>แก้ไขรายการ · Callers</h2>
        <a class="close" href="index.php?controller=callers&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลติดต่อสำหรับรับแจ้งและประสานงานช่วยเหลือ • ตรวจสอบข้อมูลก่อนบันทึก</p>

    <form method="POST" action="">
        <div class="field">
            <label>Caller_ID</label>
            <input type="text" value="<?= $h(Caller::label($caller->id)) ?>" disabled>
            <input type="hidden" name="callerID" value="<?= (int)$caller->id ?>"/>
            <small>รหัสผู้แจ้ง (แก้ไขไม่ได้)</small>
        </div>

        <div class="field">
            <label for="callerName">Name *</label>
            <input type="text" id="callerName" name="callerName" value="<?= $h($caller->name) ?>" maxlength="100">
            <small>ชื่อที่ใช้ติดต่อ</small>
            <?php if (!empty($errors['name'])): ?><div class="field-error"><?= $h($errors['name']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="callerPhone">Phone *</label>
            <input type="text" id="callerPhone" name="callerPhone" value="<?= $h(preg_match('/^\d{10}$/', (string)$caller->phone) ? Caller::phoneLabel($caller->phone) : $caller->phone) ?>" inputmode="tel" maxlength="14" placeholder="081-555-0101">
            <small>เบอร์โทร 10 หลัก</small>
            <?php if (!empty($errors['phone'])): ?><div class="field-error"><?= $h($errors['phone']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="baseID">Base_ID *</label>
            <select id="baseID" name="baseID">
                <option value="">— เลือกฐานปฏิบัติการ —</option>
                <?php foreach ($base_list as $base) {
                    $selected = ($base->id == $caller->baseID) ? 'selected' : '';
                    echo "<option value=\"".(int)$base->id."\" $selected>".$h(OperatingBase::label($base->id)." · ".mb_strimwidth($base->address, 0, 40, '…', 'UTF-8'))."</option>";
                } ?>
            </select>
            <small>เลือกศูนย์ปฏิบัติการที่ผู้ร้องเรียนแจ้งเหตุ</small>
            <?php if (!empty($errors['baseID'])): ?><div class="field-error"><?= $h($errors['baseID']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="contactTime">Contact_Time *</label>
            <input type="datetime-local" id="contactTime" name="contactTime" value="<?= $h($caller->contactTime) ?>" required>
            <small>วันและเวลาที่ติดต่อครั้งล่าสุด</small>
            <?php if (!empty($errors['contactTime'])): ?><div class="field-error"><?= $h($errors['contactTime']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="status">Status *</label>
            <select id="status" name="status">
                <?php foreach (Caller::STATUS_LIST as $status) {
                    $selected = ($status == $caller->status) ? 'selected' : '';
                    echo "<option value=\"".$h($status)."\" $selected>".$h($status)."</option>";
                } ?>
            </select>
            <small>เลือกสถานะให้ตรงกับข้อมูลล่าสุด</small>
            <?php if (!empty($errors['status'])): ?><div class="field-error"><?= $h($errors['status']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="requirement">Requirement (หมายเหตุ)</label>
            <input type="text" id="requirement" name="requirement" value="<?= $h($caller->requirement) ?>" maxlength="255" placeholder="เช่น ต้องการเรืออพยพผู้สูงอายุ">
            <small>หมายเหตุอิสระ (ไม่บังคับ) — ประเภทความต้องการบันทึกที่เมนู "ความต้องการของผู้แจ้งเหตุ"</small>
            <?php if (!empty($errors['requirement'])): ?><div class="field-error"><?= $h($errors['requirement']) ?></div><?php endif; ?>
        </div>

        <input type="hidden" name="controller" value="callers"/>
        <div class="form-actions">
            <a class="btn btn-light" href="index.php?controller=callers&amp;action=index">ยกเลิก</a>
            <button type="submit" class="btn btn-dark" name="action" value="update">บันทึกรายการ</button>
        </div>
    </form>
</div>
