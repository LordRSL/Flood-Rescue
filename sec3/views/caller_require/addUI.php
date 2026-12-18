<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="form-card">
    <div class="form-card-head">
        <h2>เพิ่มความต้องการของเหตุการณ์</h2>
        <a class="close" href="index.php?controller=caller_require&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">เลือก Incident และ Requirement เพื่อระบุความต้องการของแต่ละเหตุการณ์โดยเฉพาะ</p>
    <form method="POST" action="">
        <?php require("views/caller_require/_form_fields.php"); ?>
        <input type="hidden" name="controller" value="caller_require">
        <div class="form-actions">
            <a class="btn btn-light" href="index.php?controller=caller_require&amp;action=index">ยกเลิก</a>
            <button type="submit" class="btn btn-dark" name="action" value="add">บันทึกรายการ</button>
        </div>
    </form>
</div>
