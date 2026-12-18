<div class="page-head"><h1>เพิ่มเหตุการณ์</h1></div>
<form class="form" method="POST" action="">
    <?php require("views/incident/_form_fields.php"); ?>
    <input type="hidden" name="controller" value="incident">
    <?php echo form_token(); ?>
    <div class="form-act">
        <button class="btn" type="submit" name="action" value="index" formnovalidate>ย้อนกลับ</button>
        <button class="btn primary" type="submit" name="action" value="addIncident">บันทึก</button>
    </div>
</form>
