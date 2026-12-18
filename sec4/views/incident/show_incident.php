<div class="page-head">
    <h1>เหตุการณ์ #<?php echo (int) $incident->id; ?></h1>
    <div>
        <a class="btn" href="<?php echo h(url('incident', 'updateForm', array('id' => $incident->id))); ?>">แก้ไข</a>
        <a class="btn danger" href="<?php echo h(url('incident', 'deleteConfirm', array('id' => $incident->id))); ?>">ลบ</a>
        <a class="btn" href="<?php echo h(url('incident', 'index')); ?>">กลับรายการ</a>
    </div>
</div>
<dl class="detail">
    <dt>สถานะ</dt><dd><span class="badge <?php echo h(status_class($incident->status)); ?>"><?php echo h($incident->status); ?></span></dd>
    <dt>ที่อยู่เกิดเหตุ</dt><dd><?php echo h($incident->address); ?></dd>
    <dt>ระดับน้ำ</dt><dd><?php echo h($incident->waterLv); ?></dd>
    <dt>ผู้แจ้งเหตุ</dt><dd><?php echo h($incident->callerName); ?> (โทร <?php echo h($incident->phone); ?>)</dd>
    <dt>สิ่งที่ผู้แจ้งต้องการ</dt><dd><?php echo h($incident->callerReq); ?></dd>
    <dt>ผู้รับเรื่อง</dt><dd><?php echo h($incident->staffName); ?></dd>
</dl>

<h2>ทีมที่ส่งไปปฏิบัติงาน</h2>
<?php if (count($team_list) == 0) { ?>
    <p class="empty">ยังไม่มีการส่งทีมไปยังเหตุการณ์นี้</p>
<?php } else { ?>
    <ul class="plain">
    <?php foreach ($team_list as $t) { ?>
        <li>ทีม #<?php echo (int) $t['dispatch_team_id']; ?> <?php echo h($t['teamname']); ?> — ผู้สั่งการ: <?php echo h($t['staff_name']); ?></li>
    <?php } ?>
    </ul>
<?php } ?>

<h2>รายงานของเหตุการณ์นี้</h2>
<?php if (count($report_list) == 0) { ?>
    <p class="empty">ยังไม่มีรายงาน</p>
<?php } else { ?>
    <ul class="plain">
    <?php foreach ($report_list as $rp) { ?>
        <li><a href="<?php echo h(url('report', 'show', array('id' => $rp['report_id']))); ?>">รายงาน #<?php echo (int) $rp['report_id']; ?></a>: <?php echo h(short($rp['report_detail'], 100)); ?></li>
    <?php } ?>
    </ul>
<?php } ?>
