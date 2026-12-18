<?php
class RequirementController
{
    // หน้าแรกของ requirement (รับข้อความแจ้งผลจาก action อื่นได้)
    public function index($message = '', $type = 'ok')
    {
        $flash = flash_get();   // ข้อความแจ้งผลจากการเพิ่ม/แก้ไข/ลบ ก่อน redirect
        if ($flash && $message === '') {
            $message = $flash['msg'];
            $type = $flash['type'];
        }
        $key = '';
        $requirement_list = Requirement::getAll();
        $caller_require_counts = $this->getCallerRequireCounts();
        require_once('views/requirement/index_requirement.php');
    }

    public function search()
    {
        $key = trim(isset($_POST['key']) ? $_POST['key'] : (isset($_GET['key']) ? $_GET['key'] : ''));
        $requirement_list = Requirement::search($key);
        $caller_require_counts = $this->getCallerRequireCounts();
        $message = '';
        $type = 'ok';
        require_once('views/requirement/index_requirement.php');
    }

    // ---------- Create ----------
    public function newRequirement($requirement = null, $errors = array())
    {
        if ($requirement === null) {
            $requirement = new Requirement('', '', '', 0);
        }
        require_once('views/requirement/newRequirement.php');
    }

    public function addRequirement()
    {
        if (!consume_token()) {   // ฟอร์มนี้ถูกส่งไปแล้ว (กดซ้ำ / Refresh / Back) ไม่สร้างข้อมูลซ้ำ
            flash_set('ข้อมูลนี้ถูกบันทึกไปแล้ว ไม่สร้างซ้ำ');
            redirect_to('requirement');
        }
        $requirement = $this->fromPost();
        $errors = $this->validate($requirement);
        if (count($errors) > 0) {
            $this->newRequirement($requirement, $errors);
            return;
        }
        if (Requirement::add($requirement->type, $requirement->description)) {
            flash_set('เพิ่มความต้องการเรียบร้อยแล้ว');
            redirect_to('requirement');
        } else {
            flash_set('เพิ่มความต้องการไม่สำเร็จ', 'err');
            redirect_to('requirement');
        }
    }

    // ---------- Update ----------
    public function updateForm($requirement = null, $errors = array())
    {
        if ($requirement === null) {
            $requirement = Requirement::get(isset($_GET['id']) ? $_GET['id'] : 0);
        }
        if (!$requirement) {
            $this->notFound();
            return;
        }
        require_once('views/requirement/updateForm.php');
    }

    public function update()
    {
        $requirement = $this->fromPost();
        if (!Requirement::get($requirement->id)) {
            $this->notFound();
            return;
        }
        $errors = $this->validate($requirement);
        if (count($errors) > 0) {
            $this->updateForm($requirement, $errors);
            return;
        }
        if (Requirement::update($requirement->id, $requirement->type, $requirement->description)) {
            flash_set('แก้ไขความต้องการเรียบร้อยแล้ว');
            redirect_to('requirement');
        } else {
            flash_set('แก้ไขความต้องการไม่สำเร็จ', 'err');
            redirect_to('requirement');
        }
    }

    // ---------- Delete ----------
    public function deleteConfirm()
    {
        $requirement = Requirement::get(isset($_GET['id']) ? $_GET['id'] : 0);
        if (!$requirement) {
            $this->notFound();
            return;
        }
        require_once('views/requirement/deleteConfirm.php');
    }

    public function delete()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        if (Requirement::delete($id)) {
            flash_set('ลบความต้องการเรียบร้อยแล้ว');
            redirect_to('requirement');
        } else {
            flash_set('ลบไม่ได้ เพราะมีรายงานหรือผู้แจ้งเหตุที่อ้างอิงความต้องการนี้อยู่', 'err');
            redirect_to('requirement');
        }
    }

    // ---------- helper ----------
    private function fromPost()
    {
        return new Requirement(
            isset($_POST['id']) ? $_POST['id'] : '',
            trim(isset($_POST['type']) ? $_POST['type'] : ''),
            trim(isset($_POST['description']) ? $_POST['description'] : ''),
            0
        );
    }

    private function validate($r)
    {
        $errors = array();
        if ($r->type === '') {
            $errors['type'] = 'กรุณากรอกประเภทความต้องการ';
        } elseif (mb_strlen($r->type) > 100) {
            $errors['type'] = 'ประเภทต้องไม่เกิน 100 ตัวอักษร';
        }
        if (mb_strlen($r->description) > 255) {
            $errors['description'] = 'รายละเอียดต้องไม่เกิน 255 ตัวอักษร';
        }
        return $errors;
    }

    private function notFound()
    {
        $message = 'ไม่พบความต้องการที่ต้องการ';
        require_once('views/pages/error.php');
    }

    private function getCallerRequireCounts()
    {
        $counts = array();
        require("connection_connect.php");
        $sql = "SELECT requirement_id, COUNT(*) AS total FROM caller_Require GROUP BY requirement_id";
        $result = $conn->query($sql);
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $counts[$row['requirement_id']] = (int)$row['total'];
            }
        }
        
        require("connection_close.php");
        return $counts;
    }
}
