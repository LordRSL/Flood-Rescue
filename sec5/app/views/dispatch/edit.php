<form class="card form" method="post" action="<?= u('dispatch', 'update') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= (int)$row['dispatch_team_id'] ?>">
  <h2 style="margin:0"><?= e(code('Di-', (int)$row['dispatch_team_id'])) ?></h2>

  <label>เหตุการณ์ <span class="req">*</span></label>
  <select name="incident_id" required>
    <?php foreach ($incidents as $i): ?>
      <option value="<?= (int)$i['incident_id'] ?>" <?= (int)$old['incident_id'] === (int)$i['incident_id'] ? 'selected' : '' ?>>
        <?= e(code('INC-', (int)$i['incident_id'])) ?> · <?= e(mb_strimwidth((string)$i['address'], 0, 40, '…')) ?> (<?= e($i['status']) ?>)
      </option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'incident_id') ?>

  <label>ทีม <span class="req">*</span></label>
  <select name="team_id" required>
    <?php foreach ($teams as $t): ?>
      <option value="<?= (int)$t['team_id'] ?>" <?= (int)$old['team_id'] === (int)$t['team_id'] ? 'selected' : '' ?>><?= e($t['teamname']) ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'team_id') ?>

  <label>สถานะ <span class="req">*</span></label>
  <select name="status" required>
    <?php foreach ($statuses as $s): ?>
      <option <?= ($old['status'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'status') ?>
  <p style="color:var(--muted);font-size:13px">ผู้สั่งส่งจะเปลี่ยนตามเจ้าหน้าที่ศูนย์ที่รับผิดชอบเหตุการณ์ที่เลือกโดยอัตโนมัติ</p>

  <div class="actions">
    <a class="btn ghost" href="<?= u('dispatch') ?>">ยกเลิก</a>
    <button class="btn primary">บันทึก</button>
  </div>
</form>
