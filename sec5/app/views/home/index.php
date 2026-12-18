<div class="grid2">
  <div class="card stat"><?= icon('users', 28) ?><small>ชุดปฏิบัติการทั้งหมด</small><b><?= (int)$stats['teams'] ?></b><small>จากตาราง frontline_team</small></div>
  <div class="card stat"><?= icon('user', 28) ?><small>เจ้าหน้าที่ภาคสนาม</small><b><?= (int)$stats['staff'] ?></b><small>จากตาราง frontline_Staff</small></div>
  <div class="card stat"><?= icon('truck', 28) ?><small>ทีมกำลังปฏิบัติงาน</small><b><?= (int)$stats['busy_teams'] ?></b><small>มีใบสั่งการที่ยังไม่จบ</small></div>
  <div class="card stat"><?= icon('mail', 28) ?><small>เหตุที่ยังดำเนินการ</small><b><?= (int)$stats['open_incidents'] ?></b><small>สถานะไม่ใช่ "เสร็จสิ้น"</small></div>
</div>

<h2>รายละเอียดการจัดการ</h2>
<div class="menu">
  <a href="<?= u('team') ?>"><?= icon('users', 28) ?><span><strong>ชุดปฏิบัติการ</strong><small>สร้างทีม กำหนดประเภท และจัดสมาชิก</small></span><span class="go"><?= icon('chevron', 18) ?></span></a>
  <a href="<?= u('member') ?>"><?= icon('userplus', 28) ?><span><strong>สมาชิก</strong><small>ใครอยู่ทีมไหน ตำแหน่งอะไร</small></span><span class="go"><?= icon('chevron', 18) ?></span></a>
  <a href="<?= u('frontline_staff') ?>"><?= icon('user', 28) ?><span><strong>เจ้าหน้าที่ภาคสนาม</strong><small>ข้อมูลบุคลากร บทบาท และความพร้อม</small></span><span class="go"><?= icon('chevron', 18) ?></span></a>
  <a href="<?= u('dispatch') ?>"><?= icon('alert', 28) ?><span><strong>ส่งทีมปฏิบัติการ</strong><small>เลือกเหตุ เลือกทีม และติดตามสถานะภารกิจ</small></span><span class="go"><?= icon('chevron', 18) ?></span></a>
</div>
