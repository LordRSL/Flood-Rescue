<div class="banner">
    <h1>ยาน + ทีม</h1>
    <p>ยืนยันการส่งยานพาหนะ</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=dispatch&action=index">กลับ</a>

    <div class="team-label">
        Vehicle for "<?php echo htmlspecialchars($dispatch_team['teamname']); ?>"
        → เหตุการณ์ #<?php echo $dispatch_team['incident_id']; ?> <?php echo htmlspecialchars($dispatch_team['address']); ?>
    </div>

    <form method="post" action="index.php?controller=dispatch&action=confirm">
        <input type="hidden" name="dispatch_team_id" value="<?php echo $dispatch_team['dispatch_team_id']; ?>">
        <?php foreach ($vehicles as $vehicle) { ?>
            <input type="hidden" name="vehicle_ids[]" value="<?php echo $vehicle['vehicle_id']; ?>">
        <?php } ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Vehicle name</th>
                <th>Type</th>
                <th>Detail</th>
                <th></th>
            </tr>
            <?php foreach ($vehicles as $vehicle) { ?>
                <tr>
                    <td><?php echo $vehicle['vehicle_id']; ?></td>
                    <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                    <td><?php echo htmlspecialchars($vehicle['type_name']); ?></td>
                    <td><a href="index.php?controller=vehicle&action=detail&vehicle_id=<?php echo $vehicle['vehicle_id']; ?>" target="_blank">Detail</a></td>
                    <td>
                        <button type="submit" name="remove_id" value="<?php echo $vehicle['vehicle_id']; ?>" class="link-button">ลบออกจากรายการ</button>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </form>

    <form method="post" action="index.php?controller=dispatch&action=insert">
        <input type="hidden" name="dispatch_team_id" value="<?php echo $dispatch_team['dispatch_team_id']; ?>">
        <?php foreach ($vehicles as $vehicle) { ?>
            <input type="hidden" name="vehicle_ids[]" value="<?php echo $vehicle['vehicle_id']; ?>">
        <?php } ?>
        <div class="form-buttons center">
            <a class="button" href="index.php?controller=dispatch&action=index">ยกเลิก</a>
            <button type="submit" class="button button-confirm">ยืนยัน</button>
        </div>
    </form>
</div>
