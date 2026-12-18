<div class="banner">
    <h1>Cancel Dispatch</h1>
    <p>ยืนยันการยกเลิกการส่งยานพาหนะ</p>
</div>
<div class="content">
    <table class="detail">
        <tr><th>รหัสการส่ง</th><td><?php echo $dispatch['dispatch_vehicle_id']; ?></td></tr>
        <tr><th>ยานพาหนะ</th><td><?php echo htmlspecialchars($dispatch['name']); ?></td></tr>
        <tr><th>ประเภท</th><td><?php echo htmlspecialchars($dispatch['type_name']); ?></td></tr>
        <tr><th>ทีม</th><td><?php echo htmlspecialchars($dispatch['teamname']); ?> (รอบการส่ง #<?php echo $dispatch['dispatch_team_id']; ?>)</td></tr>
        <tr><th>เหตุการณ์</th><td>#<?php echo $dispatch['incident_id']; ?></td></tr>
    </table>

    <form method="post" action="index.php?controller=dispatch&action=destroy">
        <input type="hidden" name="dispatch_vehicle_id" value="<?php echo $dispatch['dispatch_vehicle_id']; ?>">
        <div class="form-buttons">
            <a class="button" href="index.php?controller=dispatch&action=sent">ยกเลิก</a>
            <button type="submit" class="button button-danger">ยืนยันยกเลิกการส่ง</button>
        </div>
    </form>
</div>
