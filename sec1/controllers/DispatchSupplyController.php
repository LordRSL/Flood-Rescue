<?php
/**
 * Controller จัดการการเบิกเสบียงให้ทีม (dispatch_supply) ครบ CRUD
 * action: index create store edit update delete
 * การหัก/คืนเสบียงของฐานทำใน model (transaction) controller แค่ตรวจข้อมูลและแปลง error เป็นข้อความ
 */
class DispatchSupplyController extends Controller
{
    private DispatchSupply $m;

    // สร้าง model ไว้ใช้ตลอดคลาส
    public function __construct()
    {
        $this->m = new DispatchSupply();
    }

    // แสดงรายการเบิก: กรองตามทีม (?team=) และค้นหา (?q=) -> แบ่งหน้า -> render
    public function index(): void
    {
        $q    = trim($_GET['q'] ?? '');
        $team = (int)($_GET['team'] ?? 0);
        [$rows, $pg] = paginate($this->m->all($q, $team), (int)($_GET['page'] ?? 1));
        $this->render('dispatch_supply/index', [
            'title' => 'การเบิกเสบียง', 'rows' => $rows, 'pg' => $pg,
            'teams' => Lookup::teams(), 'q' => $q, 'team' => $team,
        ]);
    }

    // ไปหน้าฟอร์มเบิก (ฟอร์มว่าง)
    public function create(): void
    {
        $this->form('บันทึกการเบิกเสบียง', ['dispatch_supply_id' => '', 'dispatch_team_id' => '', 'base_supply_id' => '', 'quantity' => '']);
    }

    // ไปหน้าฟอร์มแก้ไขการเบิก: ดึงข้อมูลเดิมมาใส่ฟอร์ม
    public function edit(): void
    {
        $item = $this->m->find($this->intParam('id'));
        if (!$item) {
            set_flash('error', 'ไม่พบรายการเบิกที่ต้องการแก้ไข');
            redirect(url('dispatch_supply'));
        }
        $this->form('แก้ไขการเบิกเสบียง', $item);
    }

    // รับฟอร์มเบิก (POST) -> ใช้ save() ร่วมกับ update
    public function store(): void
    {
        $this->save(0);
    }

    // รับฟอร์มแก้ไข (POST) -> ใช้ save() พร้อม id
    public function update(): void
    {
        $this->save($this->intParam('id'));
    }

    // ตรวจข้อมูล (เลือกทีม/เสบียงแล้ว, จำนวนเป็นจำนวนเต็ม >= 1) -> ให้ model บันทึกและหักเสบียง
    // DomainException = เสบียงในฐานไม่พอ / ไม่พบรายการ -> แสดงเป็น error ในฟอร์ม, 1452 = ทีมหรือเสบียงไม่มีจริง (FK)
    private function save(int $id): void
    {
        $this->post();
        $teamId = $this->intPost('dispatch_team_id', 1);
        $bsId   = $this->intPost('base_supply_id', 1);
        $qty    = $this->intPost('quantity', 1);
        $item = [
            'dispatch_supply_id' => $id ?: '',
            'dispatch_team_id'   => $teamId ?? '',
            'base_supply_id'     => $bsId ?? '',
            'quantity'           => $_POST['quantity'] ?? '',
        ];
        $errors = [];
        if ($teamId === null) $errors[] = 'กรุณาเลือกทีมที่รับของ';
        if ($bsId === null)   $errors[] = 'กรุณาเลือกเสบียงที่จะเบิก';
        if ($qty === null)    $errors[] = 'จำนวนที่เบิกต้องเป็นจำนวนเต็มตั้งแต่ 1 ขึ้นไป';

        if (!$errors) {
            try {
                if ($id) {
                    $this->m->update($id, $teamId, $bsId, $qty);
                } else {
                    $this->m->create($teamId, $bsId, $qty);
                }
                set_flash('success', $id ? 'บันทึกการแก้ไขแล้ว และปรับเสบียงในฐานให้แล้ว' : 'บันทึกการเบิกแล้ว และหักเสบียงในฐานให้แล้ว');
                redirect(url('dispatch_supply'));
            } catch (DomainException $e) {
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                if (($e->errorInfo[1] ?? 0) != 1452) throw $e;
                $errors[] = 'ไม่พบใบสั่งการหรือเสบียงที่เลือก';
            }
        }
        $this->form($id ? 'แก้ไขการเบิกเสบียง' : 'บันทึกการเบิกเสบียง', $item, $errors);
    }

    // หน้ายืนยันการลบ (GET): แสดงรายละเอียดรายการ ให้กด "ยืนยันการลบ" (ส่ง POST ไป delete) หรือ "ยกเลิก"
    public function confirmDelete(): void
    {
        $id = $this->intParam('id');
        $item = null;
        foreach ($this->m->all() as $r) {
            if ((int)$r['dispatch_supply_id'] === $id) { $item = $r; break; }
        }
        if (!$item) {
            set_flash('error', 'ไม่พบรายการเบิกที่ต้องการลบ');
            redirect(url('dispatch_supply'));
        }
        $this->renderConfirm(
            'ยืนยันการลบรายการเบิก',
            [
                'รหัสการเบิก'    => code('DS', $id),
                'เวลาที่เบิก'    => fmt_date($item['issued_at'] ?? $item['dispatched_at'] ?? null),
                'ใบสั่งการ / ทีม' => trim(code('DT', $item['dispatch_team_id']) . ' ' . ($item['team_name'] ?? '')),
                'เบิกจากฐาน'    => trim(code('OB', $item['base_id'], 2) . ' ' . ($item['base_name'] ?? '')),
                'ประเภทเสบียง'  => $item['category_name'],
                'จำนวนที่เบิก'   => fmt_int($item['quantity']),
            ],
            url('dispatch_supply', 'delete', ['id' => $id]),
            url('dispatch_supply'),
            'เมื่อลบแล้ว จำนวนที่เบิกจะถูกคืนเข้าเสบียงของฐาน และไม่สามารถกู้คืนรายการนี้ได้'
        );
    }

    // ลบการเบิก (POST เท่านั้น): model จะคืนจำนวนเข้าเสบียงของฐานให้ในขั้นตอนเดียวกัน
    public function delete(): void
    {
        $this->post();
        try {
            $this->m->delete($this->intParam('id'));
            set_flash('success', 'ลบรายการเบิกแล้ว และคืนจำนวนเข้าเสบียงของฐานให้แล้ว');
        } catch (DomainException $e) {
            set_flash('error', $e->getMessage());
        }
        redirect(url('dispatch_supply'));
    }

    // เตรียมข้อมูลฟอร์ม: รหัส DS-xxx และรายการ drop-down ทีม/เสบียงของฐาน (แสดงจำนวนคงเหลือ) แล้ว render
    private function form(string $title, array $item, array $errors = []): void
    {
        $code = $item['dispatch_supply_id'] !== '' ? code('DS', $item['dispatch_supply_id']) : code('DS', Lookup::nextId('dispatch_supply', 'dispatch_supply_id'));
        $this->render('dispatch_supply/form', [
            'title' => $title, 'item' => $item, 'errors' => $errors, 'code' => $code,
            'teams' => Lookup::teams(), 'stock' => Lookup::stockItems(),
        ]);
    }
}
