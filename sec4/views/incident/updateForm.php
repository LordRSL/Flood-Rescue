<div class="page-head"><h1>แก้ไขเหตุการณ์ #<?php echo (int) $incident->id; ?></h1></div>
<form class="form" method="POST" action="">
    <?php require("views/incident/_form_fields.php"); ?>
    <input type="hidden" name="controller" value="incident">
    <input type="hidden" name="id" value="<?php echo h($incident->id); ?>">
    <div class="form-act">
        <button class="btn" type="submit" name="action" value="index" formnovalidate>ย้อนกลับ</button>
        <button class="btn primary" type="submit" name="action" value="update">แก้ไข</button>
    </div>
</form>
