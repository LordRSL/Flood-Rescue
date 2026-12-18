<div class="banner">
    <h1>Dispatch Vehicle</h1>
    <p>จัดการยานพาหนะ ปฏิบัติการ</p>
</div>
<div class="content">
    <div class="toolbar"><h2>เลือกยานพาหนะ</h2><a class="button" href="index.php?controller=dispatch&action=sent">ดูยานพาหนะที่ส่งไปแล้ว</a></div>

    <!-- ฟอร์มค้นหา -->
    <form method="get" action="index.php" class="filters">
        <input type="hidden" name="controller" value="dispatch">
        <input type="hidden" name="action" value="index">
        <input type="text" name="keyword" class="search" placeholder="Search vehicle"
               value="<?php echo htmlspecialchars($keyword); ?>">
        <select name="vehicle_type_id" class="filter" onchange="this.form.submit()">
            <option value="">Type (ทั้งหมด)</option>
            <?php foreach ($vehicle_types as $type) { ?>
                <option value="<?php echo $type['vehicle_type_id']; ?>"
                    <?php echo $vehicle_type_id == $type['vehicle_type_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($type['type_name']); ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit" class="button">ค้นหา</button>
    </form>

    <!-- ฟอร์มเลือกรถ + ทีม -->
    <form method="post" action="index.php?controller=dispatch&action=confirm">
        <table>
            <tr>
                <th>ID</th>
                <th>Vehicle name</th>
                <th>Type</th>
                <th>Status</th>
                <th>Select</th>
            </tr>
            <?php if (count($vehicles) == 0) { ?>
                <tr><td colspan="5" class="empty">ไม่มียานพาหนะที่พร้อมใช้งาน</td></tr>
            <?php } ?>
            <?php foreach ($vehicles as $vehicle) { ?>
                <tr>
                    <td><?php echo $vehicle['vehicle_id']; ?></td>
                    <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                    <td><?php echo htmlspecialchars($vehicle['type_name']); ?></td>
                    <td><span class="status status-0"><?php echo htmlspecialchars($vehicle['status']); ?></span></td>
                    <td><input type="checkbox" name="vehicle_ids[]" value="<?php echo $vehicle['vehicle_id']; ?>"></td>
                </tr>
            <?php } ?>
        </table>

        <h2>เลือกทีม</h2>
        <div class="team-row">
            <select name="dispatch_team_id" class="team-select" required>
                <option value="">เลือกทีม</option>
                <?php foreach ($dispatch_teams as $team) { ?>
                    <option value="<?php echo $team['dispatch_team_id']; ?>">
                        <?php echo htmlspecialchars($team['teamname']); ?> → เหตุการณ์ #<?php echo $team['incident_id']; ?>
                        (<?php echo htmlspecialchars($team['incident_status']); ?>)
                    </option>
                <?php } ?>
            </select>
            <button type="submit" class="button button-confirm">ยืนยัน</button>
        </div>
    </form>
</div>
