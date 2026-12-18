<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="field">
    <label for="incidentID">เหตุการณ์ (Incident) *</label>
    <select id="incidentID" name="incidentID" required>
        <option value="">— เลือกเหตุการณ์ —</option>
        <?php foreach ($incident_list as $incident): ?>
            <option value="<?= (int)$incident['incident_id'] ?>" <?= (isset($caller_require) && (int)$incident['incident_id'] === (int)($caller_require->incidentID ?? 0)) ? 'selected' : '' ?>>
                <?= $h(sprintf("INC-%03d", $incident['incident_id']) . " · " . ($incident['caller_name'] ?: "ไม่พบชื่อผู้แจ้ง") . " · " . ($incident['caller_id'] ? sprintf("CLR-%03d", $incident['caller_id']) : "ไม่มี Caller_ID") . " · " . ($incident['status'] ?: "ไม่ระบุสถานะ") . " · " . ($incident['address'] ?: "ไม่ระบุที่อยู่")) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small>เลือกเหตุการณ์ที่ต้องการความช่วยเหลือ ระบบจะแสดงผู้แจ้งเหตุจาก Incident โดยอัตโนมัติ</small>
    <?php if (!empty($errors['incidentID'])): ?><div class="field-error"><?= $h($errors['incidentID']) ?></div><?php endif; ?>
</div>
<div class="field">
    <label for="requirementID">ประเภทความต้องการ (Requirement) *</label>
    <select id="requirementID" name="requirementID" required>
        <option value="">— เลือกประเภทความต้องการ —</option>
        <?php foreach ($requirement_list as $requirement): ?>
            <option value="<?= (int)$requirement['requirement_id'] ?>" <?= (isset($caller_require) && (int)$requirement['requirement_id'] === (int)($caller_require->requirementID ?? 0)) ? 'selected' : '' ?>>
                <?= $h(sprintf("REQ-%03d", $requirement['requirement_id']) . " · " . $requirement['type'] . " — " . $requirement['description']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small>เลือกประเภทความต้องการที่เกี่ยวข้องกับเหตุการณ์ที่เลือก</small>
    <?php if (!empty($errors['requirementID'])): ?><div class="field-error"><?= $h($errors['requirementID']) ?></div><?php endif; ?>
</div>
<?php if (!empty($errors['pair'])): ?><div class="field-error"><?= $h($errors['pair']) ?></div><?php endif; ?>
