<label for="type">ประเภท</label>
<input id="type" name="type" type="text" maxlength="100" value="<?php echo h($requirement->type); ?>" required>
<?php if (isset($errors['type'])) { echo "<p class='err'>" . h($errors['type']) . "</p>"; } ?>

<label for="description">รายละเอียด</label>
<input id="description" name="description" type="text" maxlength="255" value="<?php echo h($requirement->description); ?>">
<?php if (isset($errors['description'])) { echo "<p class='err'>" . h($errors['description']) . "</p>"; } ?>
