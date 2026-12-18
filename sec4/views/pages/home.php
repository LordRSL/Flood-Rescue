<?php
$sum = array_sum($status);
$colors = array('รอดำเนินการ' => '#ff7a1a', 'กำลังดำเนินการ' => '#1f7a99', 'เสร็จสิ้น' => '#2e8b57');
$stops = array();
$acc = 0;
foreach ($status as $label => $n) {
    if ($n <= 0) { continue; }
    $start = $acc;
    $acc += $n * 100 / $sum;
    $stops[] = (isset($colors[$label]) ? $colors[$label] : '#999999') . ' ' . round($start, 2) . '% ' . round($acc, 2) . '%';
}
$gradient = $sum > 0 ? implode(', ', $stops) : '#e6eff3 0% 100%';
// ความยาวแท่งเทียบกับจำนวนรายงานทั้งหมด
$totalReports = max(1, (int) $totals['report']);
?>
<div class="page-head">
    <h1>แดชบอร์ด</h1>
    <div>
        <a class="btn primary" href="<?php echo h(url('incident', 'newIncident')); ?>">+ เพิ่มเหตุการณ์</a>
        <a class="btn primary" href="<?php echo h(url('report', 'newReport')); ?>">+ เพิ่มรายงาน</a>
    </div>
</div>

<div class="cards">
    <a class="card" href="<?php echo h(url('incident')); ?>">
        <span class="big"><?php echo (int) $totals['incident']; ?></span>
        <strong>เหตุการณ์ทั้งหมด</strong>
    </a>
    <a class="card alert" href="<?php echo h(url('incident')); ?>">
        <span class="big"><?php echo (int) $totals['open']; ?></span>
        <strong>ยังไม่เสร็จสิ้น</strong>
        <span>รอดำเนินการและกำลังดำเนินการ</span>
    </a>
    <a class="card" href="<?php echo h(url('report')); ?>">
        <span class="big"><?php echo (int) $totals['report']; ?></span>
        <strong>รายงาน</strong>
    </a>
    <div class="card">
        <span class="big"><?php echo (int) $totals['dispatch']; ?></span>
        <strong>ทีมที่ส่งออกปฏิบัติงาน</strong>
    </div>
</div>

<div class="grid2">
    <section class="panel">
        <h2>สถานะเหตุการณ์</h2>
        <div class="donut-wrap">
            <div class="donut" style="background: conic-gradient(<?php echo h($gradient); ?>)" role="img"
                 aria-label="เหตุการณ์ทั้งหมด <?php echo (int) $sum; ?> รายการ">
                <div class="donut-center"><strong><?php echo (int) $sum; ?></strong><span>เหตุการณ์</span></div>
            </div>
            <ul class="legend">
                <?php foreach ($status as $label => $n) { ?>
                    <li>
                        <span class="dot" style="background: <?php echo h(isset($colors[$label]) ? $colors[$label] : '#999999'); ?>"></span>
                        <span class="lg-label"><?php echo h($label); ?></span>
                        <span class="lg-n"><?php echo (int) $n; ?> <small>(<?php echo round($n * 100 / max(1, $sum)); ?>%)</small></span>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </section>

    <section class="panel">
        <h2>ความต้องการในรายงาน</h2>
        <p class="note">สัดส่วนเทียบกับรายงานทั้งหมด <?php echo (int) $totals['report']; ?> ฉบับ</p>
        <?php if (count($usage) == 0) { ?>
            <p class="empty">ยังไม่มีข้อมูล</p>
        <?php } else { foreach ($usage as $u) { ?>
            <div class="bar-row">
                <span class="bar-label"><?php echo h($u['type']); ?></span>
                <div class="bar"><span class="fill" style="width: <?php echo round($u['n'] * 100 / $totalReports); ?>%"></span></div>
                <span class="bar-n"><?php echo (int) $u['n']; ?> <small>(<?php echo round($u['n'] * 100 / $totalReports); ?>%)</small></span>
            </div>
        <?php } } ?>
    </section>
</div>

<div class="grid2">
    <section class="panel">
        <h2>เหตุการณ์ที่ต้องติดตาม</h2>
        <?php if (count($open) == 0) { ?>
            <p class="empty">ไม่มีเหตุการณ์ค้างอยู่</p>
        <?php } else { ?>
            <ul class="feed">
            <?php foreach ($open as $i) { ?>
                <li>
                    <a href="<?php echo h(url('incident', 'show', array('id' => $i['incident_id']))); ?>">เหตุการณ์ #<?php echo (int) $i['incident_id']; ?></a>
                    <span class="badge <?php echo h(status_class($i['status'])); ?>"><?php echo h($i['status']); ?></span><br>
                    <span class="meta"><?php echo h(short($i['address'], 70)); ?> · <?php echo h($i['water_lv']); ?></span>
                </li>
            <?php } ?>
            </ul>
        <?php } ?>
    </section>

    <section class="panel">
        <h2>รายงานล่าสุด</h2>
        <?php if (count($recent) == 0) { ?>
            <p class="empty">ยังไม่มีรายงาน</p>
        <?php } else { ?>
            <ul class="feed">
            <?php foreach ($recent as $r) { ?>
                <li>
                    <a href="<?php echo h(url('report', 'show', array('id' => $r['report_id']))); ?>">รายงาน #<?php echo (int) $r['report_id']; ?></a>
                    <span class="meta">· <?php echo h($r['teamname']); ?></span><br>
                    <span class="meta"><?php echo h(short($r['report_detail'], 90)); ?></span>
                </li>
            <?php } ?>
            </ul>
        <?php } ?>
    </section>
</div>
