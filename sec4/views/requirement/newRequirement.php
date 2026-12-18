<div class="page-head"><h1>เพิ่มความต้องการ</h1></div>
<form class="form" method="POST" action="">
    <?php require("views/requirement/_form_fields.php"); ?>
    <input type="hidden" name="controller" value="requirement">
    <?php echo form_token(); ?>
    <div class="form-act">
        <button class="btn" type="submit" name="action" value="index" formnovalidate>ย้อนกลับ</button>
        <button class="btn primary" type="submit" name="action" value="addRequirement">บันทึก</button>
    </div>
</form>
