<div class="page-head"><h1>ยืนยันการลบรายงาน #<?php echo (int) $report->id; ?></h1></div>
<div class="flash err">ต้องการลบรายงานนี้ใช่หรือไม่ การลบไม่สามารถย้อนกลับได้</div>
<dl class="detail">
    <dt>รายละเอียด</dt><dd><?php echo nl2br(h($report->detail)); ?></dd>
    <dt>ผู้รายงาน</dt><dd><?php echo h($report->staffName); ?></dd>
    <dt>ทีมที่ปฏิบัติงาน</dt><dd>ทีม #<?php echo (int) $report->teamID; ?> <?php echo h($report->teamName); ?> (เหตุการณ์ #<?php echo (int) $report->incidentID; ?>)</dd>
    <dt>ความต้องการ</dt><dd><?php echo h($report->reqType); ?></dd>
</dl>
<form class="form-act" method="POST" action="">
    <input type="hidden" name="controller" value="report">
    <input type="hidden" name="id" value="<?php echo h($report->id); ?>">
    <button class="btn" type="submit" name="action" value="index">ย้อนกลับ</button>
    <button class="btn danger" type="submit" name="action" value="delete">ยืนยันลบ</button>
</form>
