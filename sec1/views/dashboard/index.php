<?php
/*
 * หน้าสรุป (Dashboard): ตัวเลขรวม, กราฟแท่ง 2 อัน (Chart.js), ตารางเสบียงใกล้หมด, ตารางการเบิกล่าสุด
 * ตัวแปรที่รับ: $totals, $stock, $dispatched, $low, $recent (จาก DashboardController)
 * ท้ายไฟล์: สคริปต์วาดกราฟด้วยข้อมูลที่ PHP ส่งเป็น JSON
 */
?>
<?php
$labels    = array_column($stock, 'category_name');
$stockData = array_map('intval', array_column($stock, 'total'));
$dispData  = array_map('intval', array_column($dispatched, 'total'));
$flags     = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
?>
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p>ภาพรวมเสบียงและการเบิก</p>
    </div>
</div>

<div class="stats">
    <div class="stat"><b><?= fmt_int($totals['categories']) ?></b><span>ประเภทเสบียง</span></div>
    <div class="stat"><b><?= fmt_int($totals['stock_lines']) ?></b><span>รายการเสบียงประจำฐาน</span></div>
    <div class="stat"><b><?= fmt_int($totals['dispatches']) ?></b><span>ครั้งที่เบิกให้ทีม</span></div>
    <div class="stat"><b><?= fmt_int($totals['teams_served']) ?></b><span>ทีมที่ได้รับเสบียงแล้ว (นับทีมไม่ซ้ำ)</span></div>
</div>

<div class="grid2">
    <section class="card">
        <div class="card-head"><h2>เสบียงคงเหลือรวมทุกฐาน</h2><span class="meta">แยกตามประเภท</span></div>
        <div class="chart-box"><canvas id="stockChart" role="img" aria-label="กราฟเสบียงคงเหลือแยกตามประเภท"></canvas></div>
    </section>
    <section class="card">
        <div class="card-head"><h2>จำนวนที่เบิกออกไปแล้ว</h2><span class="meta">แยกตามประเภท</span></div>
        <div class="chart-box"><canvas id="dispatchChart" role="img" aria-label="กราฟจำนวนที่เบิกแยกตามประเภท"></canvas></div>
    </section>
</div>

<div class="grid2">
    <section class="card">
        <div class="card-head"><h2>เสบียงใกล้หมด</h2><span class="meta">เหลือไม่เกิน <?= (int)LOW_STOCK ?></span></div>
        <?php if (!$low): ?>
            <div class="empty">ตอนนี้ไม่มีรายการที่ใกล้หมด</div>
        <?php else: ?>
        <div class="table-wrap"><table class="data">
            <thead><tr><th>ฐาน</th><th>ประเภทเสบียง</th><th class="num">คงเหลือ</th><th>สถานะ</th></tr></thead>
            <tbody>
            <?php foreach ($low as $r): $st = supply_status((int)$r['quantity']); ?>
                <tr>
                    <td><?= e(code('OB', $r['base_id'], 2)) ?> <span class="muted"><?= e($r['base_name'] ?? '') ?></span></td>
                    <td class="strong"><?= e($r['category_name']) ?></td>
                    <td class="num"><?= fmt_int($r['quantity']) ?></td>
                    <td><span class="pill <?= e($st['key']) ?>"><?= e($st['label']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
    <section class="card">
        <div class="card-head"><h2>การเบิกล่าสุด</h2><a class="meta" href="<?= e(url('dispatch_supply')) ?>">ดูทั้งหมด</a></div>
        <?php if (!$recent): ?>
            <div class="empty">ยังไม่มีรายการเบิก</div>
        <?php else: ?>
        <div class="table-wrap"><table class="data">
            <thead><tr><th>รหัสการเบิก</th><th>เวลาที่เบิก</th><th>ใบสั่งการ / ทีม</th><th>ประเภทเสบียง</th><th class="num">จำนวน</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td class="strong nw"><?= e(code('DS', $r['dispatch_supply_id'])) ?></td>
                    <td class="nw"><?= e(fmt_date($r['issued_at'] ?? $r['dispatched_at'] ?? null)) ?></td>
                    <td class="nw">
                        <b><?= e(code('DT', $r['dispatch_team_id'])) ?></b>
                        <?php if (!empty($r['team_name'])): ?><small class="muted"><?= e($r['team_name']) ?></small><?php endif; ?>
                    </td>
                    <td><?= e($r['category_name']) ?></td>
                    <td class="num"><?= fmt_int($r['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const labels = <?= json_encode($labels, $flags) ?>;
function bar(id, data, color) {
  new Chart(document.getElementById(id), {
    type: 'bar',
    data: { labels, datasets: [{ data, backgroundColor: color, borderRadius: 6, maxBarThickness: 44 }] },
    options: {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e9efef' } }, x: { grid: { display: false } } },
      animation: false
    }
  });
}
bar('stockChart', <?= json_encode($stockData) ?>, '#0f6b5f');
bar('dispatchChart', <?= json_encode($dispData) ?>, '#6a9bb0');
</script>
