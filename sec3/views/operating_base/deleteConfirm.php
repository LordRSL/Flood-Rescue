<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="modal-backdrop">
    <div class="modal">
        <a class="modal-close" href="index.php?controller=operating_base&amp;action=index" aria-label="ปิด">×</a>
        <h2>ยืนยันการลบรายการ</h2>
        <p class="modal-text">
            คุณกำลังลบ Operating_Base · <?= $h(OperatingBase::label($base->id)) ?> / <?= $h(mb_strimwidth((string)$base->address, 0, 40, '…', 'UTF-8')) ?>
            <?= $total == 0 ? 'รายการนี้ยังไม่มีข้อมูลที่เชื่อมโยง' : 'รายการนี้มีข้อมูลเชื่อมโยงอยู่' ?>
        </p>
        <div class="warn-box">⚠️ ลบแล้วกู้คืนไม่ได้ • ฐานที่มีข้อมูลเชื่อมโยงจะลบไม่ได้ ต้องย้ายหรือลบข้อมูลที่เกี่ยวข้องก่อน</div>

        <form method="POST" action="" autocomplete="off">
            <input type="hidden" name="controller" value="operating_base"/>
            <input type="hidden" name="baseID" value="<?= (int)$base->id ?>"/>

            <?php if ($total > 0): ?>
                <ul class="linked-list">
                    <?php foreach ($linked as $label => $n) {
                        if ($n > 0) echo "<li>".$h($label).": <strong>".(int)$n."</strong> รายการ</li>";
                    } ?>
                </ul>
                <p class="modal-text"><strong>ลำดับการจัดการก่อนลบ Operating_Base</strong></p>
                <ol class="linked-list">
                    <?php if (($linked['เจ้าหน้าที่ประจำฐาน'] ?? 0) > 0): ?><li>จัดการข้อมูล <strong>Base_Staff</strong> ของฐานนี้ก่อน โดยตรวจสอบ Incident, Dispatch_Team และ Report ที่เชื่อมกับเจ้าหน้าที่แต่ละคน (<?= (int)$linked['เจ้าหน้าที่ประจำฐาน'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['ผู้แจ้งเหตุ'] ?? 0) > 0): ?><li>จัดการ <strong>Callers</strong> ที่สังกัดฐานนี้ก่อน โดยตรวจสอบ Incident และ Caller_Require ที่ผูกกับผู้แจ้งเหตุ (<?= (int)$linked['ผู้แจ้งเหตุ'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['เจ้าหน้าที่ภาคสนาม'] ?? 0) > 0): ?><li>ย้ายหรือลบ <strong>Frontline_Staff</strong> ที่สังกัดฐานนี้ก่อน (<?= (int)$linked['เจ้าหน้าที่ภาคสนาม'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['พัสดุประจำฐาน'] ?? 0) > 0): ?><li>จัดการ <strong>Base_Supplies</strong> ที่ผูกกับฐานนี้ก่อน (<?= (int)$linked['พัสดุประจำฐาน'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['ยานพาหนะ'] ?? 0) > 0): ?><li>ย้ายหรือลบ <strong>Vehicles</strong> ที่สังกัดฐานนี้ก่อน (<?= (int)$linked['ยานพาหนะ'] ?> รายการ)</li><?php endif; ?>
                    <li>กลับมาลบ <strong>Operating_Base · <?= $h(OperatingBase::label($base->id)) ?></strong> ได้เมื่อไม่มีข้อมูลลูกเชื่อมโยงเหลืออยู่</li>
                </ol>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=operating_base&amp;action=index">ยกเลิก</a>
                </div>
            <?php else: ?>
                <div class="field">
                    <label for="confirmID">Base_ID</label>
                    <input type="text" id="confirmID" name="confirmID" placeholder="<?= $h(OperatingBase::label($base->id)) ?>" autofocus>
                    <small>พิมพ์รหัสรายการเพื่อยืนยันการลบ</small>
                    <?php if (!empty($error)): ?><div class="field-error"><?= $h($error) ?></div><?php endif; ?>
                </div>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=operating_base&amp;action=index">ยกเลิก</a>
                    <button type="submit" class="btn btn-danger" name="action" value="delete">🗑 ยืนยันลบรายการ</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
