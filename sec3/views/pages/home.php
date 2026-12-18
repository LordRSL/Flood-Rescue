<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="page-head">
    <h1>ภาพรวมระบบ</h1>
    <p class="subtitle">ข้อมูลโดยรวมของฐานปฏิบัติการ เจ้าหน้าที่ประจำฐาน และผู้แจ้งเหตุ</p>
</div>

<div class="stat-grid">
    <a class="stat-card" href="index.php?controller=operating_base&amp;action=index">
        <span class="stat-label">ฐานปฏิบัติการ</span>
        <span class="stat-value"><?= (int)$totals['bases'] ?></span>
        <span class="stat-note">Operating_Base</span>
    </a>
    <a class="stat-card" href="index.php?controller=base_staff&amp;action=index">
        <span class="stat-label">เจ้าหน้าที่ประจำฐาน</span>
        <span class="stat-value"><?= (int)$totals['staff'] ?></span>
        <span class="stat-note">Base_Staff</span>
    </a>
    <a class="stat-card" href="index.php?controller=callers&amp;action=index">
        <span class="stat-label">ผู้แจ้งเหตุ</span>
        <span class="stat-value"><?= (int)$totals['callers'] ?></span>
        <span class="stat-note">รอโทรกลับ <?= (int)$totals['pending'] ?> · ไม่ระบุฐาน <?= (int)$totals['no_base'] ?></span>
    </a>
</div>

<div class="panel-grid">
    <section class="panel">
        <h3>ผู้แจ้งเหตุตามสถานะ</h3>
        <?php if (!$status_list): ?>
            <p class="empty">ยังไม่มีข้อมูล</p>
        <?php else: ?>
            <ul class="status-list">
                <?php foreach ($status_list as $s): ?>
                    <li><span class="badge <?= $h(Caller::statusClass($s['status'])) ?>"><?= $h($s['status']) ?></span><strong><?= (int)$s['n'] ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel panel-wide">
        <h3>สรุปรายฐานปฏิบัติการ</h3>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Base_ID</th><th>ที่ตั้ง</th><th>โทรศัพท์</th><th>เจ้าหน้าที่</th><th>ผู้แจ้งเหตุ</th></tr></thead>
                <tbody>
                <?php foreach ($base_list as $b): ?>
                    <tr>
                        <td class="id"><?= $h(OperatingBase::label($b['base_id'])) ?></td>
                        <td><?= $h(mb_strimwidth((string)$b['address_description'], 0, 50, '…', 'UTF-8')) ?></td>
                        <td><?= $h(OperatingBase::phoneLabel($b['phone'])) ?></td>
                        <td><?= (int)$b['staff_count'] ?></td>
                        <td><?= (int)$b['caller_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$base_list): ?><tr><td colspan="5" class="empty">ยังไม่มีข้อมูล</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="panel-grid two">
    <section class="panel">
        <h3>ผู้แจ้งเหตุล่าสุด</h3>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Caller_ID</th><th>Name</th><th>Base_ID</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($last_callers as $c): ?>
                    <tr>
                        <td class="id"><?= $h(Caller::label($c['caller_id'])) ?></td>
                        <td><?= $h($c['name']) ?></td>
                        <td><?= $h(OperatingBase::label($c['base_id'])) ?></td>
                        <td><span class="badge <?= $h(Caller::statusClass($c['status'])) ?>"><?= $h($c['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$last_callers): ?><tr><td colspan="4" class="empty">ยังไม่มีข้อมูล</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h3>เจ้าหน้าที่ประจำฐานล่าสุด</h3>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Staff_ID</th><th>Name</th><th>Base_ID</th></tr></thead>
                <tbody>
                <?php foreach ($last_staff as $s): ?>
                    <tr>
                        <td class="id"><?= $h(BaseStaff::label($s['base_staff_id'])) ?></td>
                        <td><?= $h($s['name']) ?></td>
                        <td><?= $h(OperatingBase::label($s['base_id'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$last_staff): ?><tr><td colspan="3" class="empty">ยังไม่มีข้อมูล</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
