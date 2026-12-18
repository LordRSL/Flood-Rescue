<div class="banner">
    <h1>Vehicle</h1>
    <p>จัดการยานพาหนะ</p>
</div>
<div class="content">
    <h2>รายการรถ</h2>

    <div class="toolbar">
        <form method="get" action="index.php" class="filters">
            <input type="hidden" name="controller" value="vehicle">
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
            <select name="status" class="filter" onchange="this.form.submit()">
                <option value="">Status (ทั้งหมด)</option>
                <?php foreach ($status_list as $status_option) { ?>
                    <option value="<?php echo $status_option; ?>" <?php echo $status == $status_option ? 'selected' : ''; ?>>
                        <?php echo $status_option; ?>
                    </option>
                <?php } ?>
            </select>
            <button type="submit" class="button">ค้นหา</button>
        </form>
        <a class="button button-add" href="index.php?controller=vehicle&action=add">+ เพิ่มยานพาหนะ</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Vehicle name</th>
            <th>Type</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php if (count($vehicles) == 0) { ?>
            <tr><td colspan="5" class="empty">ไม่พบยานพาหนะ</td></tr>
        <?php } ?>
        <?php foreach ($vehicles as $vehicle) { ?>
            <tr>
                <td><?php echo $vehicle['vehicle_id']; ?></td>
                <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                <td><?php echo htmlspecialchars($vehicle['type_name']); ?></td>
                <td><span class="status status-<?php echo array_search($vehicle['status'], $status_list); ?>"><?php echo htmlspecialchars($vehicle['status']); ?></span></td>
                <td class="actions">
                    <a href="index.php?controller=vehicle&action=detail&vehicle_id=<?php echo $vehicle['vehicle_id']; ?>">Detail</a>
                    <a href="index.php?controller=vehicle&action=edit&vehicle_id=<?php echo $vehicle['vehicle_id']; ?>">Edit</a>
                    <a href="index.php?controller=vehicle&action=delete&vehicle_id=<?php echo $vehicle['vehicle_id']; ?>">Delete</a>
                    <?php if ($vehicle['status'] == 'กำลังใช้งาน') { ?>
                        <form method="post" action="index.php?controller=vehicle&action=returnVehicle" class="inline">
                            <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
                            <button type="submit" class="link-button">รับรถกลับ</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
