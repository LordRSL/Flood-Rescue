<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="c" value="frontline_staff">
  <label class="search"><?= icon('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="ค้นหาจากชื่อ หน้าที่ หรือ ID"></label>
  <a class="btn primary" href="<?= u('frontline_staff', 'create') ?>">+ เพิ่มเจ้าหน้าที่</a>
</form>

<div class="list">
<?php foreach ($staff as $s): ?>
  <article class="row">
    <div class="grow">
      <strong><?= e($s['name']) ?></strong>
      <small><?= e($s['role']) ?> · <?= e(code('F', (int)$s['front_line_id'])) ?> ·
        <?= $s['teams'] ? e($s['teams']) : 'ยังไม่สังกัดทีม' ?></small>
    </div>
    <?= badge((bool)$s['is_busy']) ?>
    <a class="link" href="<?= u('frontline_staff', 'edit', ['id' => $s['front_line_id']]) ?>">แก้ไข</a>
    <form method="post" action="<?= u('frontline_staff', 'delete') ?>" data-confirm>
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['front_line_id'] ?>">
      <button class="iconbtn" title="ลบ"><?= icon('trash', 20) ?></button>
    </form>
  </article>
<?php endforeach; ?>
<?php if (!$staff): ?><p class="empty">ไม่พบข้อมูลเจ้าหน้าที่</p><?php endif; ?>
</div>
