<div class="page-head">
    <h1>ความต้องการ (Requirement)</h1>
    <a class="btn primary" href="<?php echo h(url('requirement', 'newRequirement')); ?>">+ เพิ่มความต้องการ</a>
</div>
<?php if ($message != '') { echo "<div class='flash " . h($type) . "'>" . h($message) . "</div>"; } ?>

<form class="search" method="POST" action="" role="search">
    <input type="search" name="key" value="<?php echo h($key); ?>" placeholder="ค้นหาจากประเภทหรือรายละเอียด" aria-label="ค้นหา">
    <input type="hidden" name="controller" value="requirement">
    <button class="btn primary" type="submit" name="action" value="search">ค้นหา</button>
    <?php if ($key != '') { ?>
        <a class="btn" href="<?php echo h(url('requirement', 'index')); ?>">ล้างการค้นหา</a>
        <span class="found">พบ <?php echo count($requirement_list); ?> รายการ</span>
    <?php } ?>
</form>

<?php if (count($requirement_list) == 0) { ?>
    <p class="empty"><?php echo ($key != '') ? 'ไม่พบข้อมูลที่ตรงกับ “' . h($key) . '”' : 'ยังไม่มีข้อมูลความต้องการ กด “เพิ่มความต้องการ” เพื่อเริ่มต้น'; ?></p>
<?php } else { ?>
<div class="table-wrap">
<table>
    <thead><tr><th>รหัส</th><th>ประเภท</th><th>รายละเอียด</th><th>ถูกใช้ในรายงาน</th><th>ได้รับจากผู้แจ้งเหตุ</th></tr></thead>
    <tbody>
    <?php foreach ($requirement_list as $requirement) { ?>
        <tr>
            <td><?php echo h($requirement->id); ?></td>
            <td><?php echo h($requirement->type); ?></td>
            <td><?php echo h($requirement->description); ?></td>
            <td><?php echo h($requirement->reportCount); ?> รายงาน</td>
            <td><?php echo isset($caller_require_counts[$requirement->id]) ? $caller_require_counts[$requirement->id] : 0; ?> รายการ</td>
            <td class="act">
                <a class="btn sm" href="<?php echo h(url('requirement', 'updateForm', array('id' => $requirement->id))); ?>">แก้ไข</a>
                <a class="btn sm danger" href="<?php echo h(url('requirement', 'deleteConfirm', array('id' => $requirement->id))); ?>">ลบ</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
