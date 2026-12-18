<div class="banner">
    <h1>Edit Vehicle</h1>
    <p>แก้ไขยานพาหนะ</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=vehicle&action=index">กลับ</a>

    <form method="post" action="index.php?controller=vehicle&action=update" class="form">
        <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">

        <label>รหัส</label>
        <span class="auto-id"><?php echo $vehicle['vehicle_id']; ?></span>

        <label for="name">ชื่อยานพาหนะ</label>
        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($vehicle['name']); ?>">

        <label for="vehicle_type_id">ประเภท</label>
        <select id="vehicle_type_id" name="vehicle_type_id" required>
            <?php foreach ($vehicle_types as $type) { ?>
                <option value="<?php echo $type['vehicle_type_id']; ?>"
                    <?php echo $type['vehicle_type_id'] == $vehicle['vehicle_type_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($type['type_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label for="status">สถานะ</label>
        <select id="status" name="status" required>
            <?php foreach ($status_list as $status_option) { ?>
                <option value="<?php echo $status_option; ?>" <?php echo $status_option == $vehicle['status'] ? 'selected' : ''; ?>>
                    <?php echo $status_option; ?>
                </option>
            <?php } ?>
        </select>

        <label for="base_id">ศูนย์ปฏิบัติการ</label>
        <select id="base_id" name="base_id">
            <option value="">ไม่ระบุ</option>
            <?php foreach ($bases as $base) { ?>
                <option value="<?php echo $base['base_id']; ?>"
                    <?php echo $base['base_id'] == $vehicle['base_id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($base['address_description']); ?>
                </option>
            <?php } ?>
        </select>

        <div class="form-buttons">
            <a class="button" href="index.php?controller=vehicle&action=index">ยกเลิก</a>
            <button type="submit" class="button">บันทึก</button>
        </div>
    </form>
</div>
