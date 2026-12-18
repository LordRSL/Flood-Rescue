<?php
/*
 * ส่วนแบ่งหน้า (ใช้ซ้ำในทุกตารางรายการ) แสดง 'แสดง 1-10 จาก N รายการ' ปุ่มก่อนหน้า/ถัดไป และเลขหน้า
 * รับ $pg จาก paginate(): total, page, pages, per, from, to
 */
?>
<?php /* ต้องมี $pg จาก paginate() */ ?>
<div class="pager">
    <span class="muted">แสดง <?= (int)$pg['from'] ?>–<?= (int)$pg['to'] ?> จาก <?= (int)$pg['total'] ?> รายการ</span>
    <div class="pager-ctl">
        <span class="muted"><?= (int)$pg['per'] ?> รายการ / หน้</span>
        <?php if ($pg['page'] > 1): ?>
            <a class="pg" href="<?= e(page_url($pg['page'] - 1)) ?>" aria-label="หน้าก่อนหน้า"><?= icon('left') ?></a>
        <?php else: ?>
            <span class="pg off" aria-hidden="true"><?= icon('left') ?></span>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pg['pages']; $i++): ?>
            <?php if ($i === $pg['page']): ?>
                <span class="pg cur" aria-current="page"><?= $i ?></span>
            <?php elseif ($i === 1 || $i === $pg['pages'] || abs($i - $pg['page']) <= 1): ?>
                <a class="pg" href="<?= e(page_url($i)) ?>"><?= $i ?></a>
            <?php elseif (abs($i - $pg['page']) === 2): ?>
                <span class="pg off">…</span>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($pg['page'] < $pg['pages']): ?>
            <a class="pg" href="<?= e(page_url($pg['page'] + 1)) ?>" aria-label="หน้าถัดไป"><?= icon('right') ?></a>
        <?php else: ?>
            <span class="pg off" aria-hidden="true"><?= icon('right') ?></span>
        <?php endif; ?>
    </div>
</div>
