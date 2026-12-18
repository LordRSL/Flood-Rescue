<div class="card">
  <div class="head">
    <div class="ico"><?= team_icon($team['type']) ?></div>
    <div>
      <h1><?= e($team['teamname']) ?> <?= badge((bool)$team['is_busy']) ?></h1>
      <p><?= e(code('T', (int)$team['team_id'])) ?> · <?= e($team['type'] ?: 'ยังไม่ระบุประเภท') ?> · สมาชิกในชุดปฏิบัติการ</p>
    </div>
    <a class="link" style="margin-left:auto" href="<?= u('team', 'edit', ['id' => $team['team_id']]) ?>">แก้ไขชื่อทีม</a>
  </div>

  <div class="tabs">
    <button type="button" class="active" data-tab="members">สมาชิกทีม(<?= count($members) ?>)</button>
    <button type="button" data-tab="past">ประวัติสมาชิก(<?= count($past) ?>)</button>
    <button type="button" data-tab="organizers">ผู้จัดทีม(<?= count($organizers) ?>)</button>
  </div>

  <div data-panel="members">
    <div class="list">
    <?php foreach ($members as $m): ?>
      <article class="row">
        <?= icon('user', 24) ?>
        <div class="grow"><strong><?= e($m['name']) ?></strong><small><?= e($m['role']) ?> · <?= e(code('F', (int)$m['front_line_id'])) ?></small></div>
        <?= badge((bool)$m['is_busy']) ?>
        <a class="link" href="<?= u('member', 'edit', ['id' => $m['member_id'], 'back_team' => $team['team_id']]) ?>">ย้ายทีม</a>
        <form method="post" action="<?= u('member', 'leave') ?>" data-confirm="ต้องการนำสมาชิกคนนี้ออกจากทีมใช่หรือไม่ (ประวัติยังอยู่)">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$m['member_id'] ?>">
          <input type="hidden" name="back_team" value="<?= (int)$team['team_id'] ?>">
          <button class="iconbtn" title="นำออกจากทีม"><?= icon('trash', 20) ?></button>
        </form>
      </article>
    <?php endforeach; ?>
    <?php if (!$members): ?><p class="empty">ทีมนี้ยังไม่มีสมาชิก</p><?php endif; ?>
    </div>
  </div>

  <div data-panel="past" hidden>
    <p style="color:var(--muted);margin-top:0">สมาชิกที่ออกจากทีมนี้แล้ว — เก็บประวัติไว้ และกลับเข้าทีมเดิมหรือทีมใหม่ได้ภายหลัง</p>
    <div class="list">
    <?php foreach ($past as $p): ?>
      <article class="row">
        <?= icon('user', 24) ?>
        <div class="grow"><strong><?= e($p['name']) ?></strong><small><?= e($p['role']) ?> · <?= e(fmt_dt($p['start_at'])) ?> – <?= e(fmt_dt($p['end_at'])) ?></small></div>
        <a class="link" href="<?= u('member', 'create', ['front_line_id' => $p['front_line_id'], 'team_id' => $team['team_id'], 'back_team' => $team['team_id']]) ?>">กลับเข้าทีม</a>
      </article>
    <?php endforeach; ?>
    <?php if (!$past): ?><p class="empty">ยังไม่มีประวัติสมาชิกที่ออกจากทีม</p><?php endif; ?>
    </div>
  </div>

  <div data-panel="organizers" hidden>
    <p style="color:var(--muted);margin-top:0">ผู้จัดทีม = <b>base_Staff</b> ที่สั่งส่งทีมนี้ไปเหตุการณ์ (ดูจาก dispatch_Team) — ไม่ใช่สมาชิกในทีม</p>
    <div class="list">
    <?php foreach ($organizers as $o): ?>
      <article class="row">
        <?= icon('mail', 24) ?>
        <div class="grow"><strong><?= e($o['name']) ?></strong><small><?= e(code('BAS-', (int)$o['base_staff_id'])) ?> · ใบสั่งการ <?= e(code('Di-', (int)$o['dispatch_team_id'])) ?> · <?= e(code('INC-', (int)$o['incident_id'])) ?></small></div>
        <?= dispatch_badge($o['status']) ?>
      </article>
    <?php endforeach; ?>
    <?php if (!$organizers): ?><p class="empty">ทีมนี้ยังไม่เคยถูกส่งปฏิบัติการ</p><?php endif; ?>
    </div>
  </div>
</div>

<p><a class="btn wide" href="<?= u('member', 'create', ['team_id' => $team['team_id'], 'back_team' => $team['team_id']]) ?>"><?= icon('userplus', 20) ?> เพิ่มสมาชิกเข้าทีม</a></p>
<p><a class="link" href="<?= u('team') ?>">← กลับรายการทีม</a></p>
