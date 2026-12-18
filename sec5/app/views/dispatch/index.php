<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="c" value="dispatch">
  <label class="search"><?= icon('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="ค้นหาจากรหัสเหตุ ชื่อทีม หรือสถานะ"></label>
  <a class="btn primary" href="<?= u('dispatch', 'create') ?>">+ ส่งทีม</a>
</form>

<div class="list">
<?php foreach ($rows as $r): ?>
  <article class="row">
    <div class="grow">
      <strong><?= e(code('Di-', (int)$r['dispatch_team_id'])) ?> · <?= e(code('INC-', (int)$r['incident_id'])) ?></strong>
      <small><?= e($r['teamname']) ?><?= $r['type'] ? ' (' . e($r['type']) . ')' : '' ?> · ผู้สั่ง: <?= e($r['base_staff_name']) ?></small>
      <small><?= e(mb_strimwidth((string)$r['address'], 0, 70, '…')) ?> · เหตุ: <?= e($r['incident_status']) ?></small>
    </div>
    <?= dispatch_badge($r['status']) ?>
    <a class="link" href="<?= u('dispatch', 'requirements_view', ['id' => $r['dispatch_team_id']]) ?>">ดูความต้องการ</a>
    <a class="link" href="<?= u('dispatch', 'edit', ['id' => $r['dispatch_team_id']]) ?>">แก้ไข</a>
    <form method="post" action="<?= u('dispatch', 'delete') ?>" data-confirm>
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['dispatch_team_id'] ?>">
      <button class="iconbtn" title="ลบ"><?= icon('trash', 20) ?></button>
    </form>
  </article>
<?php endforeach; ?>
<?php if (!$rows): ?><p class="empty">ยังไม่มีรายการส่งทีม</p><?php endif; ?>
</div>
