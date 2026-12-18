<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="page-head">
    <h1>ผู้แจ้งเหตุ</h1>
    <p class="subtitle">ข้อมูลติดต่อสำหรับรับแจ้งและประสานงานช่วยเหลือ</p>
</div>

<?php if (!empty($message)): ?>
    <div class="flash flash-<?= $h($messageType) ?>"><?= $h($message) ?></div>
<?php endif; ?>

<div class="toolbar">
    <form method="get" action="index.php" class="search">
        <input type="hidden" name="controller" value="callers">
        <input type="hidden" name="action" value="search">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="key" value="<?= $h($key) ?>" placeholder="ค้นหารหัส หรือข้อมูลรายการ">
    </form>
    <a class="btn btn-dark" href="index.php?controller=callers&amp;action=addForm">+ เพิ่มรายการ</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
        <tr><th>Caller_ID</th><th>Name</th><th>Phone</th><th>Incident_ID</th><th>Base_ID</th><th>Contact_Time</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($caller_list as $caller): ?>
            <tr>
                <td class="id"><?= $h(Caller::label($caller->id)) ?></td>
                <td><?= $h($caller->name) ?></td>
                <td><?= $h(Caller::phoneLabel($caller->phone)) ?></td>
                <td><?= $h($caller->incidentIDs ?: '-') ?></td>
                <td><?= $h(OperatingBase::label($caller->baseID)) ?></td>
                <td><?= $h($caller->contactTime ? date("d/m/Y H:i", strtotime($caller->contactTime)) : '-') ?></td>
                <td><span class="badge <?= $h(Caller::statusClass($caller->status)) ?>"><?= $h($caller->status) ?></span></td>
                <td class="actions">
                    <a href="index.php?controller=callers&amp;action=show&amp;id=<?= (int)$caller->id ?>">ดู</a> ·
                    <a href="index.php?controller=callers&amp;action=updateForm&amp;id=<?= (int)$caller->id ?>">แก้ไข</a> ·
                    <a href="index.php?controller=callers&amp;action=deleteConfirm&amp;id=<?= (int)$caller->id ?>">ลบ</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$caller_list): ?><tr><td colspan="8" class="empty">ไม่พบข้อมูล</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
