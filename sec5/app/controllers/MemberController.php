<?php
class MemberController extends Controller {
    private MemberModel $m;
    public function __construct() { $this->m = new MemberModel(); }

    public function index(): void {
        $teamId = (int)($_GET['team_id'] ?? 0) ?: null;
        $q = trim((string)($_GET['q'] ?? ''));
        $scope = in_array($_GET['scope'] ?? '', ['active', 'ended', 'all'], true) ? $_GET['scope'] : 'active';
        $this->render('member/index', [
            'title' => 'สมาชิก', 'members' => $this->m->search($teamId, $q, $scope),
            'teams' => (new TeamModel())->options(), 'teamId' => $teamId, 'q' => $q, 'scope' => $scope,
        ]);
    }

    /** หน้าประวัติการเป็นสมาชิกทีมที่สิ้นสุดแล้ว */
    public function history(): void {
        $teamId = (int)($_GET['team_id'] ?? 0) ?: null;
        $q = trim((string)($_GET['q'] ?? ''));
        $this->render('member/history', [
            'title' => 'ประวัติสมาชิกทีม',
            'members' => $this->m->search($teamId, $q, 'ended'),
            'teams' => (new TeamModel())->options(),
            'teamId' => $teamId,
            'q' => $q,
        ]);
    }

    /** เพิ่มสมาชิกเข้าทีม (รวมสมาชิกเก่าที่กลับเข้าทีม: ?front_line_id= เลือกคนให้ล่วงหน้า) */
    public function create(): void {
        $this->form(null, ['team_id' => (int)($_GET['team_id'] ?? 0), 'front_line_id' => (int)($_GET['front_line_id'] ?? 0)],
            [], (int)($_GET['back_team'] ?? 0));
    }

    /** แก้ไข = ย้ายทีม (เปลี่ยนได้แค่ทีม ประวัติเดิมยังอยู่) */
    public function edit(): void {
        $row = $this->activeRow((int)($_GET['id'] ?? 0));
        $this->form($row, ['team_id' => $row['team_id']], [], (int)($_GET['back_team'] ?? 0));
    }

    public function store(): void {
        $this->post();
        $teamId = (int)($_POST['team_id'] ?? 0);
        $staffId = (int)($_POST['front_line_id'] ?? 0);
        $err = [];
        if (!(new TeamModel())->find($teamId))            { $err['team_id'] = 'กรุณาเลือกทีม'; }
        if (!(new FrontlineStaffModel())->find($staffId)) { $err['front_line_id'] = 'กรุณาเลือกเจ้าหน้าที่'; }
        if (!$err) {
            try { $this->m->join($teamId, $staffId); }
            catch (DomainException $e) { $err['front_line_id'] = $e->getMessage(); }
        }
        if ($err) { $this->form(null, ['team_id' => $teamId, 'front_line_id' => $staffId], $err, (int)($_POST['back_team'] ?? 0)); return; }
        flash('เพิ่มสมาชิกเข้าทีมเรียบร้อย');
        $this->back();
    }

    public function update(): void {
        $this->post();
        $row = $this->activeRow((int)($_POST['id'] ?? 0));
        $teamId = (int)($_POST['team_id'] ?? 0);
        if (!(new TeamModel())->find($teamId)) {
            $this->form($row, ['team_id' => $teamId], ['team_id' => 'กรุณาเลือกทีม'], (int)($_POST['back_team'] ?? 0));
            return;
        }
        try {
            $this->m->move((int)$row['member_id'], $teamId);
            flash((int)$row['team_id'] === $teamId ? 'ไม่มีการเปลี่ยนแปลง' : 'ย้ายทีมเรียบร้อย (ประวัติทีมเดิมยังอยู่)');
        } catch (DomainException $e) {
            flash($e->getMessage(), 'err');
        }
        $this->back();
    }

    /** นำออกจากทีม = สิ้นสุดช่วงสมาชิก ไม่ลบประวัติ */
    public function leave(): void {
        $this->post();
        $this->tryDelete(fn() => $this->m->leave((int)($_POST['id'] ?? 0)), 'นำสมาชิกออกจากทีมเรียบร้อย (เก็บประวัติไว้)');
        $this->back();
    }

    private function activeRow(int $id): array {
        $row = $this->m->findFull($id) ?? $this->notFound();
        if ($row['end_at'] !== null) {
            flash('ช่วงสมาชิกนี้สิ้นสุดแล้ว แก้ไขไม่ได้ — ถ้าจะกลับเข้าทีมให้เพิ่มสมาชิกใหม่', 'err');
            $this->redirect('member', 'index', ['scope' => 'ended']);
        }
        return $row;
    }

    private function back(): never {
        $t = (int)($_POST['back_team'] ?? 0);
        $t ? $this->redirect('team', 'show', ['id' => $t]) : $this->redirect('member');
    }

    private function form(?array $row, array $old, array $errors, int $backTeam): void {
        $this->render('member/form', [
            'title' => $row ? 'ย้ายทีมสมาชิก' : 'เพิ่มสมาชิก', 'row' => $row, 'old' => $old, 'errors' => $errors,
            'teams' => (new TeamModel())->options(), 'staff' => $row ? [] : (new FrontlineStaffModel())->available(),
            'backTeam' => $backTeam,
        ]);
    }
}
