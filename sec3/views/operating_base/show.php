<?php
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$val = function ($v) use ($h) { return ($v === null || $v === '') ? '<span class="na">ไม่ได้ระบุ</span>' : $h($v); };
?>
<div class="form-card detail-card">
    <div class="form-card-head">
        <h2>รายละเอียด · Operating_Base</h2>
        <a class="close" href="index.php?controller=operating_base&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลทั้งหมดของฐานปฏิบัติการ <?= $h(OperatingBase::label($base->id)) ?></p>

    <dl class="detail">
        <dt>Base_ID</dt><dd><strong><?= $h(OperatingBase::label($base->id)) ?></strong></dd>
        <dt>Phone</dt><dd><?= $val($base->phone ? OperatingBase::phoneLabel($base->phone) : null) ?></dd>
        <dt>Address_Description</dt><dd><?= $val($base->address) ?></dd>
        <dt>เจ้าหน้าที่ประจำฐาน</dt><dd><?= count($staff_list) ?> คน</dd>
        <dt>ผู้แจ้งเหตุ</dt><dd><?= count($caller_list) ?> ราย</dd>
        <dt>เจ้าหน้าที่ภาคสนาม</dt><dd><?= count($frontline_list) ?> คน</dd>
        <dt>ยานพาหนะ</dt><dd><?= count($vehicle_list) ?> คัน</dd>
        <dt>รายการพัสดุ</dt><dd><?= count($supply_list) ?> รายการ</dd>
    </dl>

    <h3 class="detail-title">เจ้าหน้าที่ประจำฐาน (Base_Staff)</h3>
    <?php if (!$staff_list): ?>
        <p class="na">ยังไม่มีเจ้าหน้าที่ประจำฐาน</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Staff_ID</th><th>Name</th></tr></thead>
                <tbody>
                <?php foreach ($staff_list as $s): ?>
                    <tr>
                        <td class="id"><a href="index.php?controller=base_staff&amp;action=show&amp;id=<?= (int)$s['base_staff_id'] ?>"><?= $h(BaseStaff::label($s['base_staff_id'])) ?></a></td>
                        <td><?= $h($s['name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">ผู้แจ้งเหตุ (Callers)</h3>
    <?php if (!$caller_list): ?>
        <p class="na">ยังไม่มีผู้แจ้งเหตุที่สังกัดฐานนี้</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Caller_ID</th><th>Name</th><th>Phone</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($caller_list as $c): ?>
                    <tr>
                        <td class="id"><a href="index.php?controller=callers&amp;action=show&amp;id=<?= (int)$c['caller_id'] ?>"><?= $h(Caller::label($c['caller_id'])) ?></a></td>
                        <td><?= $h($c['name']) ?></td>
                        <td><?= $h(Caller::phoneLabel($c['phone_number'])) ?></td>
                        <td><span class="badge <?= $h(Caller::statusClass($c['status'])) ?>"><?= $h($c['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">เจ้าหน้าที่ภาคสนาม (Frontline_Staff)</h3>
    <?php if (!$frontline_list): ?>
        <p class="na">ยังไม่มีเจ้าหน้าที่ภาคสนาม</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Front_Line_ID</th><th>Name</th><th>Role</th></tr></thead>
                <tbody>
                <?php foreach ($frontline_list as $f): ?>
                    <tr>
                        <td class="id"><?= $h(sprintf("FLN-%03d", $f['front_line_id'])) ?></td>
                        <td><?= $h($f['name']) ?></td>
                        <td><?= $h($f['role']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">ยานพาหนะ (Vehicles)</h3>
    <?php if (!$vehicle_list): ?>
        <p class="na">ยังไม่มียานพาหนะ</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Vehicle_ID</th><th>Name</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($vehicle_list as $v): ?>
                    <tr>
                        <td class="id"><?= $h(sprintf("VEH-%03d", $v['vehicle_id'])) ?></td>
                        <td><?= $h($v['name']) ?></td>
                        <td><?= $h($v['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">พัสดุประจำฐาน (Base_Supplies)</h3>
    <?php if (!$supply_list): ?>
        <p class="na">ยังไม่มีพัสดุ</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Supply_ID</th><th>หมวดหมู่</th><th>จำนวน</th></tr></thead>
                <tbody>
                <?php foreach ($supply_list as $sp): ?>
                    <tr>
                        <td class="id"><?= $h(sprintf("SUP-%03d", $sp['base_supply_id'])) ?></td>
                        <td><?= $h($sp['category_name']) ?></td>
                        <td><?= (int)$sp['quantity'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <a class="btn btn-light" href="index.php?controller=operating_base&amp;action=index">ย้อนกลับ</a>
        <span>
            <a class="btn btn-light" href="index.php?controller=operating_base&amp;action=deleteConfirm&amp;id=<?= (int)$base->id ?>">ลบ</a>
            <a class="btn btn-dark" href="index.php?controller=operating_base&amp;action=updateForm&amp;id=<?= (int)$base->id ?>">แก้ไข</a>
        </span>
    </div>
</div>
