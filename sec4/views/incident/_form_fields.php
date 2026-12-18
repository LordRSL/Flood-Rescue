<label for="status">สถานะ</label>
<select id="status" name="status" required>
    <option value="">-- เลือก --</option>
    <?php foreach (Incident::STATUSES as $s) {
        $sel = ($s === $incident->status) ? " selected='selected'" : "";
        echo "<option value='" . h($s) . "'" . $sel . ">" . h($s) . "</option>";
    } ?>
</select>
<?php if (isset($errors['status'])) { echo "<p class='err'>" . h($errors['status']) . "</p>"; } ?>

<label for="address">ที่อยู่เกิดเหตุ</label>
<input id="address" name="address" type="text" maxlength="255" value="<?php echo h($incident->address); ?>" required>
<?php if (isset($errors['address'])) { echo "<p class='err'>" . h($errors['address']) . "</p>"; } ?>

<label for="waterLv">ระดับน้ำ</label>
<input id="waterLv" name="waterLv" type="text" maxlength="50" placeholder="เช่น ท่วมสูง 1 เมตร" value="<?php echo h($incident->waterLv); ?>">
<?php if (isset($errors['waterLv'])) { echo "<p class='err'>" . h($errors['waterLv']) . "</p>"; } ?>

<label for="callerID">ผู้แจ้งเหตุ</label>
<select id="callerID" name="callerID">
    <option value="">-- เลือก --</option>
    <option value="" <?php echo (empty($incident->callerID)) ? "selected='selected'" : ""; ?>>ไม่ระบุผู้แจ้งเหตุ</option>
    <?php foreach ($caller_list as $c): ?>
        <?php $sel = ($c->id == $incident->callerID) ? "selected='selected'" : ""; ?>
        <option value="<?php echo h($c->id); ?>" <?php echo $sel; ?>><?php echo h($c->name); ?></option>
    <?php endforeach; ?>
</select>
<?php if (isset($errors['callerID'])) { echo "<p class='err'>" . h($errors['callerID']) . "</p>"; } ?>

<label for="staffID">เจ้าหน้าที่ผู้รับเรื่อง</label>
<select id="staffID" name="staffID" required><?php echo options_html($staff_list, $incident->staffID); ?></select>
<?php if (isset($errors['staffID'])) { echo "<p class='err'>" . h($errors['staffID']) . "</p>"; } ?>
