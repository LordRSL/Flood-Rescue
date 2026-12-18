<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="c" value="team">
  <label class="search"><?= icon('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="ค้นหาชื่อทีม ประเภท หรือรหัสทีม"></label>
  <a class="btn primary" href="<?= u('team', 'create') ?>">+ สร้างทีม</a>
</form>

<div class="list">
<?php foreach ($teams as $t): ?>
  <article class="row">
    <a class="ico" href="<?= u('team', 'show', ['id' => $t['team_id']]) ?>"><?= team_icon($t['type']) ?></a>
    <div class="grow">
      <strong><a href="<?= u('team', 'show', ['id' => $t['team_id']]) ?>"><?= e($t['teamname']) ?></a></strong>
      <small><?= e(code('T', (int)$t['team_id'])) ?> · ประเภท: <?= e($t['type'] ?: 'ยังไม่ระบุ') ?> · สมาชิก <?= (int)$t['member_count'] ?> คน</small>
    </div>
    <?= badge((bool)$t['is_busy']) ?>
    <a class="link" href="<?= u('team', 'edit', ['id' => $t['team_id']]) ?>">แก้ไข</a>
    <form method="post" action="<?= u('team', 'delete') ?>" data-confirm>
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$t['team_id'] ?>">
      <button class="iconbtn" title="ลบ"><?= icon('trash', 20) ?></button>
    </form>
  </article>
<?php endforeach; ?>
<?php if (!$teams): ?><p class="empty">ไม่พบข้อมูลทีม</p><?php endif; ?>
</div>
