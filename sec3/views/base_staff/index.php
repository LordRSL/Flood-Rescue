<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="page-head">
    <h1>เจ้าหน้าที่ประจำฐาน</h1>
    <p class="subtitle">รายชื่อเจ้าหน้าที่ที่รับแจ้งและประสานงานประจำฐานปฏิบัติการ</p>
</div>

<?php if (!empty($message)): ?>
    <div class="flash flash-<?= $h($messageType) ?>"><?= $h($message) ?></div>
<?php endif; ?>

<div class="toolbar">
    <form method="get" action="index.php" class="search">
        <input type="hidden" name="controller" value="base_staff">
        <input type="hidden" name="action" value="search">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="key" value="<?= $h($key) ?>" placeholder="ค้นหารหัส หรือข้อมูลรายการ">
    </form>
    <a class="btn btn-dark" href="index.php?controller=base_staff&amp;action=addForm">+ เพิ่มรายการ</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Staff_ID</th><th>Name</th><th>Base_ID</th><th>ที่ตั้งฐาน</th><th>เหตุการณ์ที่รับผิดชอบ</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($staff_list as $staff): ?>
            <tr>
                <td class="id"><?= $h(BaseStaff::label($staff->id)) ?></td>
                <td><?= $h($staff->name) ?></td>
                <td><?= $h(OperatingBase::label($staff->baseID)) ?></td>
                <td><?= $h(mb_strimwidth((string)$staff->baseAddress, 0, 40, '…', 'UTF-8')) ?></td>
                <td><?= (int)$staff->incidentCount ?></td>
                <td class="actions">
                    <a href="index.php?controller=base_staff&amp;action=show&amp;id=<?= (int)$staff->id ?>">ดู</a> ·
                    <a href="index.php?controller=base_staff&amp;action=updateForm&amp;id=<?= (int)$staff->id ?>">แก้ไข</a> ·
                    <a href="index.php?controller=base_staff&amp;action=deleteConfirm&amp;id=<?= (int)$staff->id ?>">ลบ</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$staff_list): ?><tr><td colspan="6" class="empty">ไม่พบข้อมูล</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
