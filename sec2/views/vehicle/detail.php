<div class="banner">
    <h1>รายละเอียด</h1>
    <p>ข้อมูลยานพาหนะ</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=vehicle&action=index">กลับ</a>

    <table class="detail">
        <tr><th>รหัส</th><td><?php echo $vehicle['vehicle_id']; ?></td></tr>
        <tr><th>ชื่อยานพาหนะ</th><td><?php echo htmlspecialchars($vehicle['name']); ?></td></tr>
        <tr><th>ประเภท</th><td><?php echo htmlspecialchars($vehicle['type_name']); ?></td></tr>
        <tr><th>สถานะ</th><td><?php echo htmlspecialchars($vehicle['status']); ?></td></tr>
        <tr><th>ศูนย์ปฏิบัติการ</th><td><?php echo $vehicle['address_description'] ? htmlspecialchars($vehicle['address_description']) : '-'; ?></td></tr>
    </table>

    <h2>ประวัติการส่งไปปฏิบัติงาน</h2>
    <table>
        <tr>
            <th>รอบการส่ง (Dispatch Team)</th>
            <th>ทีม</th>
            <th>เหตุการณ์</th>
            <th>สถานะเหตุการณ์</th>
        </tr>
        <?php if (count($history) == 0) { ?>
            <tr><td colspan="4" class="empty">ยังไม่เคยถูกส่งไปปฏิบัติงาน</td></tr>
        <?php } ?>
        <?php foreach ($history as $row) { ?>
            <tr>
                <td>#<?php echo $row['dispatch_team_id']; ?></td>
                <td><?php echo htmlspecialchars($row['teamname']); ?></td>
                <td>#<?php echo $row['incident_id']; ?> <?php echo htmlspecialchars($row['address']); ?></td>
                <td><?php echo htmlspecialchars($row['incident_status']); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
