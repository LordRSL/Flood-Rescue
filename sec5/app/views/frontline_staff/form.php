<?php $isEdit = !empty($row['front_line_id']); ?>
<form class="card form" method="post" action="<?= u('frontline_staff', $isEdit ? 'update' : 'store') ?>">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int)$row['front_line_id'] ?>"><?php endif; ?>

  <label>ID</label>
  <input value="<?= $isEdit ? e(code('F', (int)$row['front_line_id'])) : 'สร้างอัตโนมัติ' ?>" disabled>

  <label>ชื่อ <span class="req">*</span></label>
  <input name="name" maxlength="100" required value="<?= e($old['name'] ?? $row['name'] ?? '') ?>">
  <?= field_err($errors, 'name') ?>

  <label>หน้าที่ <span class="req">*</span></label>
  <input name="role" maxlength="100" required list="roles" value="<?= e($old['role'] ?? $row['role'] ?? '') ?>">
  <datalist id="roles"><?php foreach ($roles as $r): ?><option value="<?= e($r) ?>"><?php endforeach; ?></datalist>
  <?= field_err($errors, 'role') ?>

  <label>ฐานปฏิบัติการ</label>
  <?php $selBase = (int)($old['base_id'] ?? $row['base_id'] ?? 0); ?>
  <select name="base_id">
    <option value="">— ไม่ระบุ —</option>
    <?php foreach ($bases as $b): ?>
      <option value="<?= (int)$b['base_id'] ?>" <?= $selBase === (int)$b['base_id'] ? 'selected' : '' ?>><?= e($b['label']) ?></option>
    <?php endforeach; ?>
  </select>
  <?= field_err($errors, 'base_id') ?>

  <div class="actions">
    <a class="btn ghost" href="<?= u('frontline_staff') ?>">ยกเลิก</a>
    <button class="btn primary">บันทึก</button>
  </div>
</form>
