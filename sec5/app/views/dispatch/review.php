<div class="card">
  <h2 style="margin-top:0">ตรวจสอบการส่งทีม</h2>
  <p><b><?= e(code('INC-', (int)$incident['incident_id'])) ?></b> <?= incident_badge($incident['status']) ?><br>
     <?= e($incident['address']) ?><br>
     <small style="color:var(--muted)"><?= e($incident['water_lv']) ?> · ผู้สั่งส่ง: <?= e($incident['base_staff_name']) ?> (<?= e(code('BAS-', (int)$incident['base_staff_id'])) ?>)</small></p>

  <section class="card" style="margin:16px 0">
    <h3 style="margin-top:0">ความต้องการของเหตุการณ์ (Requirement)</h3>
    <?php if (!empty($requirements)): ?>
      <?php foreach ($requirements as $r): ?>
        <div class="pick">
          <span class="grow">
            <strong><?= e($r['type'] ?: 'ไม่ระบุประเภท') ?></strong>
            <small><?= e($r['description'] ?: '-') ?></small>
            <small style="color:var(--muted)">แหล่งข้อมูล: <?= e($r['sources']) ?></small>
          </span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="empty">เหตุการณ์นี้ยังไม่มี Requirement</p>
    <?php endif; ?>
  </section>

  <p><b>ทีมที่จะส่ง (<?= count($picked) ?> ทีม)</b></p>
  <ul>
    <?php foreach ($picked as $t): ?><li><?= e($t['teamname']) ?><?= $t['type'] ? ' (' . e($t['type']) . ')' : '' ?></li><?php endforeach; ?>
  </ul>
  <p style="color:var(--muted)">สถานะเริ่มต้นของใบสั่งการแต่ละใบ: <b>ส่งออกแล้ว</b> (เปลี่ยนภายหลังได้ที่หน้าแก้ไข)</p>

  <form method="post" action="<?= u('dispatch', 'store') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="incident_id" value="<?= (int)$incident['incident_id'] ?>">
    <?php foreach ($picked as $t): ?><input type="hidden" name="team_ids[]" value="<?= (int)$t['team_id'] ?>"><?php endforeach; ?>
    <div class="actions">
      <a class="btn ghost" href="javascript:history.back()">ย้อนกลับ</a>
      <button class="btn primary">ยืนยันการส่งทีม</button>
    </div>
  </form>
</div>
