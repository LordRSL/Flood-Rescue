<?php
/*
 * หน้ายืนยันการลบ (ใช้ร่วมทุกเมนู)
 * ตัวแปรที่รับจาก Controller::renderConfirm(): $title, $details, $deleteUrl, $cancelUrl, $note, $blocked
 * กด "ยืนยันการลบ" = ส่งฟอร์ม POST (พร้อม CSRF) ไปที่ action delete, กด "ยกเลิก" = กลับหน้ารายการโดยไม่ลบ
 */
?>
<h1 class="title-only"><?= e($title) ?></h1>

<div class="form-card confirm-card">
    <?php if ($blocked !== ''): ?>
        <ul class="errors"><li><?= e($blocked) ?></li></ul>
    <?php else: ?>
        <p class="confirm-q">ต้องการลบรายการนี้ใช่หรือไม่?</p>
    <?php endif; ?>

    <dl class="detail-list">
        <?php foreach ($details as $label => $value): ?>
            <div><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
        <?php endforeach; ?>
    </dl>

    <?php if ($note !== '' && $blocked === ''): ?><p class="hint"><?= e($note) ?></p><?php endif; ?>

    <form class="form-actions" method="post" action="<?= e($deleteUrl) ?>">
        <?= csrf_field() ?>
        <a class="btn gray" href="<?= e($cancelUrl) ?>"><?= $blocked !== '' ? 'กลับ' : 'ยกเลิก' ?></a>
        <?php if ($blocked === ''): ?>
            <button class="btn danger" type="submit"><?= icon('trash') ?> ยืนยันการลบ</button>
        <?php endif; ?>
    </form>
</div>
