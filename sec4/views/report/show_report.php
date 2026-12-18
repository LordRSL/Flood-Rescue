<div class="page-head">
    <h1>รายงาน #<?php echo (int) $report->id; ?></h1>
    <div>
        <a class="btn" href="<?php echo h(url('report', 'updateForm', array('id' => $report->id))); ?>">แก้ไข</a>
        <a class="btn danger" href="<?php echo h(url('report', 'deleteConfirm', array('id' => $report->id))); ?>">ลบ</a>
        <a class="btn" href="<?php echo h(url('report', 'index')); ?>">กลับรายการ</a>
    </div>
</div>
<dl class="detail">
    <dt>รายละเอียด</dt><dd><?php echo nl2br(h($report->detail)); ?></dd>
    <dt>ผู้รายงาน</dt><dd><?php echo h($report->staffName); ?></dd>
    <dt>ทีมที่ปฏิบัติงาน</dt><dd>ทีม #<?php echo (int) $report->teamID; ?> <?php echo h($report->teamName); ?></dd>
    <dt>เหตุการณ์</dt><dd><a href="<?php echo h(url('incident', 'show', array('id' => $report->incidentID))); ?>">เหตุการณ์ #<?php echo (int) $report->incidentID; ?></a></dd>
    <dt>ความต้องการ</dt><dd><?php echo h($report->reqType); ?><?php if (trim((string) $report->reqDesc) !== '' && trim((string) $report->reqDesc) !== '-') { echo ' — ' . h($report->reqDesc); } ?></dd>
</dl>
