<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="c" value="member">
  <label class="search"><?= icon('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="ค้นหาชื่อ ตำแหน่ง หรือทีม"></label>
  <select name="team_id" onchange="this.form.submit()">
    <option value="">ทุกทีม</option>
    <?php foreach ($teams as $t): ?>
      <option value="<?= (int)$t['team_id'] ?>" <?= $teamId === (int)$t['team_id'] ? 'selected' : '' ?>><?= e($t['teamname']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="scope" onchange="this.form.submit()">
    <option value="active" <?= $scope === 'active' ? 'selected' : '' ?>>ยังอยู่ในทีม</option>
    <option value="ended"  <?= $scope === 'ended'  ? 'selected' : '' ?>>ออกจากทีมแล้ว (ประวัติ)</option>
    <option value="all"    <?= $scope === 'all'    ? 'selected' : '' ?>>ทั้งหมด</option>
  </select>
  <a class="btn ghost" href="<?= u('member', 'history', $teamId ? ['team_id' => $teamId] : []) ?>">ดูประวัติสมาชิก</a>
  <a class="btn primary" href="<?= u('member', 'create', $teamId ? ['team_id' => $teamId] : []) ?>">+ เพิ่มสมาชิก</a>
</form>

<div class="card">
  <div class="head"><div class="ico"><?= icon('user', 26) ?></div><div><h1>สมาชิกทั้งหมด</h1><p>สมาชิกในทีม (<?= count($members) ?> รายการ) · เจ้าหน้าที่อยู่ได้ทีมเดียวในเวลาเดียวกัน</p></div></div>
  <div class="scroll"><table>
    <thead><tr><th>ทีม</th><th>เจ้าหน้าที่</th><th>ตำแหน่ง</th><th>ช่วงเวลา</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($members as $m): $active = $m['end_at'] === null; ?>
      <tr>
        <td><a href="<?= u('team', 'show', ['id' => $m['team_id']]) ?>"><?= e($m['teamname']) ?></a></td>
        <td><?= e($m['staff_name']) ?></td>
        <td><?= e($m['role']) ?></td>
        <td><small><?= e(fmt_dt($m['start_at'])) ?> – <?= $active ? '<b>ปัจจุบัน</b>' : e(fmt_dt($m['end_at'])) ?></small></td>
        <td style="white-space:nowrap">
          <?php if ($active): ?>
            <a class="link" href="<?= u('member', 'edit', ['id' => $m['member_id']]) ?>">ย้ายทีม</a>
            <form method="post" action="<?= u('member', 'leave') ?>" data-confirm="ต้องการนำสมาชิกคนนี้ออกจากทีมใช่หรือไม่ (ประวัติยังอยู่)" style="display:inline">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['member_id'] ?>">
              <button class="iconbtn" title="นำออกจากทีม" style="display:inline-flex;vertical-align:middle"><?= icon('trash', 18) ?></button>
            </form>
          <?php else: ?>
            <span class="badge off">ออกแล้ว</span>
            <a class="link" href="<?= u('member', 'create', ['front_line_id' => $m['front_line_id']]) ?>">กลับเข้าทีม</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$members): ?><tr><td colspan="5" class="empty">ไม่พบข้อมูลสมาชิก</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
