<?php
class FrontlineStaffController extends Controller {
    private FrontlineStaffModel $m;
    public function __construct() { $this->m = new FrontlineStaffModel(); }

    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $this->render('frontline_staff/index', ['title' => 'เจ้าหน้าที่ภาคสนาม', 'staff' => $this->m->search($q), 'q' => $q]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void {
        $this->form($this->m->find((int)($_GET['id'] ?? 0)) ?? $this->notFound());
    }

    public function store(): void  { $this->post(); $this->save(null); }
    public function update(): void { $this->post(); $this->save((int)($_POST['id'] ?? 0)); }

    public function delete(): void {
        $this->post();
        $this->tryDelete(fn() => $this->m->remove((int)($_POST['id'] ?? 0)), 'ลบเจ้าหน้าที่เรียบร้อย');
        $this->redirect('frontline_staff');
    }

    private function form(?array $row, array $old = [], array $errors = []): void {
        $this->render('frontline_staff/form', [
            'title' => $row ? 'แก้ไขเจ้าหน้าที่ภาคสนาม' : 'เพิ่มเจ้าหน้าที่ภาคสนาม', 'row' => $row, 'old' => $old,
            'errors' => $errors, 'roles' => $this->m->roles(), 'bases' => (new OperatingBaseModel())->options(),
        ]);
    }

    private function save(?int $id): void {
        $row = $id !== null ? ($this->m->find($id) ?? $this->notFound()) : null;
        $d = ['name' => $this->input('name'), 'role' => $this->input('role'), 'base_id' => (int)($_POST['base_id'] ?? 0) ?: null];
        $err = [];
        if ($d['name'] === '')                { $err['name'] = 'กรุณากรอกชื่อ'; }
        elseif (mb_strlen($d['name']) > 100)  { $err['name'] = 'ชื่อต้องไม่เกิน 100 ตัวอักษร'; }
        if ($d['role'] === '')                { $err['role'] = 'กรุณากรอกหน้าที่'; }
        elseif (mb_strlen($d['role']) > 100)  { $err['role'] = 'หน้าที่ต้องไม่เกิน 100 ตัวอักษร'; }
        if ($d['base_id'] !== null && !(new OperatingBaseModel())->find($d['base_id'])) { $err['base_id'] = 'ฐานปฏิบัติการไม่ถูกต้อง'; }
        if ($err) { $this->form($row, $d, $err); return; }

        $this->m->save($d, $id);
        flash($id ? 'แก้ไขข้อมูลเรียบร้อย' : 'เพิ่มเจ้าหน้าที่เรียบร้อย');
        $this->redirect('frontline_staff');
    }
}
