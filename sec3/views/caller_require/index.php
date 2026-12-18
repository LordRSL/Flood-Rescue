<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="page-head">
    <h1>ความต้องการของผู้แจ้งเหตุ</h1>
    <p class="subtitle">บันทึกความต้องการแยกตามเหตุการณ์ เพื่อให้ผู้แจ้งเหตุคนเดิมมีได้หลายเหตุการณ์โดยไม่ปะปนกัน</p>
</div>

<?php if (!empty($message)): ?>
    <div class="flash flash-<?= $h($messageType) ?>"><?= $h($message) ?></div>
<?php endif; ?>

<div class="toolbar">
    <form method="get" action="index.php" class="search">
        <input type="hidden" name="controller" value="caller_require">
        <input type="hidden" name="action" value="search">
        <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="key" value="<?= $h($key) ?>" placeholder="ค้นหา CRQ, INC, REQ, ผู้แจ้ง หรือที่อยู่">
    </form>
    <a class="btn btn-dark" href="index.php?controller=caller_require&amp;action=addForm">+ เพิ่มรายการ</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Caller_Require_ID</th>
                <th>Incident_ID</th>
                <th>ผู้แจ้งเหตุ</th>
                <th>สถานะเหตุการณ์</th>
                <th>Requirement_ID</th>
                <th>ประเภทความต้องการ</th>
                <th>รายละเอียด</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($caller_require_list as $item): ?>
            <tr>
                <td class="id"><?= $h(CallerRequire::label($item->id)) ?></td>
                <td class="id"><?= $h(Incident::label($item->incidentID)) ?></td>
                <td><?= $h(($item->callerID ? Caller::label($item->callerID) . " · " : "") . $item->callerName) ?></td>
                <td><?= $h($item->incidentStatus) ?></td>
                <td class="id"><?= $h(sprintf("REQ-%03d", $item->requirementID)) ?></td>
                <td><?= $h($item->requirementType) ?></td>
                <td class="wrap"><?= $h($item->requirementDescription) ?></td>
                <td class="actions">
                    <a href="index.php?controller=caller_require&amp;action=updateForm&amp;id=<?= (int)$item->id ?>">แก้ไข</a> ·
                    <a href="index.php?controller=caller_require&amp;action=deleteConfirm&amp;id=<?= (int)$item->id ?>">ลบ</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$caller_require_list): ?><tr><td colspan="8" class="empty">ไม่พบข้อมูล</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
