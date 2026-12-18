<?php
class IncidentController
{
    public function index($message = '', $type = 'ok')
    {
        $flash = flash_get();   // ข้อความแจ้งผลจากการเพิ่ม/แก้ไข/ลบ ก่อน redirect
        if ($flash && $message === '') {
            $message = $flash['msg'];
            $type = $flash['type'];
        }
        $key = '';
        $incident_list = Incident::getAll();
        require_once('views/incident/index_incident.php');
    }

    public function search()
    {
        $key = trim(isset($_POST['key']) ? $_POST['key'] : (isset($_GET['key']) ? $_GET['key'] : ''));
        $incident_list = Incident::search($key);
        $message = '';
        $type = 'ok';
        require_once('views/incident/index_incident.php');
    }

    public function show()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        $incident = Incident::get($id);
        if (!$incident) {
            $this->notFound();
            return;
        }
        $team_list = Incident::teams($incident->id);
        $report_list = Incident::reports($incident->id);
        require_once('views/incident/show_incident.php');
    }

    // ---------- Create ----------
    public function newIncident($incident = null, $errors = array())
    {
        if ($incident === null) {
            $incident = new Incident('', Incident::STATUSES[0], '', '', '', '', '', '', '', '');
        }
        $staff_list  = BaseStaff::getAll();
        $caller_list = Caller::getSelectable();   // ไม่รวมผู้แจ้งที่ปิดใช้งาน
        require_once('views/incident/newIncident.php');
    }

    public function addIncident()
    {
        if (!consume_token()) {   // ฟอร์มนี้ถูกส่งไปแล้ว (กดซ้ำ / Refresh / Back) ไม่สร้างข้อมูลซ้ำ
            flash_set('ข้อมูลนี้ถูกบันทึกไปแล้ว ไม่สร้างซ้ำ');
            redirect_to('incident');
        }
        $incident = $this->fromPost();
        $errors = $this->validate($incident);
        if (count($errors) > 0) {
            $this->newIncident($incident, $errors);
            return;
        }
        if (Incident::add($incident->status, $incident->address, $incident->waterLv, $incident->staffID, $incident->callerID)) {
            flash_set('เพิ่มเหตุการณ์เรียบร้อยแล้ว');
            redirect_to('incident');
        } else {
            flash_set('เพิ่มเหตุการณ์ไม่สำเร็จ', 'err');
            redirect_to('incident');
        }
    }

    // ---------- Update ----------
    public function updateForm($incident = null, $errors = array())
    {
        if ($incident === null) {
            $incident = Incident::get(isset($_GET['id']) ? $_GET['id'] : 0);
        }
        if (!$incident) {
            $this->notFound();
            return;
        }
        $stored = Incident::get($incident->id);   // ผู้แจ้งที่บันทึกไว้เดิม (ถ้าถูกปิดใช้งานแล้ว ยังคงเป็นค่าเดิมได้)
        $staff_list  = BaseStaff::getAll();
        $caller_list = Caller::getSelectable($stored ? $stored->callerID : null);
        require_once('views/incident/updateForm.php');
    }

    public function update()
    {
        $incident = $this->fromPost();
        $stored = Incident::get($incident->id);
        if (!$stored) {
            $this->notFound();
            return;
        }
        $errors = $this->validate($incident, $stored->callerID);
        if (count($errors) > 0) {
            $this->updateForm($incident, $errors);
            return;
        }
        if (Incident::update($incident->id, $incident->status, $incident->address, $incident->waterLv, $incident->staffID, $incident->callerID)) {
            flash_set('แก้ไขเหตุการณ์เรียบร้อยแล้ว');
            redirect_to('incident');
        } else {
            flash_set('แก้ไขเหตุการณ์ไม่สำเร็จ', 'err');
            redirect_to('incident');
        }
    }

    // ---------- Delete ----------
    public function deleteConfirm()
    {
        $incident = Incident::get(isset($_GET['id']) ? $_GET['id'] : 0);
        if (!$incident) {
            $this->notFound();
            return;
        }
        // ดึงเฉพาะทีมที่ยังปฏิบัติงานไม่เสร็จ ('ส่งออกแล้ว' หรือ 'กำลังปฏิบัติงาน')
        $team_list = Incident::activeTeams($incident->id);
        require_once('views/incident/deleteConfirm.php');
    }

    public function delete()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        if (Incident::delete($id)) {
            flash_set('ลบเหตุการณ์เรียบร้อยแล้ว');
            redirect_to('incident');
        } else {
            flash_set('ลบไม่ได้ เพราะมีทีมที่ถูกส่งไปปฏิบัติงานในเหตุการณ์นี้อยู่ (ต้องลบข้อมูลการส่งทีมก่อน)', 'err');
            redirect_to('incident');
        }
    }

    // ---------- helper ----------
    private function fromPost()
    {
        // หากส่งค่าว่างมา ให้กำหนดเป็น null
        $callerID = !empty($_POST['callerID']) ? $_POST['callerID'] : null;

        return new Incident(
            isset($_POST['id']) ? $_POST['id'] : '',
            trim(isset($_POST['status']) ? $_POST['status'] : ''),
            trim(isset($_POST['address']) ? $_POST['address'] : ''),
            trim(isset($_POST['waterLv']) ? $_POST['waterLv'] : ''),
            isset($_POST['staffID']) ? $_POST['staffID'] : '',
            '',
            $callerID, // แก้ไขตรงนี้: ส่ง $callerID ที่เป็น null เข้าไปแทนค่าว่าง
            '', '', ''
        );
    }

    // $currentCallerID = ผู้แจ้งที่บันทึกอยู่เดิม (ใช้ตอนแก้ไข) เพื่อให้คงค่าเดิมได้แม้ถูกปิดใช้งานไปแล้ว
    private function validate($r, $currentCallerID = null)
    {
        $errors = array();
        if (!in_array($r->status, Incident::STATUSES, true)) {
            $errors['status'] = 'กรุณาเลือกสถานะ';
        }
        if ($r->address === '') {
            $errors['address'] = 'กรุณากรอกที่อยู่เกิดเหตุ';
        } elseif (mb_strlen($r->address) > 255) {
            $errors['address'] = 'ที่อยู่ต้องไม่เกิน 255 ตัวอักษร';
        }
        if (mb_strlen($r->waterLv) > 50) {
            $errors['waterLv'] = 'ระดับน้ำต้องไม่เกิน 50 ตัวอักษร';
        }
        if (!empty($r->callerID) && !in_list($r->callerID, Caller::getSelectable($currentCallerID))) {
            $errors['callerID'] = Caller::isInactive($r->callerID)
                ? 'ผู้แจ้งเหตุรายนี้ถูกปิดใช้งาน ไม่สามารถเลือกได้'
                : 'ผู้แจ้งเหตุไม่ถูกต้อง';
        }
        if (!in_list($r->staffID, BaseStaff::getAll())) {
            $errors['staffID'] = 'กรุณาเลือกเจ้าหน้าที่ผู้รับเรื่อง';
        }
        return $errors;
    }

    private function notFound()
    {
        $message = 'ไม่พบเหตุการณ์ที่ต้องการ';
        require_once('views/pages/error.php');
    }
}