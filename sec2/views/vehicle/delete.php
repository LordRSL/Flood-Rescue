<div class="banner">
    <h1>Delete Vehicle</h1>
    <p>ยืนยันการลบยานพาหนะ</p>
</div>
<div class="content">
    <table class="detail">
        <tr><th>รหัส</th><td><?php echo $vehicle['vehicle_id']; ?></td></tr>
        <tr><th>ชื่อยานพาหนะ</th><td><?php echo htmlspecialchars($vehicle['name']); ?></td></tr>
        <tr><th>ประเภท</th><td><?php echo htmlspecialchars($vehicle['type_name']); ?></td></tr>
        <tr><th>สถานะ</th><td><?php echo htmlspecialchars($vehicle['status']); ?></td></tr>
    </table>

    <form method="post" action="index.php?controller=vehicle&action=destroy">
        <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['vehicle_id']; ?>">
        <div class="form-buttons">
            <a class="button" href="index.php?controller=vehicle&action=index">ยกเลิก</a>
            <button type="submit" class="button button-danger">ยืนยันลบ</button>
        </div>
    </form>
</div>
