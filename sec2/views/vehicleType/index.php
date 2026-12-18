<div class="banner">
    <h1>Vehicle Type</h1>
    <p>จัดการประเภทยานพาหนะ</p>
</div>
<div class="content">
    <h2>รายการประเภท</h2>
    <div class="toolbar">
        <form method="get" action="index.php" class="filters">
            <input type="hidden" name="controller" value="vehicleType">
            <input type="hidden" name="action" value="index">
            <input type="text" name="keyword" class="search" placeholder="Search type"
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="button">ค้นหา</button>
        </form>
        <form method="post" action="index.php?controller=vehicleType&action=resetId"
              onsubmit="return confirm('เรียง id ประเภทใหม่ให้ต่อกัน 1, 2, 3, ... ?');">
            <button type="submit" class="button">รีเซ็ตลำดับ id</button>
        </form>
        <a class="button button-add" href="index.php?controller=vehicleType&action=add">+ เพิ่มประเภท</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Type name</th>
            <th>จำนวนยานพาหนะ</th>
            <th>Action</th>
        </tr>
        <?php if (count($vehicle_types) == 0) { ?>
            <tr><td colspan="4" class="empty">ไม่พบประเภทยานพาหนะ</td></tr>
        <?php } ?>
        <?php foreach ($vehicle_types as $type) { ?>
            <tr>
                <td><?php echo $type['vehicle_type_id']; ?></td>
                <td><?php echo htmlspecialchars($type['type_name']); ?></td>
                <td><?php echo $type['vehicle_count']; ?></td>
                <td class="actions">
                    <a href="index.php?controller=vehicleType&action=edit&vehicle_type_id=<?php echo $type['vehicle_type_id']; ?>">Edit</a>
                    <a href="index.php?controller=vehicleType&action=delete&vehicle_type_id=<?php echo $type['vehicle_type_id']; ?>">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
