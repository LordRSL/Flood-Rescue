<?php foreach ($errors as $er): ?><div class="flash err"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" action="<?= u('dispatch', 'review') ?>" id="dispatchForm">
  <?= csrf_field() ?>

  <h2>ส่วนที่ 1 : เลือก Incident</h2>
  <label class="search" style="margin-bottom:12px"><?= icon('search', 18) ?><input id="incSearch" placeholder="ค้นหารหัสเหตุหรือที่อยู่..."></label>
  <?php foreach ($incidents as $i): $code = code('INC-', (int)$i['incident_id']); ?>
    <label class="pick" data-inc="<?= e($code . ' ' . $i['address']) ?>">
      <input type="radio" name="incident_id" value="<?= (int)$i['incident_id'] ?>" data-code="<?= e($code) ?>" <?= $selIncident === (int)$i['incident_id'] ? 'checked' : '' ?>>
      <span class="grow">
        <strong><?= e($code) ?> · <?= e($i['water_lv']) ?></strong>
        <small><?= e($i['address']) ?></small>
        <small>ผู้รับผิดชอบ: <?= e($i['base_staff_name']) ?> · ส่งทีมแล้ว <?= (int)$i['active_teams'] ?> ทีม</small>
      </span>
      <?= incident_badge($i['status']) ?>
    </label>
  <?php endforeach; ?>
  <?php if (!$incidents): ?><p class="empty">ไม่มีเหตุการณ์ที่ต้องส่งทีม</p><?php endif; ?>

  <section class="card" id="requirementPanel" style="margin:16px 0" aria-live="polite">
    <h2 style="margin-top:0">ความต้องการของเหตุการณ์ (Requirement)</h2>
    <p id="requirementMessage" style="color:var(--muted)">
      <?= $selIncident > 0 ? 'ความต้องการที่เกี่ยวข้องกับเหตุการณ์นี้' : 'กรุณาเลือก Incident เพื่อดูความต้องการ' ?>
    </p>
    <div id="requirementList">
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
      <?php elseif ($selIncident > 0): ?>
        <p class="empty">เหตุการณ์นี้ยังไม่มี Requirement</p>
      <?php endif; ?>
    </div>
  </section>

  <h2>ส่วนที่ 2 : เลือก Team <small style="font-weight:400;color:var(--muted)">(เลือกได้มากกว่า 1 ทีม)</small></h2>
  <?php foreach ($teams as $t):
    $busy = $t['busy_incident'] !== null;
    $noMembers = (int)$t['member_count'] === 0;
    $disabled = $busy || $noMembers;
?>
    <label class="pick <?= $disabled ? 'disabled' : '' ?>">
  <input
    type="checkbox"
    name="team_ids[]"
    value="<?= (int)$t['team_id'] ?>"
    <?= $disabled ? 'disabled' : '' ?>
    <?= in_array((int)$t['team_id'], $selTeams, true) ? 'checked' : '' ?>
  >

  <span class="grow">
    <strong><?= e($t['teamname']) ?></strong>

    <small>
      <?= e($t['type'] ?: 'ยังไม่ระบุประเภท') ?>
      · สมาชิก <?= (int)$t['member_count'] ?> คน

      <?php if ($noMembers): ?>
        · ไม่มีสมาชิก
      <?php elseif ($busy): ?>
        · ติดภารกิจที่ <?= e(code('INC-', (int)$t['busy_incident'])) ?>
      <?php endif; ?>
    </small>
  </span>

  <?php if (!$noMembers): ?>
    <?= badge($busy) ?>
<?php endif; ?>
</label>
  <?php endforeach; ?>

  <div class="bar">
    <span id="summary">เลือกแล้ว 0 ทีม</span>
    <button class="btn primary" id="goReview" disabled>ตรวจสอบการส่งทีม →</button>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="incident_id"]');
    const list = document.getElementById('requirementList');
    const message = document.getElementById('requirementMessage');
    const endpoint = <?= json_encode(url('dispatch', 'requirements'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

    async function loadRequirements(incidentId) {
        list.replaceChildren();

        if (!incidentId) {
            message.textContent = 'กรุณาเลือก Incident เพื่อดูความต้องการ';
            return;
        }

        message.textContent = 'กำลังโหลด Requirement...';

        try {
            const response = await fetch(
                endpoint + '&incident_id=' + encodeURIComponent(incidentId),
                { headers: { 'Accept': 'application/json' }, cache: 'no-store' }
            );
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'โหลดข้อมูลไม่สำเร็จ');
            }

            const requirements = data.requirements || [];
            if (requirements.length === 0) {
                message.textContent = 'เหตุการณ์นี้ยังไม่มี Requirement';
                return;
            }

            message.textContent = 'พบ Requirement ทั้งหมด ' + requirements.length + ' รายการ';

            requirements.forEach(function (r) {
                const item = document.createElement('div');
                item.className = 'pick';

                const content = document.createElement('span');
                content.className = 'grow';

                const title = document.createElement('strong');
                title.textContent = r.type || 'ไม่ระบุประเภท';

                const description = document.createElement('small');
                description.textContent = r.description || '-';

                const source = document.createElement('small');
                source.style.color = 'var(--muted)';
                source.textContent = 'แหล่งข้อมูล: ' + (r.sources || '-');

                content.append(title, description, source);
                item.append(content);
                list.append(item);
            });
        } catch (error) {
            message.textContent = error.message || 'ไม่สามารถโหลด Requirement ได้ กรุณาลองใหม่';
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            loadRequirements(this.value);
        });
    });

    const selected = document.querySelector('input[name="incident_id"]:checked');
    if (selected) {
        loadRequirements(selected.value);
    }
});
</script>
