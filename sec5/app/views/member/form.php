<?php $isEdit = $row !== null; $selTeam = (int)($old['team_id'] ?? 0); $selStaff = (int)($old['front_line_id'] ?? 0); ?>
<form class="card form" method="post" action="<?= u('member', $isEdit ? 'update' : 'store') ?>">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$row['member_id'] ?>"><?php endif; ?>
  <?php if ($backTeam): ?><input type="hidden" name="back_team" value="<?= (int)$backTeam ?>"><?php endif; ?>

  <label>ทีม <span class="req">*</span></label>
  <select name="team_id" required>
    <option value="">— เลือกทีม —</option>
    <?php foreach ($teams as $t): ?>
      <option value="<?= (int)$t['team_id'] ?>" <?= $selTeam === (int)$t['team_id'] ? 'selected' : '' ?>><?= e($t['teamname']) ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'team_id') ?>

  <label>เจ้าหน้าที่ <span class="req">*</span></label>
  <?php if ($isEdit): ?>
    <input value="<?= e($row['staff_name']) ?>" readonly>
  <?php else: ?>
    <select name="front_line_id" id="staff" required>
      <option value="">— เลือกเจ้าหน้าที่ภาคสนาม (เฉพาะคนที่ยังไม่มีทีม) —</option>
      <?php foreach ($staff as $s): ?>
        <option value="<?= (int)$s['front_line_id'] ?>" data-role="<?= e($s['role']) ?>" <?= $selStaff === (int)$s['front_line_id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <?= field_err($errors, 'front_line_id') ?>
  <?php endif; ?>

  <label>ตำแหน่ง</label>
  <input id="pos" readonly value="<?= $isEdit ? e($row['role']) : '' ?>" placeholder="ดึงจากหน้าที่ของเจ้าหน้าที่ภาคสนามที่เลือก">

  <p style="color:var(--muted);font-size:13px;margin-top:14px">
    <?php if ($isEdit): ?>
      การย้ายทีมจะ<b>สิ้นสุดช่วงสมาชิกในทีมเดิม</b>และเริ่มช่วงใหม่ในทีมที่เลือก ประวัติเดิมยังอยู่ครบ
    <?php else: ?>
      แสดงเฉพาะเจ้าหน้าที่ที่ยังไม่อยู่ทีมใดอยู่ (รวมสมาชิกเก่าที่ออกจากทีมแล้ว) เพราะอยู่ได้ทีมเดียวในเวลาเดียวกัน
    <?php endif; ?>
  </p>

  <div class="actions">
    <a class="btn ghost" href="<?= $backTeam ? u('team', 'show', ['id' => $backTeam]) : u('member') ?>">ยกเลิก</a>
    <button class="btn primary">บันทึก</button>
  </div>
</form>
