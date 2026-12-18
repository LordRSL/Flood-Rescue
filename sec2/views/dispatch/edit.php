<div class="banner">
    <h1>Edit Dispatch</h1>
    <p>ย้ายยานพาหนะไปทีมอื่น</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=dispatch&action=sent">กลับ</a>

    <form method="post" action="index.php?controller=dispatch&action=update" class="form">
        <input type="hidden" name="dispatch_vehicle_id" value="<?php echo $dispatch['dispatch_vehicle_id']; ?>">

        <label>รหัสการส่ง</label>
        <span class="auto-id"><?php echo $dispatch['dispatch_vehicle_id']; ?></span>

        <label>ยานพาหนะ</label>
        <span><?php echo htmlspecialchars($dispatch['name']); ?> (<?php echo htmlspecialchars($dispatch['type_name']); ?>)</span>

        <label for="dispatch_team_id">ทีม</label>
        <select id="dispatch_team_id" name="dispatch_team_id" required>
            <?php foreach ($dispatch_teams as $team) { ?>
                <option value="<?php echo $team['dispatch_team_id']; ?>"
                    <?php echo $team['dispatch_team_id'] == $dispatch['dispatch_team_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($team['teamname']); ?> → เหตุการณ์ #<?php echo $team['incident_id']; ?>
                </option>
            <?php } ?>
        </select>

        <div class="form-buttons">
            <a class="button" href="index.php?controller=dispatch&action=sent">ยกเลิก</a>
            <button type="submit" class="button">บันทึก</button>
        </div>
    </form>
</div>
