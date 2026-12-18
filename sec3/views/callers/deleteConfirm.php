<?php $h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }; ?>
<div class="modal-backdrop">
    <div class="modal">
        <a class="modal-close" href="index.php?controller=callers&amp;action=index" aria-label="ปิด">×</a>
        <h2>ยืนยันการลบรายการ</h2>
        <p class="modal-text">
            คุณกำลังลบ Callers · <?= $h(Caller::label($caller->id)) ?> / <?= $h($caller->name) ?>
            <?= $total == 0 ? 'รายการนี้ยังไม่มีการจัดส่งที่เชื่อมโยง' : 'รายการนี้มีข้อมูลเชื่อมโยงอยู่' ?>
        </p>
        <div class="warn-box">⚠️ ลบแล้วกู้คืนไม่ได้ • รายการที่มีข้อมูลเชื่อมโยงจะลบไม่ได้ ต้องจัดการข้อมูลลูกตามลำดับด้านล่างก่อน หรือเปลี่ยนสถานะเป็นปิดใช้งาน</div>

        <form method="POST" action="" autocomplete="off">
            <input type="hidden" name="controller" value="callers"/>
            <input type="hidden" name="callerID" value="<?= (int)$caller->id ?>"/>

            <?php if ($total > 0): ?>
                <ul class="linked-list">
                    <?php foreach ($linked as $label => $n) {
                        if ($n > 0) echo "<li>".$h($label).": <strong>".(int)$n."</strong> รายการ</li>";
                    } ?>
                </ul>
                <?php if (!empty($requirement_list)): ?>
                    <p class="modal-text"><strong>เชื่อมโยงกับความต้องการที่แจ้ง (Caller_Require)</strong></p>
                    <ul class="linked-list">
                        <?php foreach ($requirement_list as $r): ?>
                            <li>CRQ-<?= sprintf("%03d", (int)$r['caller_require_id']) ?> — <?= $h(sprintf("REQ-%03d", (int)$r['requirement_id'])) ?> · <?= $h($r['type']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($incident_list): ?>
                    <p class="modal-text"><strong>เชื่อมโยงกับเหตุการณ์ (Incident)</strong></p>
                    <ul class="linked-list">
                        <?php foreach ($incident_list as $i): ?>
                            <li><?= $h(Incident::label($i['incident_id'])) ?> — <?= $h($i['status'] ?? 'ไม่ระบุสถานะ') ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <p class="modal-text"><strong>ลำดับการจัดการก่อนลบ Callers</strong></p>
                <ol class="linked-list">
                    <?php if (($linked['เหตุการณ์'] ?? 0) > 0): ?><li>ไปที่ตาราง <strong>Incident</strong> แล้วย้ายผู้แจ้งเหตุไปยัง Caller อื่น หรือลบ Incident ที่เกี่ยวข้องก่อน (<?= (int)$linked['เหตุการณ์'] ?> รายการ)</li><?php endif; ?>
                    <?php if (($linked['ความต้องการที่แจ้ง'] ?? 0) > 0): ?><li>ไปที่ตาราง <strong>Caller_Require</strong> แล้วลบความสัมพันธ์ความต้องการของผู้แจ้งเหตุนี้ก่อน (<?= (int)$linked['ความต้องการที่แจ้ง'] ?> รายการ)</li><?php endif; ?>
                    <li>กลับมาลบข้อมูล <strong>Callers · <?= $h(Caller::label($caller->id)) ?></strong> ได้เมื่อไม่มีข้อมูลเชื่อมโยงเหลืออยู่</li>
                </ol>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=callers&amp;action=index">ยกเลิก</a>
                    <?php if ($caller->status != 'ปิดใช้งาน'): ?>
                        <button type="submit" class="btn btn-dark" name="action" value="deactivate">เปลี่ยนเป็นปิดใช้งาน</button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="field">
                    <label for="confirmID">Caller_ID</label>
                    <input type="text" id="confirmID" name="confirmID" placeholder="<?= $h(Caller::label($caller->id)) ?>" autofocus>
                    <small>พิมพ์รหัสรายการเพื่อยืนยันการลบ</small>
                    <?php if (!empty($error)): ?><div class="field-error"><?= $h($error) ?></div><?php endif; ?>
                </div>
                <div class="modal-actions">
                    <a class="btn btn-light" href="index.php?controller=callers&amp;action=index">ยกเลิก</a>
                    <button type="submit" class="btn btn-danger" name="action" value="delete">🗑 ยืนยันลบรายการ</button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
