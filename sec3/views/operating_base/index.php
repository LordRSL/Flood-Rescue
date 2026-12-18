<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="page-head">
    <h1>ฐานปฏิบัติการ</h1>
    <p class="subtitle">ศูนย์ปฏิบัติการที่รับแจ้งเหตุและประสานงานช่วยเหลือ</p>
</div>

<?php if (!empty($message)): ?>
    <div class="flash flash-<?= $h($messageType) ?>"><?= $h($message) ?></div>
<?php endif; ?>

<div class="toolbar">
    <form method="get" action="index.php" class="search">
        <input type="hidden" name="controller" value="operating_base">
        <input type="hidden" name="action" value="search">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="key" value="<?= $h($key) ?>" placeholder="ค้นหารหัส หรือข้อมูลรายการ">
    </form>
    <a class="btn btn-dark" href="index.php?controller=operating_base&amp;action=addForm">+ เพิ่มรายการ</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Base_ID</th><th>Phone</th><th>Address_Description</th><th>เจ้าหน้าที่</th><th>ผู้แจ้งเหตุ</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($base_list as $base): ?>
            <tr>
                <td class="id"><?= $h(OperatingBase::label($base->id)) ?></td>
                <td><?= $h(OperatingBase::phoneLabel($base->phone)) ?></td>
                <td><?= $h(mb_strimwidth((string)$base->address, 0, 60, '…', 'UTF-8')) ?></td>
                <td><?= (int)$base->staffCount ?></td>
                <td><?= (int)$base->callerCount ?></td>
                <td class="actions">
                    <a href="index.php?controller=operating_base&amp;action=show&amp;id=<?= (int)$base->id ?>">ดู</a> ·
                    <a href="index.php?controller=operating_base&amp;action=updateForm&amp;id=<?= (int)$base->id ?>">แก้ไข</a> ·
                    <a href="index.php?controller=operating_base&amp;action=deleteConfirm&amp;id=<?= (int)$base->id ?>">ลบ</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$base_list): ?><tr><td colspan="6" class="empty">ไม่พบข้อมูล</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
