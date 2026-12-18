<?php
require_once("models/callerModel.php");
require_once("models/operatingBaseModel.php");
require_once("models/incidentModel.php");
require_once("models/baseStaffModel.php");

class CallersController
{
    // ---------- รายการ / ค้นหา / ดู ----------
    public function index($message = "", $messageType = "success") {
        $key = "";
        $caller_list = Caller::getAll();
        require("views/callers/index.php");
    }

    public function search() {
        $key = trim($_POST["key"] ?? ($_GET["key"] ?? ""));
        $caller_list = Caller::search($key);
        $message = ""; $messageType = "success";
        require("views/callers/index.php");
    }

    public function show() {
        $caller = Caller::get($this->requestID());
        if (!$caller) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $incident_list = Caller::getIncidents($caller->id);
        $requirement_list = Caller::getRequirements($caller->id);
        require("views/callers/show.php");
    }

    // ---------- เพิ่ม ----------
    public function addForm() {
        $caller = new Caller(null, "", "", "", "", null, date("Y-m-d\\TH:i"), "ติดต่อแล้ว");
        $errors = [];
        $this->showForm("addUI", $caller, $errors);
    }

    public function add() {
        $caller = $this->fromPost();
        $errors = $this->validate($caller);
        if ($errors) { $this->showForm("addUI", $caller, $errors); return; }

        $newID = Caller::Add($caller->name, $caller->phone,
                             $this->nullIfEmpty($caller->requirement), $caller->baseID,
                             $this->toDatabaseDateTime($caller->contactTime), $caller->status);
        $this->index("เพิ่มรายการ ".Caller::label($newID)." เรียบร้อยแล้ว");
    }

    // ---------- แก้ไข ----------
    public function updateForm() {
        $caller = Caller::get($this->requestID());
        if (!$caller) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = [];
        $this->showForm("updateUI", $caller, $errors);
    }

    public function update() {
        $caller = $this->fromPost();
        if (!Caller::get($caller->id)) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $errors = $this->validate($caller);
        if ($errors) { $this->showForm("updateUI", $caller, $errors); return; }

        Caller::update($caller->id, $caller->name, $caller->phone,
                       $this->nullIfEmpty($caller->requirement), $caller->baseID,
                       $this->toDatabaseDateTime($caller->contactTime), $caller->status);
        $this->index("แก้ไขรายการ ".Caller::label($caller->id)." เรียบร้อยแล้ว");
    }

    // ---------- ลบ ----------
    public function deleteConfirm($error = "") {
        $caller = Caller::get($this->requestID());
        if (!$caller) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        $linked = Caller::linkedCounts($caller->id);
        $total = array_sum($linked);
        $incident_list = Caller::getIncidents($caller->id);
        $requirement_list = Caller::getRequirements($caller->id);
        require("views/callers/deleteConfirm.php");
    }

    public function delete() {
        $caller = Caller::get($this->requestID());
        if (!$caller) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }

        if (array_sum(Caller::linkedCounts($caller->id)) > 0) {
            $this->index("ลบ ".Caller::label($caller->id)." ไม่ได้ เพราะมีข้อมูลเชื่อมโยง", "error");
            return;
        }
        if (strcasecmp(trim($_POST["confirmID"] ?? ""), Caller::label($caller->id)) !== 0) {
            $this->deleteConfirm("รหัสที่พิมพ์ไม่ตรงกับ ".Caller::label($caller->id));
            return;
        }
        Caller::delete($caller->id);
        $this->index("ลบรายการ ".Caller::label($caller->id)." เรียบร้อยแล้ว");
    }

    public function deactivate() {
        $caller = Caller::get($this->requestID());
        if (!$caller) { $this->index("ไม่พบรายการที่ต้องการ", "error"); return; }
        Caller::deactivate($caller->id);
        $this->index("เปลี่ยนสถานะ ".Caller::label($caller->id)." เป็นปิดใช้งานแล้ว");
    }

    // ---------- controller ----------
    private function requestID() {
        return (int)($_POST["callerID"] ?? ($_GET["id"] ?? 0));
    }

    private function nullIfEmpty($v) {
        return $v === "" ? null : $v;
    }

    // ตรวจว่าเป็นวันและเวลาที่มีอยู่จริง (กันค่าอย่าง 2026-02-31T10:00 ที่ PHP จะปัดเป็นวันอื่นเงียบๆ)
    private function isValidDateTime($value) {
        $dateTime = DateTime::createFromFormat('Y-m-d\\TH:i', $value);
        return $dateTime && $dateTime->format('Y-m-d\\TH:i') === $value;
    }

    // แปลงค่าจาก input datetime-local เป็นรูปแบบ MySQL DATETIME
    private function toDatabaseDateTime($value) {
        $dateTime = DateTime::createFromFormat('Y-m-d\\TH:i', $value);
        return $dateTime ? $dateTime->format('Y-m-d H:i:s') : null;
    }

    private function showForm($view, $caller, $errors) {
        $base_list = OperatingBase::getAll();
        require("views/callers/".$view.".php");
    }

    private function fromPost() {
        $baseID = trim($_POST["baseID"] ?? "");
        $caller = new Caller(
            (int)($_POST["callerID"] ?? 0) ?: null,
            trim($_POST["callerName"] ?? ""),
            trim($_POST["callerPhone"] ?? ""),
            trim($_POST["requirement"] ?? ""),
            ctype_digit($baseID) ? (int)$baseID : null,
            trim($_POST["contactTime"] ?? ""),
            trim($_POST["status"] ?? "")
        );
        return $caller;
    }

    private function validate($caller) {
        $errors = [];

        if ($caller->name === "") $errors["name"] = "กรุณากรอกชื่อ";
        elseif (mb_strlen($caller->name) > 100) $errors["name"] = "ชื่อต้องไม่เกิน 100 ตัวอักษร";

        $phone = preg_replace('/[\s\-]/', '', $caller->phone);
        if ($phone === "") $errors["phone"] = "กรุณากรอกเบอร์โทร";
        elseif (!preg_match('/^0\d{9}$/', $phone)) $errors["phone"] = "เบอร์โทรต้องเป็นตัวเลข 10 หลัก ขึ้นต้นด้วย 0";
        $caller->phone = $phone;

        if ($caller->baseID === null) $errors["baseID"] = "กรุณาเลือกฐานปฏิบัติการ";
        elseif (!OperatingBase::get($caller->baseID)) $errors["baseID"] = "ไม่พบฐานปฏิบัติการที่เลือก";


        if (empty($caller->contactTime)) {
            $errors["contactTime"] = "กรุณาระบุวันและเวลาที่ติดต่อ";
        } elseif (!$this->isValidDateTime($caller->contactTime)) {
            $errors["contactTime"] = "กรุณาระบุวันและเวลาให้ถูกต้อง";
        }

        if (!in_array($caller->status, Caller::STATUS_LIST, true)) $errors["status"] = "กรุณาเลือกสถานะ";
        if (mb_strlen($caller->requirement) > 255) $errors["requirement"] = "ความต้องการต้องไม่เกิน 255 ตัวอักษร";

        return $errors;
    }
}
?>
