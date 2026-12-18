<label for="detail">รายละเอียดรายงาน</label>
<textarea id="detail" name="detail" rows="5" required><?php echo h($report->detail); ?></textarea>
<?php if (isset($errors['detail'])) { echo "<p class='err'>" . h($errors['detail']) . "</p>"; } ?>

<label for="staffID">เจ้าหน้าที่ผู้รายงาน</label>
<select id="staffID" name="staffID" required><?php echo options_html($staff_list, $report->staffID); ?></select>
<?php if (isset($errors['staffID'])) { echo "<p class='err'>" . h($errors['staffID']) . "</p>"; } ?>

<label for="teamID">ทีมที่ส่งไปปฏิบัติงาน</label>
<select id="teamID" name="teamID" required><?php echo options_html($team_list, $report->teamID); ?></select>
<?php if (isset($errors['teamID'])) { echo "<p class='err'>" . h($errors['teamID']) . "</p>"; } ?>

<label for="reqID">ความต้องการที่เกี่ยวข้อง</label>
<select id="reqID" name="reqID" required>
    <option value="">-- เลือก --</option>
    <?php foreach ($req_list as $q) {
        $sel = ((string) $q->id === (string) $report->reqID) ? " selected='selected'" : "";
        $label = $q->type;
        if (trim((string) $q->description) !== '' && trim((string) $q->description) !== '-') {
            $label .= " - " . $q->description;   // ไม่มีรายละเอียด (เช่น "ไม่มีความต้องการเพิ่มเติม") แสดงแค่ชื่อประเภท
        }
        echo "<option value='" . h($q->id) . "'" . $sel . ">" . h($label) . "</option>";
    } ?>
</select>
<?php if (isset($errors['reqID'])) { echo "<p class='err'>" . h($errors['reqID']) . "</p>"; } ?>
