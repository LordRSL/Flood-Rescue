<?php
/*
 * หน้ารายการเบิกเสบียง: ค้นหา, กรองตามทีม, ตาราง (รหัส DS-xxx, ทีม, ฐาน, ประเภท, จำนวน), ปุ่มแก้ไข/ลบ, แบ่งหน้า
 * ตัวแปรที่รับ: $rows, $pg, $teams, $q, $team
 */
?>
<div class="dispatch-supply-page">
<div class="page-head">
    <div>
        <h1>Dispatch Supply</h1>
        <p>การเบิกเสบียงให้ทีมปฏิบัติการ</p>
    </div>
    <div class="actions">
        <a class="btn" href="<?= e(url('dispatch_supply', 'create')) ?>"><?= icon('plus') ?> บันทึกการเบิกเสบียง</a>
    </div>
</div>

<form class="filters" method="get" action="<?= e(BASE_URL) ?>/index.php">
    <input type="hidden" name="c" value="dispatch_supply">
    <label class="field grow"><span>ค้นหารายการเบิก</span>
        <span class="with-icon"><?= icon('search') ?>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="รหัสการเบิก ประเภทเสบียง หรือที่ตั้งฐาน">
        </span>
    </label>
    <label class="field"><span>ใบสั่งการ / ทีมปฏิบัติการ</span>
        <select name="team" onchange="this.form.submit()">
            <option value="0">ทั้งหมด</option>
            <?php foreach ($teams as $t): ?>
                <option value="<?= (int)$t['dispatch_team_id'] ?>" <?= $team === (int)$t['dispatch_team_id'] ? 'selected' : '' ?>><?= e($t['label']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
</form>

<section class="card">
    <div class="card-head">
        <h2>รายการเบิกเสบียง</h2>
        <span class="meta"><?= (int)$pg['total'] ?> รายการ</span>
    </div>
    <?php if (!$rows): ?>
        <div class="empty">ยังไม่มีรายการเบิก กด "บันทึกการเบิกเสบียง" เมื่อทีมรับเสบียงจากฐาน</div>
    <?php else: ?>
    <div class="table-wrap">
    <table class="data dispatch-data">
        <colgroup>
            <col class="col-dispatch-id">
            <col class="col-dispatch-team">
            <col class="col-dispatch-base">
            <col class="col-dispatch-category">
            <col class="col-dispatch-quantity">
            <col class="col-dispatch-actions">
        </colgroup>
        <thead><tr><th>รหัสการเบิก</th><th>เวลาที่เบิก</th><th>ใบสั่งการ / ทีม</th><th>เบิกจากฐาน</th><th>ประเภทเสบียง</th><th class="num">จำนวน</th><th>จัดการ</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td class="strong nw"><?= e(code('DS', $r['dispatch_supply_id'])) ?></td>
                <td class="nw"><?= e(fmt_date($r['issued_at'] ?? $r['dispatched_at'] ?? null)) ?></td>
                <td class="dispatch-team-cell">
                    <b><?= e(code('DT', $r['dispatch_team_id'])) ?></b>
                    <?php if (!empty($r['team_name'])): ?><small class="muted"><?= e($r['team_name']) ?></small><?php endif; ?>
                    <?php if (!empty($r['incident_address'])): ?><small class="muted dispatch-incident">เหตุ: <?= e($r['incident_address']) ?></small><?php endif; ?>
                </td>
                <td class="dispatch-base-cell">
                    <b><?= e(code('OB', $r['base_id'], 2)) ?></b>
                    <?php if (!empty($r['base_name'])): ?><small class="muted"><?= e($r['base_name']) ?></small><?php endif; ?>
                </td>
                <td class="strong"><?= e($r['category_name']) ?></td>
                <td class="num"><?= fmt_int($r['quantity']) ?></td>
                <td>
                    <div class="row-actions">
                        <a class="link-btn" href="<?= e(url('dispatch_supply', 'edit', ['id' => $r['dispatch_supply_id']])) ?>"><?= icon('edit') ?> แก้ไขข้อมูล</a>
                        <form method="post" action="<?= e(url('dispatch_supply', 'delete', ['id' => $r['dispatch_supply_id']])) ?>"
                              onsubmit="return confirm('ลบรายการเบิกนี้ใช่หรือไม่? จำนวนที่เบิกจะถูกคืนเข้าเสบียงของฐาน')">
                            <?= csrf_field() ?>
                            <button class="link-btn del" type="submit"><?= icon('trash') ?> ลบ</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php include __DIR__ . '/../layout/pager.php'; ?>
    <?php endif; ?>
</section>
</div>
