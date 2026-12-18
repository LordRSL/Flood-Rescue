<div class="banner">
    <h1>Edit Vehicle Type</h1>
    <p>แก้ไขประเภทยานพาหนะ</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=vehicleType&action=index">กลับ</a>

    <form method="post" action="index.php?controller=vehicleType&action=update" class="form">
        <input type="hidden" name="vehicle_type_id" value="<?php echo $vehicle_type['vehicle_type_id']; ?>">

        <label>รหัส</label>
        <span class="auto-id"><?php echo $vehicle_type['vehicle_type_id']; ?></span>

        <label for="type_name">ชื่อประเภท</label>
        <input type="text" id="type_name" name="type_name" required value="<?php echo htmlspecialchars($vehicle_type['type_name']); ?>">

        <div class="form-buttons">
            <a class="button" href="index.php?controller=vehicleType&action=index">ยกเลิก</a>
            <button type="submit" class="button">บันทึก</button>
        </div>
    </form>
</div>
