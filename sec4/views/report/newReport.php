<div class="page-head"><h1>เพิ่มรายงาน</h1></div>
<form class="form" method="POST" action="">
    <?php require("views/report/_form_fields.php"); ?>
    <input type="hidden" name="controller" value="report">
    <?php echo form_token(); ?>
    <div class="form-act">
        <button class="btn" type="submit" name="action" value="index" formnovalidate>ย้อนกลับ</button>
        <button class="btn primary" type="submit" name="action" value="addReport">บันทึก</button>
    </div>
</form>
