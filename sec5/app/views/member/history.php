<form class="toolbar" method="get" action="index.php">
  <input type="hidden" name="c" value="member">
  <input type="hidden" name="a" value="history">
  <label class="search"><?= icon('search', 18) ?><input name="q" value="<?= e($q) ?>" placeholder="ค้นหาชื่อ ตำแหน่ง หรือทีม"></label>
  <select name="team_id" onchange="this.form.submit()">
    <option value="">ทุกทีม</option>
    <?php foreach ($teams as $t): ?>
      <option value="<?= (int)$t['team_id'] ?>" <?= $teamId === (int)$t['team_id'] ? 'selected' : '' ?>><?= e($t['teamname']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn primary" type="submit">ค้นหา</button>
  <a class="btn ghost" href="<?= u('member') ?>">กลับหน้าสมาชิก</a>
</form>

<div class="card">
  <div class="head"><div class="ico"><?= icon('clock', 26) ?></div><div><h1>ประวัติสมาชิกทีม</h1><p>รายการช่วงเวลาการเป็นสมาชิกที่สิ้นสุดแล้ว (<?= count($members) ?> รายการ) · ประวัติยังคงอยู่แม้เจ้าหน้าที่ออกจากทีม</p></div></div>
  <div class="scroll"><table>
    <thead><tr><th>ทีม</th><th>เจ้าหน้าที่</th><th>ตำแหน่ง</th><th>เริ่มเป็นสมาชิก</th><th>ออกจากทีม</th><th>สถานะ</th></tr></thead>
    <tbody>
    <?php foreach ($members as $m): ?>
      <tr>
        <td><a href="<?= u('team', 'show', ['id' => $m['team_id']]) ?>"><?= e($m['teamname']) ?></a></td>
        <td><?= e($m['staff_name']) ?></td>
        <td><?= e($m['role']) ?></td>
        <td><small><?= e(fmt_dt($m['start_at'])) ?></small></td>
        <td><small><?= e(fmt_dt($m['end_at'])) ?></small></td>
        <td><span class="badge off">สิ้นสุดแล้ว</span></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$members): ?><tr><td colspan="6" class="empty">ยังไม่มีประวัติสมาชิกที่ตรงกับเงื่อนไข</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
