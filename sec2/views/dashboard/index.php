<div class="banner">
    <h1>Dashboard</h1>
    <p>ข้อมูลโดยรวมของยานพาหนะ ประเภท และการส่งยานพาหนะ</p>
</div>
<div class="content">
    <!-- จำนวนรวม -->
    <h2>ภาพรวม</h2>
    <table>
        <tr>
            <th>ข้อมูล</th>
            <th>จำนวน</th>
            <th>ตาราง</th>
        </tr>
        <tr>
            <td>ยานพาหนะ</td>
            <td><?php echo $vehicle_total; ?></td>
            <td>vehicles</td>
        </tr>
        <tr>
            <td>ประเภทยานพาหนะ</td>
            <td><?php echo $type_total; ?></td>
            <td>vehicle_type</td>
        </tr>
        <tr>
            <td>การส่งยานพาหนะ</td>
            <td><?php echo $dispatch_total; ?></td>
            <td>dispatch_Vehicle</td>
        </tr>
    </table>

    <div class="two-column">
        <!-- รถตามสถานะ -->
        <div>
            <h2>ยานพาหนะตามสถานะ</h2>
            <table>
                <tr>
                    <th>สถานะ</th>
                    <th>จำนวน</th>
                </tr>
                <?php foreach ($statuses as $status) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($status['status']); ?></td>
                        <td><?php echo $status['vehicle_count']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <!-- รถแต่ละประเภท -->
        <div>
            <h2>สรุปรายประเภท</h2>
            <table>
                <tr>
                    <th>ประเภท</th>
                    <th>ชื่อรถ</th>
                    <th>จำนวน</th>
                    <th>พร้อมใช้</th>
                </tr>
                <?php if (count($types) == 0) { ?>
                    <tr><td colspan="4" class="empty">ไม่พบข้อมูล</td></tr>
                <?php } ?>
                <?php foreach ($types as $type) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($type['type_name']); ?></td>
                        <td>
                            <?php
                            if ($type['vehicle_names'] == '') {
                                echo '-';
                            } else {
                                foreach (explode('|', $type['vehicle_names']) as $vehicle_name) {
                                    echo htmlspecialchars($vehicle_name) . '<br>';
                                }
                            }
                            ?>
                        </td>
                        <td><?php echo $type['vehicle_count']; ?></td>
                        <td><?php echo (int)$type['ready_count']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="two-column">
        <!-- รถที่พร้อมใช้ -->
        <div>
            <h2>รถที่พร้อมใช้งาน</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>ชื่อรถ</th>
                    <th>ประเภท</th>
                    <th>ศูนย์</th>
                </tr>
                <?php if (count($ready_vehicles) == 0) { ?>
                    <tr><td colspan="4" class="empty">ไม่มีรถที่พร้อมใช้งาน</td></tr>
                <?php } ?>
                <?php foreach ($ready_vehicles as $vehicle) { ?>
                    <tr>
                        <td><?php echo $vehicle['vehicle_id']; ?></td>
                        <td><?php echo htmlspecialchars($vehicle['name']); ?></td>
                        <td><?php echo htmlspecialchars($vehicle['type_name']); ?></td>
                        <td><?php echo $vehicle['address_description'] ? htmlspecialchars(explode(' ', trim(str_replace('ศูนย์ปฏิบัติการ', '', $vehicle['address_description'])))[0]) : '-'; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <!-- การส่งล่าสุด -->
        <div>
            <h2>การส่งยานพาหนะล่าสุด</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>ทีม</th>
                    <th>รอบการส่ง</th>
                    <th>ชื่อรถ</th>
                </tr>
                <?php if (count($recent_dispatches) == 0) { ?>
                    <tr><td colspan="4" class="empty">ไม่พบข้อมูล</td></tr>
                <?php } ?>
                <?php foreach ($recent_dispatches as $dispatch) { ?>
                    <tr>
                        <td><?php echo $dispatch['dispatch_vehicle_id']; ?></td>
                        <td><?php echo htmlspecialchars($dispatch['teamname']); ?></td>
                        <td>#<?php echo $dispatch['dispatch_team_id']; ?></td>
                        <td><?php echo htmlspecialchars($dispatch['name']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
