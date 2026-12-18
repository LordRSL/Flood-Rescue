<div class="banner">
    <h1>Delete Vehicle Type</h1>
    <p>ยืนยันการลบประเภทยานพาหนะ</p>
</div>
<div class="content">
    <table class="detail">
        <tr><th>รหัส</th><td><?php echo $vehicle_type['vehicle_type_id']; ?></td></tr>
        <tr><th>ชื่อประเภท</th><td><?php echo htmlspecialchars($vehicle_type['type_name']); ?></td></tr>
    </table>

    <form method="post" action="index.php?controller=vehicleType&action=destroy">
        <input type="hidden" name="vehicle_type_id" value="<?php echo $vehicle_type['vehicle_type_id']; ?>">
        <div class="form-buttons">
            <a class="button" href="index.php?controller=vehicleType&action=index">ยกเลิก</a>
            <button type="submit" class="button button-danger">ยืนยันลบ</button>
        </div>
    </form>
</div>
