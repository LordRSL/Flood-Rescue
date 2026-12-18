<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="modal-backdrop">
    <div class="modal">
        <a class="modal-close" href="index.php?controller=base_staff&amp;action=index" aria-label="ปิด">×</a>
        <h2>ยืนยันการลบรายการ</h2>
        <p class="modal-text">
            คุณกำลังลบ Base_Staff · <?= $h(BaseStaff::label($staff->id)) ?> / <?= $h($staff->name) ?>
            <?= $total == 0 ? 'รายการนี้ยังไม่มีข้อมูลที่เชื่อมโยง' : 'รายการนี้มีข้อมูลเชื่อมโยงอยู่' ?>
        </p>
        <div class="warn-box">⚠️ ลบแล้วกู้คืนไม่ได้ • รายการที่มีข้อมูลเชื่อมโยงจะลบไม่ได้ ต้องย้ายหรือลบข้อมูลที่เกี่ยวข้องก่อน</div>

        <form method="POST" action="" autocomplete="off">
            <input type="hidden" name="controller" value="base_staff"/>
            <input type="hidden" name="staffID" value="<?= (int)$staff->id ?>"/>

            <?php if ($total > 0): ?>
                <ul class="linked-list">
                    <?php foreach ($linked as $label => $n) {
                        if ($n > 0) echo "<li>".$h($label).": <strong>".(int)$n."</strong> รายการ</li>";
                    } ?>
                </ul>
                <p class="modal-text"><strong>ลำดับการจัดการก่อนลบ Base_Staff</strong></p>
                <ol class="linked-list">
                    <?php if (($linked['รายงาน'] ?? 0) > 0): ?><li>จัดการหรือลบ <strong>Report</strong> ที่อ้างถึงเจ้าหน้าที่นี้ก่อน (<?= (int)$linked['รายงาน'] ?> รายการ) โดยตรวจสอบ Report ที่อ้างถึง Dispatch_Team ด้วย</li><?php endif; ?>
                    <?php if (($linked['การจัดทีมออกปฏิบัติการ'] ?? 0) > 0): ?><li>จัดการหรือลบ <strong>Dispatch_Team</strong> ที่ผูกกับเจ้าหน้าที่นี้ (<?= (int)$linked['การจัดทีมออกปฏิบัติการ'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['เหตุการณ์ที่รับผิดชอบ'] ?? 0) > 0): ?><li>ย้ายเจ้าหน้าที่ผู้รับผิดชอบใน <strong>Incident</strong> ไปยังเจ้าหน้าที่คนอื่น หรือลบ Incident ที่เกี่ยวข้อง (<?= (int)$linked['เหตุการณ์ที่รับผิดชอบ'] ?> รายการ)</li><?php endif; ?>
                    <li>กลับมาลบ <strong>Base_Staff · <?= $h(BaseStaff::label($staff->id)) ?></strong> เมื่อรายการเชื่อมโยงทั้งหมดเป็นศูนย์</li>
                </ol>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=base_staff&amp;action=index">ยกเลิก</a>
                </div>
            <?php else: ?>
                <div class="field">
                    <label for="confirmID">Staff_ID</label>
                    <input type="text" id="confirmID" name="confirmID" placeholder="<?= $h(BaseStaff::label($staff->id)) ?>" autofocus>
                    <small>พิมพ์รหัสรายการเพื่อยืนยันการลบ</small>
                    <?php if (!empty($error)): ?><div class="field-error"><?= $h($error) ?></div><?php endif; ?>
                </div>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=base_staff&amp;action=index">ยกเลิก</a>
                    <button type="submit" class="btn btn-danger" name="action" value="delete">🗑 ยืนยันลบรายการ</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
