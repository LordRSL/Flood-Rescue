<div class="page-head"><h1>ยืนยันการลบความต้องการ</h1></div>
<div class="flash err">ต้องการลบความต้องการนี้ใช่หรือไม่ การลบไม่สามารถย้อนกลับได้ (ถ้ามีรายงานหรือผู้แจ้งเหตุอ้างอิงอยู่ ระบบจะไม่ให้ลบ)</div>
<dl class="detail">
    <dt>รหัส</dt><dd><?php echo h($requirement->id); ?></dd>
    <dt>ประเภท</dt><dd><?php echo h($requirement->type); ?></dd>
    <dt>รายละเอียด</dt><dd><?php echo h($requirement->description); ?></dd>
    <dt>ถูกใช้ในรายงาน</dt><dd><?php echo h($requirement->reportCount); ?> รายงาน</dd>
</dl>
<form class="form-act" method="POST" action="">
    <input type="hidden" name="controller" value="requirement">
    <input type="hidden" name="id" value="<?php echo h($requirement->id); ?>">
    <button class="btn" type="submit" name="action" value="index">ย้อนกลับ</button>
    <button class="btn danger" type="submit" name="action" value="delete">ยืนยันลบ</button>
</form>
