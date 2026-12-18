<div class="card">
  <h2 style="margin-top:0">ความต้องการของเหตุการณ์</h2>

  <p>
    <b><?= e(code('Di-', (int)$row['dispatch_team_id'])) ?></b>
    · <b><?= e(code('INC-', (int)$row['incident_id'])) ?></b><br>
    <?= e($row['teamname']) ?><?= !empty($row['type']) ? ' (' . e($row['type']) . ')' : '' ?><br>
    <small style="color:var(--muted)">
      <?= e($row['address']) ?> · ระดับน้ำ: <?= e($row['water_lv']) ?>
    </small><br>
    <small style="color:var(--muted)">
      ผู้สั่งส่ง: <?= e($row['base_staff_name']) ?> · สถานะเหตุการณ์: <?= e($row['incident_status']) ?>
    </small>
  </p>

  <h3>Requirement จากผู้แจ้งเหตุและ Report</h3>
  <p style="color:var(--muted)">
    แสดงความต้องการทั้งหมดของ Incident นี้ โดยรวมรายการที่ซ้ำกันแล้ว
    ข้อมูลชุดเดียวกันนี้ใช้ประกอบการเลือกยานพาหนะและเสบียงของทุกทีมในเหตุการณ์เดียวกัน
  </p>

  <?php if (!empty($requirements)): ?>
    <div class="list">
      <?php foreach ($requirements as $r): ?>
        <div class="row">
          <div class="grow">
            <strong><?= e($r['type'] ?: 'ไม่ระบุประเภท') ?></strong>
            <small><?= e($r['description'] ?: '-') ?></small>
            <small>แหล่งข้อมูล: <?= e($r['sources'] ?: '-') ?></small>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="empty">Incident นี้ยังไม่มี Requirement จากผู้แจ้งเหตุหรือ Report</p>
  <?php endif; ?>

  <div class="actions" style="margin-top:16px">
    <a class="btn ghost" href="<?= u('dispatch', 'index') ?>">กลับไปรายการส่งทีม</a>
  </div>
</div>
