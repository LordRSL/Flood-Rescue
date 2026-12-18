<?php
require_once("models/operatingBaseModel.php");
require_once("models/baseStaffModel.php");
require_once("models/callerModel.php");

class OperatingBaseController
{
    // ---------- รายการ / ค้นหา / ดู ----------
    public function index($message = "", $messageType = "success") {
        $key = "";
        $base_list = OperatingBase::getAll();
        require("views/operating_base/index.php");
    }

    public function search() {
        $key = trim($_POST["key"] ?? ($_GET["key"] ?? ""));
        $base_list = OperatingBase::search($key);
        $message = ""; $messageType = "success";
        require("views/operating_base/index.php");
    }

    public function show() {
        $base = OperatingBase::get($this->requestID());
        if (!$base) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $staff_list     = OperatingBase::getStaff($base->id);
        $caller_list    = OperatingBase::getCallers($base->id);
        $frontline_list = OperatingBase::getFrontline($base->id);
        $vehicle_list   = OperatingBase::getVehicles($base->id);
        $supply_list    = OperatingBase::getSupplies($base->id);
        require("views/operating_base/show.php");
    }

    // ---------- เพิ่ม ----------
    public function addForm() {
        $base = new OperatingBase(null, "", "");
        $errors = [];
        require("views/operating_base/addUI.php");
    }

    public function add() {
        $base = $this->fromPost();
        $errors = $this->validate($base);
        if ($errors) { require("views/operating_base/addUI.php"); return; }

        $newID = OperatingBase::Add($base->phone, $base->address);
        $this->index("เพิ่มรายการ ".OperatingBase::label($newID)." เรียบร้อยแล้ว");
    }

    // ---------- แก้ไข ----------
    public function updateForm() {
        $base = OperatingBase::get($this->requestID());
        if (!$base) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = [];
        require("views/operating_base/updateUI.php");
    }

    public function update() {
        $base = $this->fromPost();
        if (!OperatingBase::get($base->id)) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = $this->validate($base);
        if ($errors) { require("views/operating_base/updateUI.php"); return; }

        OperatingBase::update($base->id, $base->phone, $base->address);
        $this->index("แก้ไขรายการ ".OperatingBase::label($base->id)." เรียบร้อยแล้ว");
    }

    // ---------- ลบ ----------
    public function deleteConfirm($error = "") {
        $base = OperatingBase::get($this->requestID());
        if (!$base) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $linked = OperatingBase::linkedCounts($base->id);
        $total = array_sum($linked);
        require("views/operating_base/deleteConfirm.php");
    }

    public function delete() {
        $base = OperatingBase::get($this->requestID());
        if (!$base) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }

        if (array_sum(OperatingBase::linkedCounts($base->id)) > 0) {
            $this->index("ลบ ".OperatingBase::label($base->id)." ไม่ได้ เพราะมีข้อมูลเชื่อมโยง", "error");
            return;
        }
        if (strcasecmp(trim($_POST["confirmID"] ?? ""), OperatingBase::label($base->id)) !== 0) {
            $this->deleteConfirm("รหัสที่พิมพ์ไม่ตรงกับ ".OperatingBase::label($base->id));
            return;
        }
        OperatingBase::delete($base->id);
        $this->index("ลบรายการ ".OperatingBase::label($base->id)." เรียบร้อยแล้ว");
    }

    // ---------- controller ----------
    private function requestID() {
        return (int)($_POST["baseID"] ?? ($_GET["id"] ?? 0));
    }

    private function fromPost() {
        return new OperatingBase(
            (int)($_POST["baseID"] ?? 0) ?: null,
            trim($_POST["basePhone"] ?? ""),
            trim($_POST["baseAddress"] ?? "")
        );
    }

    private function validate($base) {
        $errors = [];
        $phone = preg_replace('/[\s\-]/', '', $base->phone);
        if ($phone === "") $errors["phone"] = "กรุณากรอกเบอร์โทร";
        elseif (!preg_match('/^0\d{8,9}$/', $phone)) $errors["phone"] = "เบอร์โทรต้องเป็นตัวเลข 9-10 หลัก ขึ้นต้นด้วย 0";
        $base->phone = $phone;

        if ($base->address === "") $errors["address"] = "กรุณากรอกที่อยู่/รายละเอียดฐาน";
        elseif (mb_strlen($base->address) > 255) $errors["address"] = "ต้องไม่เกิน 255 ตัวอักษร";
        return $errors;
    }
}
?>
