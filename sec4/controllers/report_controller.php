<?php
class ReportController
{
    public function index($message = '', $type = 'ok')
    {
        $flash = flash_get();   // ข้อความแจ้งผลจากการเพิ่ม/แก้ไข/ลบ ก่อน redirect
        if ($flash && $message === '') {
            $message = $flash['msg'];
            $type = $flash['type'];
        }
        $key = '';
        $report_list = Report::getAll();
        require_once('views/report/index_report.php');
    }

    public function search()
    {
        $key = trim(isset($_POST['key']) ? $_POST['key'] : (isset($_GET['key']) ? $_GET['key'] : ''));
        $report_list = Report::search($key);
        $message = '';
        $type = 'ok';
        require_once('views/report/index_report.php');
    }

    public function show()
    {
        $report = Report::get(isset($_GET['id']) ? $_GET['id'] : 0);
        if (!$report) {
            $this->notFound();
            return;
        }
        require_once('views/report/show_report.php');
    }

    // ---------- Create ----------
    public function newReport($report = null, $errors = array())
    {
        if ($report === null) {
            $report = new Report('', '', '', '', '', '', '', '', '', '');
        }
        $staff_list = BaseStaff::getAll();
        $team_list  = DispatchTeam::getAll();
        $req_list   = Requirement::getAll();
        require_once('views/report/newReport.php');
    }

    public function addReport()
    {
        if (!consume_token()) {   // ฟอร์มนี้ถูกส่งไปแล้ว (กดซ้ำ / Refresh / Back) ไม่สร้างข้อมูลซ้ำ
            flash_set('ข้อมูลนี้ถูกบันทึกไปแล้ว ไม่สร้างซ้ำ');
            redirect_to('report');
        }
        $report = $this->fromPost();
        $errors = $this->validate($report);
        if (count($errors) > 0) {
            $this->newReport($report, $errors);
            return;
        }
        if (Report::add($report->detail, $report->staffID, $report->teamID, $report->reqID)) {
            flash_set('เพิ่มรายงานเรียบร้อยแล้ว');
            redirect_to('report');
        } else {
            flash_set('เพิ่มรายงานไม่สำเร็จ', 'err');
            redirect_to('report');
        }
    }

    // ---------- Update ----------
    public function updateForm($report = null, $errors = array())
    {
        if ($report === null) {
            $report = Report::get(isset($_GET['id']) ? $_GET['id'] : 0);
        }
        if (!$report) {
            $this->notFound();
            return;
        }
        $staff_list = BaseStaff::getAll();
        $team_list  = DispatchTeam::getAll();
        $req_list   = Requirement::getAll();
        require_once('views/report/updateForm.php');
    }

    public function update()
    {
        $report = $this->fromPost();
        if (!Report::get($report->id)) {
            $this->notFound();
            return;
        }
        $errors = $this->validate($report);
        if (count($errors) > 0) {
            $this->updateForm($report, $errors);
            return;
        }
        if (Report::update($report->id, $report->detail, $report->staffID, $report->teamID, $report->reqID)) {
            flash_set('แก้ไขรายงานเรียบร้อยแล้ว');
            redirect_to('report');
        } else {
            flash_set('แก้ไขรายงานไม่สำเร็จ', 'err');
            redirect_to('report');
        }
    }

    // ---------- Delete ----------
    public function deleteConfirm()
    {
        $report = Report::get(isset($_GET['id']) ? $_GET['id'] : 0);
        if (!$report) {
            $this->notFound();
            return;
        }
        require_once('views/report/deleteConfirm.php');
    }

    public function delete()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        if (Report::delete($id)) {
            flash_set('ลบรายงานเรียบร้อยแล้ว');
            redirect_to('report');
        } else {
            flash_set('ลบรายงานไม่สำเร็จ', 'err');
            redirect_to('report');
        }
    }

    // ---------- helper ----------
    private function fromPost()
    {
        return new Report(
            isset($_POST['id']) ? $_POST['id'] : '',
            trim(isset($_POST['detail']) ? $_POST['detail'] : ''),
            isset($_POST['staffID']) ? $_POST['staffID'] : '',
            '',
            isset($_POST['teamID']) ? $_POST['teamID'] : '',
            '', '',
            isset($_POST['reqID']) ? $_POST['reqID'] : '',
            '', ''
        );
    }

    private function validate($r)
    {
        $errors = array();
        if ($r->detail === '') {
            $errors['detail'] = 'กรุณากรอกรายละเอียดรายงาน';
        }
        if (!in_list($r->staffID, BaseStaff::getAll())) {
            $errors['staffID'] = 'กรุณาเลือกเจ้าหน้าที่ผู้รายงาน';
        }
        if (!in_list($r->teamID, DispatchTeam::getAll())) {
            $errors['teamID'] = 'กรุณาเลือกทีมที่ส่งไปปฏิบัติงาน';
        }
        if (!in_list($r->reqID, Requirement::getAll())) {
            $errors['reqID'] = 'กรุณาเลือกความต้องการ';
        }
        return $errors;
    }

    private function notFound()
    {
        $message = 'ไม่พบรายงานที่ต้องการ';
        require_once('views/pages/error.php');
    }
}
