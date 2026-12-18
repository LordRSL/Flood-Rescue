<?php
require_once("models/callerRequireModel.php");
require_once("models/callerModel.php");
require_once("models/incidentModel.php");

class CallerRequireController
{
    public function index($message = "", $messageType = "success")
    {
        $key = "";
        $caller_require_list = CallerRequire::getAll();
        require("views/caller_require/index.php");
    }

    public function search()
    {
        $key = trim($_POST["key"] ?? ($_GET["key"] ?? ""));
        $caller_require_list = CallerRequire::search($key);
        $message = "";
        $messageType = "success";
        require("views/caller_require/index.php");
    }

    public function addForm()
    {
        $caller_require = new CallerRequire(null, "", "");
        $errors = [];
        $this->showForm("addUI", $caller_require, $errors);
    }

    public function add()
    {
        $item = $this->fromPost();
        $errors = $this->validate($item);
        if (!$errors && CallerRequire::existsPair($item->incidentID, $item->requirementID)) {
            $errors["pair"] = "เหตุการณ์นี้มีความต้องการประเภทนี้อยู่แล้ว";
        }
        if ($errors) {
            $this->showForm("addUI", $item, $errors);
            return;
        }

        $newID = CallerRequire::add($item->incidentID, $item->requirementID);
        if (!$newID) {
            $this->index("ไม่สามารถเพิ่มรายการได้ กรุณาตรวจสอบข้อมูลและ Foreign Key", "error");
            return;
        }
        $this->index("เพิ่มรายการ " . CallerRequire::label($newID) . " เรียบร้อยแล้ว");
    }

    public function updateForm()
    {
        $item = CallerRequire::get($this->requestID());
        if (!$item) {
            $this->index("ไม่พบรายการที่ต้องการ", "error");
            return;
        }
        $errors = [];
        $this->showForm("updateUI", $item, $errors);
    }

    public function update()
    {
        $item = $this->fromPost();
        $stored = CallerRequire::get($item->id);
        if (!$stored) {
            $this->index("ไม่พบรายการที่ต้องการ", "error");
            return;
        }

        $errors = $this->validate($item);
        if (!$errors && CallerRequire::existsPair($item->incidentID, $item->requirementID, $item->id)) {
            $errors["pair"] = "เหตุการณ์นี้มีความต้องการประเภทนี้อยู่แล้ว";
        }
        if ($errors) {
            $this->showForm("updateUI", $item, $errors);
            return;
        }

        if (CallerRequire::update($item->id, $item->incidentID, $item->requirementID)) {
            $this->index("แก้ไขรายการ " . CallerRequire::label($item->id) . " เรียบร้อยแล้ว");
        } else {
            $this->index("ไม่สามารถแก้ไขรายการได้ กรุณาตรวจสอบข้อมูล", "error");
        }
    }

    public function deleteConfirm()
    {
        $caller_require = CallerRequire::get($this->requestID());
        if (!$caller_require) {
            $this->index("ไม่พบรายการที่ต้องการ", "error");
            return;
        }
        require("views/caller_require/deleteConfirm.php");
    }

    public function delete()
    {
        $id = $this->requestID();
        $item = CallerRequire::get($id);
        if (!$item) {
            $this->index("ไม่พบรายการที่ต้องการ", "error");
            return;
        }

        if (CallerRequire::delete($id)) {
            $this->index("ลบรายการ " . CallerRequire::label($id) . " เรียบร้อยแล้ว");
        } else {
            $this->index("ไม่สามารถลบรายการได้ เนื่องจากมีข้อมูลอื่นอ้างอิงอยู่", "error");
        }
    }

    private function requestID()
    {
        return (int)($_POST["callerRequireID"] ?? ($_GET["id"] ?? 0));
    }

    private function showForm($view, $caller_require, $errors)
{
    $incident_list = CallerRequire::getIncidentOptions();
    $requirement_list = CallerRequire::getRequirementOptions();
    require("views/caller_require/" . $view . ".php");
}

    private function fromPost()
    {
        return new CallerRequire(
            (int)($_POST["callerRequireID"] ?? 0) ?: null,
            (int)($_POST["incidentID"] ?? 0),
            (int)($_POST["requirementID"] ?? 0)
        );
    }

    private function validate($item)
    {
        $errors = [];
        if ($item->incidentID <= 0 || !CallerRequire::incidentExists($item->incidentID)) {
            $errors["incidentID"] = "กรุณาเลือกเหตุการณ์ (Incident) ที่มีอยู่ในระบบ";
        }
        if ($item->requirementID <= 0 || !CallerRequire::requirementExists($item->requirementID)) {
            $errors["requirementID"] = "กรุณาเลือกประเภทความต้องการที่มีอยู่ในระบบ";
        }
        return $errors;
    }
}
?>
