<div class="page-head">
    <h1>เหตุการณ์ (Incident)</h1>
    <a class="btn primary" href="<?php echo h(url('incident', 'newIncident')); ?>">+ เพิ่มเหตุการณ์</a>
</div>
<?php if ($message != '') { echo "<div class='flash " . h($type) . "'>" . h($message) . "</div>"; } ?>

<form class="search" method="POST" action="" role="search">
    <input type="search" name="key" value="<?php echo h($key); ?>" placeholder="ค้นหาจากที่อยู่ ระดับน้ำ สถานะ ผู้แจ้งเหตุ หรือผู้รับเรื่อง" aria-label="ค้นหา">
    <input type="hidden" name="controller" value="incident">
    <button class="btn primary" type="submit" name="action" value="search">ค้นหา</button>
    <?php if ($key != '') { ?>
        <a class="btn" href="<?php echo h(url('incident', 'index')); ?>">ล้างการค้นหา</a>
        <span class="found">พบ <?php echo count($incident_list); ?> รายการ</span>
    <?php } ?>
</form>

<?php if (count($incident_list) == 0) { ?>
    <p class="empty"><?php echo ($key != '') ? 'ไม่พบข้อมูลที่ตรงกับ “' . h($key) . '”' : 'ยังไม่มีเหตุการณ์ กด “เพิ่มเหตุการณ์” เพื่อเริ่มต้น'; ?></p>
<?php } else { ?>
<div class="table-wrap">
<table>
    <thead><tr><th>รหัส</th><th>สถานะ</th><th>ที่อยู่</th><th>ระดับน้ำ</th><th>ผู้แจ้งเหตุ</th><th>ผู้รับเรื่อง</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($incident_list as $incident) { ?>
        <tr>
            <td><?php echo h($incident->id); ?></td>
            <td><span class="badge <?php echo h(status_class($incident->status)); ?>"><?php echo h($incident->status); ?></span></td>
            <td><?php echo h(short($incident->address, 60)); ?></td>
            <td><?php echo h($incident->waterLv); ?></td>
            <td><?php echo h($incident->callerName ?: 'ไม่ระบุผู้แจ้งเหตุ'); ?></td>
            <td><?php echo h($incident->staffName); ?></td>
            <td class="act">
                <a class="btn sm" href="<?php echo h(url('incident', 'show', array('id' => $incident->id))); ?>">ดู</a>
                <a class="btn sm" href="<?php echo h(url('incident', 'updateForm', array('id' => $incident->id))); ?>">แก้ไข</a>
                <a class="btn sm danger" href="<?php echo h(url('incident', 'deleteConfirm', array('id' => $incident->id))); ?>">ลบ</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
