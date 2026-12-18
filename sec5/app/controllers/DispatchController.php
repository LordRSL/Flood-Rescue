<?php
/** ส่งทีมปฏิบัติการ (dispatch_Team): รายการ / สร้าง (เลือกเหตุ → เลือกทีม → ตรวจสอบ → ยืนยัน) / แก้ไข / ลบ */
class DispatchController extends Controller {
    private DispatchModel $m;
    private IncidentModel $inc;
    private TeamModel $teams;

    public function __construct() {
        $this->m = new DispatchModel();
        $this->inc = new IncidentModel();
        $this->teams = new TeamModel();
    }

    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        $this->render('dispatch/index', ['title' => 'ส่งทีมปฏิบัติการ', 'rows' => $this->m->search($q), 'q' => $q]);
    }

    /**
     * ส่ง Requirement ของ Incident เป็น JSON
     * รองรับ incident_id สำหรับหน้า create และ dispatch_team_id สำหรับหน้า Vehicle/Supply
     */
    public function requirements(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');

        $dispatchTeamId = (int)($_GET['dispatch_team_id'] ?? 0);
        $incidentId = (int)($_GET['incident_id'] ?? 0);

        // ถ้าระบุ dispatch_team_id ให้หา Incident จากใบสั่งการนั้น
        if ($dispatchTeamId > 0) {
            $dispatchRow = $this->m->find($dispatchTeamId);
            $incidentId = $dispatchRow ? (int)$dispatchRow['incident_id'] : 0;
        }

        if ($incidentId <= 0 || !$this->inc->findFull($incidentId)) {
            http_response_code(400);
            echo json_encode(
                ['requirements' => [], 'error' => 'ไม่พบ Incident หรือรายการส่งทีมที่ระบุ'],
                JSON_UNESCAPED_UNICODE
            );
            return;
        }

        try {
            echo json_encode(
                [
                    'incident_id' => $incidentId,
                    'dispatch_team_id' => $dispatchTeamId ?: null,
                    'requirements' => $this->m->requirementsForIncident($incidentId),
                ],
                JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
            );
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(
                ['requirements' => [], 'error' => 'ไม่สามารถโหลด Requirement ได้'],
                JSON_UNESCAPED_UNICODE
            );
        }
    }

    /** หน้าแสดง Requirement ของรายการส่งทีมแต่ละรายการ */
    public function requirements_view(): void {
        $dispatchTeamId = (int)($_GET['id'] ?? 0);
        $row = $this->m->findForRequirementView($dispatchTeamId);
        if (!$row) {
            $this->notFound();
        }

        $this->render('dispatch/requirements', [
            'title' => 'ความต้องการของเหตุการณ์',
            'row' => $row,
            'requirements' => $this->m->requirementsForIncident((int)$row['incident_id']),
        ]);
    }

    /* ---------- สร้าง ---------- */
    public function create(): void {
        $this->createForm((int)($_GET['incident_id'] ?? 0), []);
    }

    /** ขั้นตรวจสอบ: ตรวจข้อมูลที่เลือก แล้วแสดงสรุปให้ยืนยัน */
    public function review(): void {
        $this->post();
        [$incident, $picked, $err] = $this->checkPicked();
        if ($err) { $this->createForm((int)($_POST['incident_id'] ?? 0), $this->ids(), $err); return; }
        $this->render('dispatch/review', [
            'title' => 'ตรวจสอบการส่งทีม',
            'incident' => $incident,
            'picked' => $picked,
            'requirements' => $this->m->requirementsForIncident((int)$incident['incident_id']),
        ]);
    }

    public function store(): void {
        $this->post();
        [$incident, $picked, $err] = $this->checkPicked();
        if ($err) { $this->createForm((int)($_POST['incident_id'] ?? 0), $this->ids(), $err); return; }
        $this->m->createMany((int)$incident['incident_id'], (int)$incident['base_staff_id'], array_column($picked, 'team_id'));
        flash('ส่งทีมออกปฏิบัติการ ' . count($picked) . ' ทีม สำหรับ ' . code('INC-', (int)$incident['incident_id']) . ' เรียบร้อย');
        $this->redirect('dispatch');
    }

    /* ---------- แก้ไข ---------- */
    public function edit(): void {
        $row = $this->m->find((int)($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->editForm($row, $row, []);
    }

    public function update(): void {
        $this->post();
        $id = (int)($_POST['id'] ?? 0);
        $row = $this->m->find($id) ?? $this->notFound();
        $d = [
            'incident_id' => (int)($_POST['incident_id'] ?? 0),
            'team_id'     => (int)($_POST['team_id'] ?? 0),
            'status'      => $this->input('status'),
        ];
        $err = [];
        $incident = $this->inc->find($d['incident_id']);
        if (!$incident)                                  { $err['incident_id'] = 'กรุณาเลือกเหตุการณ์'; }
        if (!$this->teams->find($d['team_id']))          { $err['team_id'] = 'กรุณาเลือกทีม'; }
        if (!in_array($d['status'], DispatchModel::STATUSES, true)) { $err['status'] = 'กรุณาเลือกสถานะ'; }
        if (!$err && in_array($d['status'], DispatchModel::ACTIVE, true)) {
            $c = $this->m->activeConflict($d['team_id'], $id);
            if ($c !== null) { $err['team_id'] = 'ทีมนี้กำลังปฏิบัติงานที่ ' . code('INC-', $c) . ' อยู่แล้ว'; }
        }
        if ($err) { $this->editForm($row, $d, $err); return; }

        // ผู้สั่งส่ง = เจ้าหน้าที่ศูนย์ที่รับผิดชอบเหตุนั้น
        $this->m->updateRow($id, $d['incident_id'], $d['team_id'], (int)$incident['base_staff_id'], $d['status']);
        flash('แก้ไขใบสั่งการ ' . code('Di-', $id) . ' เรียบร้อย');
        $this->redirect('dispatch');
    }

    public function delete(): void {
        $this->post();
        $this->tryDelete(fn() => $this->m->remove((int)($_POST['id'] ?? 0)), 'ลบใบสั่งการเรียบร้อย');
        $this->redirect('dispatch');
    }

    /* ---------- helpers ---------- */
    private function ids(): array {
        return array_values(array_filter(array_unique(array_map('intval', (array)($_POST['team_ids'] ?? [])))));
    }

    /** ตรวจเหตุ + ทีมที่เลือก: คืน [incident, ทีมที่เลือก, errors] */
    private function checkPicked(): array {
        $err = [];
        $incident = $this->inc->findFull((int)($_POST['incident_id'] ?? 0));
        if (!$incident)                                  { $err[] = 'กรุณาเลือกเหตุการณ์'; }
        elseif ($incident['status'] === 'เสร็จสิ้น')      { $err[] = 'เหตุการณ์นี้เสร็จสิ้นแล้ว ส่งทีมเพิ่มไม่ได้'; }

        $picked = [];
        foreach ($this->ids() as $tid) {
            $t = $this->teams->find($tid);
            if (!$t) { continue; }
            $c = $this->m->activeConflict($tid);
            if ($c !== null) { $err[] = $t['teamname'] . ' กำลังปฏิบัติงานที่ ' . code('INC-', $c) . ' อยู่แล้ว'; }
            $picked[] = $t;
        }
        if (!$picked) { $err[] = 'กรุณาเลือกทีมอย่างน้อย 1 ทีม'; }
        return [$incident, $picked, $err];
    }

    private function createForm(int $selIncident, array $selTeams, array $errors = []): void {
        $this->render('dispatch/create', [
            'title' => 'สร้างรายการส่งทีม', 'incidents' => $this->inc->openList(), 'teams' => $this->m->teamPicker(),
            'selIncident' => $selIncident, 'selTeams' => $selTeams, 'errors' => $errors,
            'requirements' => $this->m->requirementsForIncident($selIncident),
        ]);
    }

    private function editForm(array $row, array $old, array $errors): void {
        $this->render('dispatch/edit', [
            'title' => 'แก้ไขทีมปฏิบัติการ', 'row' => $row, 'old' => $old, 'errors' => $errors,
            'incidents' => $this->inc->options(), 'teams' => $this->teams->options(), 'statuses' => DispatchModel::STATUSES,
        ]);
    }
}
