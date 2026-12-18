<?php
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$val = function ($v) use ($h) { return ($v === null || $v === '') ? '<span class="na">ไม่ได้ระบุ</span>' : $h($v); };
?>
<div class="form-card detail-card">
    <div class="form-card-head">
        <h2>รายละเอียด · Callers</h2>
        <a class="close" href="index.php?controller=callers&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลทั้งหมดของผู้แจ้งเหตุ <?= $h(Caller::label($caller->id)) ?></p>

    <dl class="detail">
        <dt>Caller_ID</dt><dd><strong><?= $h(Caller::label($caller->id)) ?></strong></dd>
        <dt>Name</dt><dd><?= $val($caller->name) ?></dd>
        <dt>Phone</dt><dd><?= $val($caller->phone ? Caller::phoneLabel($caller->phone) : null) ?></dd>
        <dt>Requirement (หมายเหตุ)</dt><dd><?= $val($caller->requirement) ?></dd>
        <dt>Base_ID</dt>
        <dd>
            <?php if ($caller->baseID): ?>
                <a href="index.php?controller=operating_base&amp;action=show&amp;id=<?= (int)$caller->baseID ?>"><?= $h(OperatingBase::label($caller->baseID)) ?></a>
                <div class="sub"><?= $h($caller->baseAddress) ?> · โทร <?= $h(OperatingBase::phoneLabel($caller->basePhone)) ?></div>
            <?php else: ?>
                <span class="na">ไม่ได้ระบุ</span>
            <?php endif; ?>
        </dd>
        <dt>Contact_Time</dt><dd><?= $caller->contactTime ? $h(date("d/m/Y H:i", strtotime($caller->contactTime))) : '<span class="na">ไม่ได้ระบุ</span>' ?></dd>
        <dt>Status</dt><dd><span class="badge <?= $h(Caller::statusClass($caller->status)) ?>"><?= $h($caller->status) ?></span></dd>
    </dl>

    <h3 class="detail-title">เหตุการณ์ที่เกี่ยวข้อง (Incident)</h3>
    <?php if (!$incident_list): ?>
        <p class="na">ยังไม่มีเหตุการณ์ที่เชื่อมโยง</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Incident_ID</th><th>สถานะ</th><th>ที่อยู่</th><th>ระดับน้ำ</th><th>เจ้าหน้าที่ผู้รับผิดชอบ</th></tr></thead>
                <tbody>
                <?php foreach ($incident_list as $i): ?>
                    <tr>
                        <td class="id"><?= $h(Incident::label($i['incident_id'])) ?></td>
                        <td><?= $h($i['status']) ?></td>
                        <td><?= $h($i['address']) ?></td>
                        <td><?= $h($i['water_lv']) ?></td>
                        <td><a href="index.php?controller=base_staff&amp;action=show&amp;id=<?= (int)$i['base_staff_id'] ?>"><?= $h(BaseStaff::label($i['base_staff_id'])) ?></a> · <?= $h($i['staff_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">ความต้องการที่แจ้ง (Caller_Require)</h3>
    <?php if (!$requirement_list): ?>
        <p class="na">ยังไม่มีความต้องการที่บันทึกไว้</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Requirement_ID</th><th>ประเภท</th><th>รายละเอียด</th></tr></thead>
                <tbody>
                <?php foreach ($requirement_list as $r): ?>
                    <tr>
                        <td class="id"><?= $h(sprintf("REQ-%03d", $r['requirement_id'])) ?></td>
                        <td><?= $h($r['type']) ?></td>
                        <td><?= $h($r['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <a class="btn btn-light" href="index.php?controller=callers&amp;action=index">ย้อนกลับ</a>
        <span>
            <a class="btn btn-light" href="index.php?controller=callers&amp;action=deleteConfirm&amp;id=<?= (int)$caller->id ?>">ลบ</a>
            <a class="btn btn-dark" href="index.php?controller=callers&amp;action=updateForm&amp;id=<?= (int)$caller->id ?>">แก้ไข</a>
        </span>
    </div>
</div>
