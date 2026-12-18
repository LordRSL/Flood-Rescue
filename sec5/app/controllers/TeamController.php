<?php
class TeamController extends Controller {
    private TeamModel $m;
    public function __construct() { $this->m = new TeamModel(); }

    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $this->render('team/index', ['title' => 'ชุดปฏิบัติการ', 'teams' => $this->m->search($q), 'q' => $q]);
    }

    /** หน้ารายละเอียดทีม: แท็บสมาชิกทีม (frontline_Staff) + แท็บผู้จัดทีม (base_Staff) */
    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $team = $this->m->findWithStats($id) ?? $this->notFound();
        $this->render('team/show', [
            'title' => 'สร้าง/แก้ไขทีม', 'team' => $team,
            'members' => $this->m->members($id), 'past' => $this->m->pastMembers($id), 'organizers' => $this->m->organizers($id),
        ]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void {
        $team = $this->m->find((int)($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->form($team);
    }

    public function store(): void  { $this->post(); $this->save(null); }
    public function update(): void { $this->post(); $this->save((int)($_POST['id'] ?? 0)); }

    public function delete(): void {
        $this->post();
        $this->tryDelete(fn() => $this->m->remove((int)($_POST['id'] ?? 0)), 'ลบทีมเรียบร้อย');
        $this->redirect('team');
    }

    private function form(?array $team, array $old = [], array $errors = []): void {
        $this->render('team/form', [
            'title' => $team ? 'แก้ไขทีม' : 'สร้างทีม', 'team' => $team, 'old' => $old, 'errors' => $errors,
        ]);
    }

    private function save(?int $id): void {
        $team = $id !== null ? ($this->m->find($id) ?? $this->notFound()) : null;
        $d = ['teamname' => $this->input('teamname'), 'type' => $this->input('type')];
        $err = [];
        if ($d['teamname'] === '')                  { $err['teamname'] = 'กรุณากรอกชื่อทีม'; }
        elseif (mb_strlen($d['teamname']) > 50)     { $err['teamname'] = 'ชื่อทีมต้องไม่เกิน 50 ตัวอักษร'; }
        elseif ($this->m->nameTaken($d['teamname'], $id)) { $err['teamname'] = 'มีชื่อทีมนี้อยู่แล้ว'; }
        if (!in_array($d['type'], TeamModel::TYPES, true)) { $err['type'] = 'กรุณาเลือกประเภททีม'; }
        if ($err) { $this->form($team, $d, $err); return; }

        $newId = $this->m->save($d, $id);
        flash($id ? 'แก้ไขทีมเรียบร้อย' : 'สร้างทีมเรียบร้อย');
        // สร้างเสร็จแล้วไปหน้าทีมเพื่อเพิ่มสมาชิกต่อได้เลย
        $id ? $this->redirect('team') : $this->redirect('team', 'show', ['id' => $newId]);
    }
}
