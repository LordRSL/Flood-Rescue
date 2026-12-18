<?php
require_once("models/baseStaffModel.php");
require_once("models/operatingBaseModel.php");
require_once("models/callerModel.php");
require_once("models/incidentModel.php");

class BaseStaffController
{
    // ---------- รายการ / ค้นหา / ดู ----------
    public function index($message = "", $messageType = "success") {
        $key = "";
        $staff_list = BaseStaff::getAll();
        require("views/base_staff/index.php");
    }

    public function search() {
        $key = trim($_POST["key"] ?? ($_GET["key"] ?? ""));
        $staff_list = BaseStaff::search($key);
        $message = ""; $messageType = "success";
        require("views/base_staff/index.php");
    }

    public function show() {
        $staff = BaseStaff::get($this->requestID());
        if (!$staff) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $incident_list = BaseStaff::getIncidents($staff->id);
        $report_list = BaseStaff::getReports($staff->id);
        $dispatchCount = BaseStaff::dispatchCount($staff->id);
        require("views/base_staff/show.php");
    }

    // ---------- เพิ่ม ----------
    public function addForm() {
        $staff = new BaseStaff(null, "", null);
        $errors = [];
        $this->showForm("addUI", $staff, $errors);
    }

    public function add() {
        $staff = $this->fromPost();
        $errors = $this->validate($staff);
        if ($errors) { $this->showForm("addUI", $staff, $errors); return; }

        $newID = BaseStaff::Add($staff->name, $staff->baseID);
        $this->index("เพิ่มรายการ ".BaseStaff::label($newID)." เรียบร้อยแล้ว");
    }

    // ---------- แก้ไข ----------
    public function updateForm() {
        $staff = BaseStaff::get($this->requestID());
        if (!$staff) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = [];
        $this->showForm("updateUI", $staff, $errors);
    }

    public function update() {
        $staff = $this->fromPost();
        if (!BaseStaff::get($staff->id)) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = $this->validate($staff);
        if ($errors) { $this->showForm("updateUI", $staff, $errors); return; }

        BaseStaff::update($staff->id, $staff->name, $staff->baseID);
        $this->index("แก้ไขรายการ ".BaseStaff::label($staff->id)." เรียบร้อยแล้ว");
    }

    // ---------- ลบ ----------
    public function deleteConfirm($error = "") {
        $staff = BaseStaff::get($this->requestID());
        if (!$staff) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $linked = BaseStaff::linkedCounts($staff->id);
        $total = array_sum($linked);
        require("views/base_staff/deleteConfirm.php");
    }

    public function delete() {
        $staff = BaseStaff::get($this->requestID());
        if (!$staff) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }

        if (array_sum(BaseStaff::linkedCounts($staff->id)) > 0) {
            $this->index("ลบ ".BaseStaff::label($staff->id)." ไม่ได้ เพราะมีข้อมูลเชื่อมโยง", "error");
            return;
        }
        if (strcasecmp(trim($_POST["confirmID"] ?? ""), BaseStaff::label($staff->id)) !== 0) {
            $this->deleteConfirm("รหัสที่พิมพ์ไม่ตรงกับ ".BaseStaff::label($staff->id));
            return;
        }
        BaseStaff::delete($staff->id);
        $this->index("ลบรายการ ".BaseStaff::label($staff->id)." เรียบร้อยแล้ว");
    }

    // ---------- controller ----------
    private function requestID() {
        return (int)($_POST["staffID"] ?? ($_GET["id"] ?? 0));
    }

    private function showForm($view, $staff, $errors) {
        $base_list = OperatingBase::getAll();
        require("views/base_staff/".$view.".php");
    }

    private function fromPost() {
        $baseID = trim($_POST["baseID"] ?? "");
        return new BaseStaff(
            (int)($_POST["staffID"] ?? 0) ?: null,
            trim($_POST["staffName"] ?? ""),
            ctype_digit($baseID) ? (int)$baseID : null
        );
    }

    private function validate($staff) {
        $errors = [];
        if ($staff->name === "") $errors["name"] = "กรุณากรอกชื่อ";
        elseif (mb_strlen($staff->name) > 100) $errors["name"] = "ชื่อต้องไม่เกิน 100 ตัวอักษร";

        if ($staff->baseID === null) $errors["baseID"] = "กรุณาเลือกฐานปฏิบัติการ";
        elseif (!OperatingBase::get($staff->baseID)) $errors["baseID"] = "ไม่พบฐานปฏิบัติการที่เลือก";
        return $errors;
    }
}
?>
