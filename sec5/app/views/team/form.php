<?php $isEdit = !empty($team['team_id']); ?>
<form class="card form" method="post" action="<?= u('team', $isEdit ? 'update' : 'store') ?>">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$team['team_id'] ?>"><?php endif; ?>

  <label>รหัสทีม</label>
  <input value="<?= $isEdit ? e(code('T', (int)$team['team_id'])) : 'สร้างอัตโนมัติ' ?>" disabled>

  <label>ชื่อทีม <span class="req">*</span></label>
  <input name="teamname" maxlength="50" required value="<?= e($old['teamname'] ?? $team['teamname'] ?? '') ?>">
  <?= field_err($errors, 'teamname') ?>

  <label>ประเภททีม <span class="req">*</span></label>
  <?php $selType = $old['type'] ?? $team['type'] ?? ''; ?>
  <select name="type" required>
    <option value="">— เลือกประเภททีม —</option>
    <?php foreach (TeamModel::TYPES as $tp): ?>
      <option <?= $selType === $tp ? 'selected' : '' ?>><?= e($tp) ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'type') ?>

  <div class="actions">
    <a class="btn ghost" href="<?= u('team') ?>">ยกเลิก</a>
    <button class="btn primary">บันทึก</button>
  </div>
</form>
