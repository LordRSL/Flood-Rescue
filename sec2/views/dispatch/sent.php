<div class="banner">
    <h1>Dispatched Vehicle</h1>
    <p>ยานพาหนะที่ส่งไปแล้ว และรับรถกลับ</p>
</div>
<div class="content">
    <form method="get" action="index.php" class="filters">
        <input type="hidden" name="controller" value="dispatch">
        <input type="hidden" name="action" value="sent">
        <input type="text" name="keyword" class="search" placeholder="Search team / vehicle"
               value="<?php echo htmlspecialchars($keyword); ?>">
        <button type="submit" class="button">ค้นหา</button>
    </form>

    <?php if (count($groups) == 0) { ?>
        <p class="empty">ไม่พบยานพาหนะที่ออกปฏิบัติงานอยู่</p>
    <?php } ?>

    <?php foreach ($groups as $group) { ?>
        <div class="team-card">
            <div class="team-card-header">
                <div>
                    <strong><?php echo htmlspecialchars($group['teamname']); ?></strong>
                    <span class="muted">(รอบการส่ง #<?php echo $group['dispatch_team_id']; ?>)</span><br>
                    <span class="muted">
                        เหตุการณ์ #<?php echo $group['incident_id']; ?>
                        <?php echo htmlspecialchars($group['address']); ?>
                        — <?php echo htmlspecialchars($group['incident_status']); ?>
                    </span>
                </div>
                <form method="post" action="index.php?controller=dispatch&action=returnTeam"
                      onsubmit="return confirm('รับรถกลับทั้งทีมนี้?');">
                    <input type="hidden" name="dispatch_team_id" value="<?php echo $group['dispatch_team_id']; ?>">
                    <button type="submit" class="button button-confirm">รับกลับทั้งทีม</button>
                </form>
            </div>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Vehicle name</th>
                    <th>Type</th>
                    <th>Detail</th>
                    <th></th>
                </tr>
                <?php foreach ($group['vehicles'] as $vehicle) { ?>
                    <tr>
                        <td><?php echo $vehicle['vehicle_id']; ?></td>
                        <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                        <td><?php echo htmlspecialchars($vehicle['type_name']); ?></td>
                        <td><a href="index.php?controller=vehicle&action=detail&vehicle_id=<?php echo $vehicle['vehicle_id']; ?>">Detail</a></td>
                        <td class="actions">
                            <a href="index.php?controller=dispatch&action=edit&dispatch_vehicle_id=<?php echo $vehicle['dispatch_vehicle_id']; ?>">Edit</a>
                            <a href="index.php?controller=dispatch&action=delete&dispatch_vehicle_id=<?php echo $vehicle['dispatch_vehicle_id']; ?>">Delete</a>
                            <form method="post" action="index.php?controller=dispatch&action=returnVehicle" class="inline">
                                <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
                                <button type="submit" class="link-button">รับรถกลับ</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>
</div>
