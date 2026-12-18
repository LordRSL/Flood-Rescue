<div class="page-head"><h1>ยืนยันการลบเหตุการณ์ #<?php echo (int) $incident->id; ?></h1></div>
<?php if (count($team_list) > 0) { ?>
    <div class="flash err">ลบเหตุการณ์นี้ไม่ได้ เพราะมีทีมถูกส่งไปปฏิบัติงานอยู่ <?php echo count($team_list); ?> ทีม (ต้องลบข้อมูลการส่งทีมก่อน)</div>
<?php } else { ?>
    <div class="flash err">ต้องการลบเหตุการณ์นี้ใช่หรือไม่ การลบไม่สามารถย้อนกลับได้</div>
<?php } ?>
<dl class="detail">
    <dt>สถานะ</dt><dd><span class="badge <?php echo h(status_class($incident->status)); ?>"><?php echo h($incident->status); ?></span></dd>
    <dt>ที่อยู่เกิดเหตุ</dt><dd><?php echo h($incident->address); ?></dd>
    <dt>ระดับน้ำ</dt><dd><?php echo h($incident->waterLv); ?></dd>
    <dt>ผู้แจ้งเหตุ</dt><dd><?php echo h($incident->callerName); ?></dd>
    <dt>ผู้รับเรื่อง</dt><dd><?php echo h($incident->staffName); ?></dd>
</dl>
<form class="form-act" method="POST" action="">
    <input type="hidden" name="controller" value="incident">
    <input type="hidden" name="id" value="<?php echo h($incident->id); ?>">
    <button class="btn" type="submit" name="action" value="index">ย้อนกลับ</button>
    <?php if (count($team_list) == 0) { ?>
        <button class="btn danger" type="submit" name="action" value="delete">ยืนยันลบ</button>
    <?php } ?>
</form>
