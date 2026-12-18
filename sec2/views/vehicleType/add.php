<div class="banner">
    <h1>Add Vehicle Type</h1>
    <p>เพิ่มประเภทยานพาหนะ</p>
</div>
<div class="content">
    <a class="button button-back" href="index.php?controller=vehicleType&action=index">กลับ</a>

    <form method="post" action="index.php?controller=vehicleType&action=insert" class="form">
        <label for="type_name">ชื่อประเภท</label>
        <input type="text" id="type_name" name="type_name" required>

        <div class="form-buttons">
            <a class="button" href="index.php?controller=vehicleType&action=index">ยกเลิก</a>
            <button type="submit" class="button">บันทึก/เพิ่ม</button>
        </div>
    </form>
</div>
