<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="modal-backdrop">
    <div class="modal">
        <a class="modal-close" href="index.php?controller=caller_require&amp;action=index" aria-label="ปิด">×</a>
        <h2>ยืนยันการลบรายการ</h2>
        <p class="modal-text">คุณกำลังลบความต้องการที่ผูกกับเหตุการณ์นี้ใช่หรือไม่?</p>
        <div class="warn-box">Caller_Require เป็นตารางเชื่อมโยงระหว่าง Incident และ Requirement การลบรายการนี้จะลบเฉพาะความสัมพันธ์ ไม่ลบเหตุการณ์ ผู้แจ้งเหตุ หรือข้อมูลประเภทความต้องการ</div>
        <ul class="linked-list">
            <li><strong>รหัสรายการ:</strong> <?= $h(CallerRequire::label($caller_require->id)) ?></li>
            <li><strong>เหตุการณ์:</strong> <?= $h(Incident::label($caller_require->incidentID)) ?> · <?= $h($caller_require->incidentStatus) ?></li>
            <li><strong>ที่อยู่เหตุการณ์:</strong> <?= $h($caller_require->incidentAddress) ?></li>
            <li><strong>ผู้แจ้งเหตุ:</strong> <?= $h(($caller_require->callerID ? Caller::label($caller_require->callerID) . " · " : "") . $caller_require->callerName) ?></li>
            <li><strong>ความต้องการ:</strong> <?= $h(sprintf("REQ-%03d", $caller_require->requirementID) . " · " . $caller_require->requirementType) ?></li>
            <li><strong>รายละเอียด:</strong> <?= $h($caller_require->requirementDescription) ?></li>
        </ul>
        <p class="modal-text"><strong>ลำดับการลบ</strong></p>
        <ol class="linked-list">
            <li>ตรวจสอบว่า Incident และ Requirement ที่แสดงเป็นรายการที่ต้องการลบความสัมพันธ์จริง</li>
            <li>ลบรายการนี้ใน <strong>Caller_Require</strong> ได้ทันที ไม่ต้องลบ Incident, Callers หรือ Requirement ก่อน</li>
        </ol>
        <form method="POST" action="" class="modal-actions">
            <input type="hidden" name="controller" value="caller_require">
            <input type="hidden" name="callerRequireID" value="<?= (int)$caller_require->id ?>">
            <a class="btn btn-light" href="index.php?controller=caller_require&amp;action=index">ยกเลิก</a>
            <button type="submit" class="btn btn-danger" name="action" value="delete">ยืนยันลบ</button>
        </form>
    </div>
</div>
