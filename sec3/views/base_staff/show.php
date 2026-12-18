<?php
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$val = function ($v) use ($h) { return ($v === null || $v === '') ? '<span class="na">ไม่ได้ระบุ</span>' : $h($v); };
?>
<div class="form-card detail-card">
    <div class="form-card-head">
        <h2>รายละเอียด · Base_Staff</h2>
        <a class="close" href="index.php?controller=base_staff&amp;action=index" aria-label="ปิด">×</a>
    </div>
    <p class="muted">ข้อมูลทั้งหมดของเจ้าหน้าที่ประจำฐาน <?= $h(BaseStaff::label($staff->id)) ?></p>

    <dl class="detail">
        <dt>Staff_ID</dt><dd><strong><?= $h(BaseStaff::label($staff->id)) ?></strong></dd>
        <dt>Name</dt><dd><?= $val($staff->name) ?></dd>
        <dt>Base_ID</dt>
        <dd>
            <a href="index.php?controller=operating_base&amp;action=show&amp;id=<?= (int)$staff->baseID ?>"><?= $h(OperatingBase::label($staff->baseID)) ?></a>
            <div class="sub"><?= $h($staff->baseAddress) ?> · โทร <?= $h(OperatingBase::phoneLabel($staff->basePhone)) ?></div>
        </dd>
        <dt>เหตุการณ์ที่รับผิดชอบ</dt><dd><?= count($incident_list) ?> รายการ</dd>
        <dt>การจัดทีมออกปฏิบัติการ</dt><dd><?= (int)$dispatchCount ?> ครั้ง</dd>
        <dt>รายงาน</dt><dd><?= count($report_list) ?> ฉบับ</dd>
    </dl>

    <h3 class="detail-title">เหตุการณ์ที่รับผิดชอบ (Incident)</h3>
    <?php if (!$incident_list): ?>
        <p class="na">ยังไม่มีเหตุการณ์ที่รับผิดชอบ</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Incident_ID</th><th>สถานะ</th><th>ที่อยู่</th><th>ระดับน้ำ</th><th>ผู้แจ้งเหตุ</th></tr></thead>
                <tbody>
                <?php foreach ($incident_list as $i): ?>
                    <tr>
                        <td class="id"><?= $h(Incident::label($i['incident_id'])) ?></td>
                        <td><?= $h($i['status']) ?></td>
                        <td><?= $h($i['address']) ?></td>
                        <td><?= $h($i['water_lv']) ?></td>
                        <td><a href="index.php?controller=callers&amp;action=show&amp;id=<?= (int)$i['caller_id'] ?>"><?= $h(Caller::label($i['caller_id'])) ?></a> · <?= $h($i['caller_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h3 class="detail-title">รายงาน (Report)</h3>
    <?php if (!$report_list): ?>
        <p class="na">ยังไม่มีรายงาน</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Report_ID</th><th>Dispatch_Team</th><th>รายละเอียด</th></tr></thead>
                <tbody>
                <?php foreach ($report_list as $r): ?>
                    <tr>
                        <td class="id"><?= $h(sprintf("RPT-%03d", $r['report_id'])) ?></td>
                        <td><?= $h(sprintf("DSP-%03d", $r['dispatch_team_id'])) ?></td>
                        <td class="wrap"><?= $h($r['report_detail']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="form-actions">
        <a class="btn btn-light" href="index.php?controller=base_staff&amp;action=index">ย้อนกลับ</a>
        <span>
            <a class="btn btn-light" href="index.php?controller=base_staff&amp;action=deleteConfirm&amp;id=<?= (int)$staff->id ?>">ลบ</a>
            <a class="btn btn-dark" href="index.php?controller=base_staff&amp;action=updateForm&amp;id=<?= (int)$staff->id ?>">แก้ไข</a>
        </span>
    </div>
</div>
