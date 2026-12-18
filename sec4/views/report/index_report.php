<div class="page-head">
    <h1>รายงานผลการปฏิบัติงาน (Report)</h1>
    <a class="btn primary" href="<?php echo h(url('report', 'newReport')); ?>">+ เพิ่มรายงาน</a>
</div>
<?php if ($message != '') { echo "<div class='flash " . h($type) . "'>" . h($message) . "</div>"; } ?>

<form class="search" method="POST" action="" role="search">
    <input type="search" name="key" value="<?php echo h($key); ?>" placeholder="ค้นหาจากรายละเอียด ผู้รายงาน ทีม หรือความต้องการ" aria-label="ค้นหา">
    <input type="hidden" name="controller" value="report">
    <button class="btn primary" type="submit" name="action" value="search">ค้นหา</button>
    <?php if ($key != '') { ?>
        <a class="btn" href="<?php echo h(url('report', 'index')); ?>">ล้างการค้นหา</a>
        <span class="found">พบ <?php echo count($report_list); ?> รายการ</span>
    <?php } ?>
</form>

<?php if (count($report_list) == 0) { ?>
    <p class="empty"><?php echo ($key != '') ? 'ไม่พบข้อมูลที่ตรงกับ “' . h($key) . '”' : 'ยังไม่มีรายงาน กด “เพิ่มรายงาน” เพื่อเริ่มต้น'; ?></p>
<?php } else { ?>
<div class="table-wrap">
<table>
    <thead><tr><th>รหัส</th><th>รายละเอียด</th><th>ผู้รายงาน</th><th>ทีม / เหตุการณ์</th><th>ความต้องการ</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($report_list as $report) { ?>
        <tr>
            <td><?php echo h($report->id); ?></td>
            <td><?php echo h(short($report->detail, 80)); ?></td>
            <td><?php echo h($report->staffName); ?></td>
            <td><?php echo h($report->teamName); ?> / #<?php echo (int) $report->incidentID; ?></td>
            <td><?php echo h($report->reqType); ?></td>
            <td class="act">
                <a class="btn sm" href="<?php echo h(url('report', 'show', array('id' => $report->id))); ?>">ดู</a>
                <a class="btn sm" href="<?php echo h(url('report', 'updateForm', array('id' => $report->id))); ?>">แก้ไข</a>
                <a class="btn sm danger" href="<?php echo h(url('report', 'deleteConfirm', array('id' => $report->id))); ?>">ลบ</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
