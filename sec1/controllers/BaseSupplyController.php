<?php
/**
 * Controller จัดการเสบียงประจำฐาน (base_supplies) ครบ CRUD + กรอง
 * action: index create store edit update delete
 * ข้อมูลที่ drop-down ต้องใช้ (ฐาน, ประเภท) ดึงผ่านคลาส Lookup
 */
class BaseSupplyController extends Controller
{
    private BaseSupply $m;

    // สร้าง model ไว้ใช้ตลอดคลาส
    public function __construct()
    {
        $this->m = new BaseSupply();
    }

    // แสดงรายการ: อ่านตัวกรอง q (คำค้น) / base (ฐาน) / status (ok,low,out)
    // -> ดึงข้อมูล -> คำนวณสถานะแต่ละแถว -> กรองสถานะ -> แบ่งหน้า -> render
    public function index(): void
    {
        $q      = trim($_GET['q'] ?? '');
        $base   = (int)($_GET['base'] ?? 0);
        $status = in_array($_GET['status'] ?? '', ['ok', 'low', 'out'], true) ? $_GET['status'] : '';

        $rows = $this->m->all($q, $base);
        foreach ($rows as &$r) {
            $r['status'] = supply_status((int)$r['quantity']);
        }
        unset($r);
        if ($status !== '') {
            $rows = array_values(array_filter($rows, fn($r) => $r['status']['key'] === $status));
        }

        $bases = Lookup::bases();
        $baseName = '';
        foreach ($bases as $b) {
            if ((int)$b['base_id'] === $base) $baseName = $b['label'];
        }
        [$slice, $pg] = paginate($rows, (int)($_GET['page'] ?? 1));
        $this->render('base_supply/index', [
            'title' => 'เสบียงประจำฐาน', 'rows' => $slice, 'pg' => $pg, 'bases' => $bases,
            'q' => $q, 'base' => $base, 'status' => $status, 'baseName' => $baseName,
        ]);
    }

    // ไปหน้าฟอร์มเพิ่ม (ถ้ามาจากการกรองฐานอยู่ จะเลือกฐานนั้นให้ล่วงหน้า)
    public function create(): void
    {
        $this->form('เพิ่มเสบียงประจำฐาน', ['base_supply_id' => '', 'base_id' => (int)($_GET['base'] ?? 0), 'category_id' => '', 'quantity' => '']);
    }

    // ไปหน้าฟอร์มแก้ไข: ดึงข้อมูลเดิมมาใส่ฟอร์ม
    public function edit(): void
    {
        $item = $this->m->find($this->intParam('id'));
        if (!$item) {
            set_flash('error', 'ไม่พบรายการเสบียงที่ต้องการแก้ไข');
            redirect(url('base_supply'));
        }
        $this->form('แก้ไขเสบียงประจำฐาน', $item);
    }

    // รับฟอร์มเพิ่ม (POST) -> ใช้ save() ร่วมกับ update
    public function store(): void
    {
        $this->save(0);
    }

    // รับฟอร์มแก้ไข (POST) -> ใช้ save() พร้อม id
    public function update(): void
    {
        $this->save($this->intParam('id'));
    }

    // ตรวจข้อมูล (เลือกฐาน/ประเภทแล้ว, จำนวนเป็นจำนวนเต็ม >= 0) -> บันทึก
    // ดัก error จากฐานข้อมูล: 1062 = ฐานนี้มีประเภทนี้แล้ว (UNIQUE), 1452 = ฐาน/ประเภทไม่มีจริง (FK)
    private function save(int $id): void
    {
        $this->post();
        $baseId = $this->intPost('base_id', 1);
        $catId  = $this->intPost('category_id', 1);
        $qty    = $this->intPost('quantity', 0);
        $item = [
            'base_supply_id' => $id ?: '',
            'base_id'        => $baseId ?? '',
            'category_id'    => $catId ?? '',
            'quantity'       => $_POST['quantity'] ?? '',
        ];
        $errors = [];
        if ($baseId === null) $errors[] = 'กรุณาเลือกฐานปฏิบัติการ';
        if ($catId === null)  $errors[] = 'กรุณาเลือกประเภทเสบียง';
        if ($qty === null)    $errors[] = 'จำนวนต้องเป็นจำนวนเต็มตั้งแต่ 0 ขึ้นไป';

        if (!$errors) {
            try {
                if ($id) {
                    $this->m->update($id, $baseId, $catId, $qty);
                } else {
                    $this->m->create($baseId, $catId, $qty);
                }
                set_flash('success', $id ? 'บันทึกการแก้ไขแล้ว' : 'เพิ่มเสบียงประจำฐานแล้ว');
                redirect(url('base_supply', 'index', ['base' => $baseId]));
            } catch (PDOException $e) {
                $code = $e->errorInfo[1] ?? 0;
                if ($code == 1062)      $errors[] = 'ฐานนี้มีเสบียงประเภทนี้อยู่แล้ว ให้แก้ไขรายการเดิมแทน';
                elseif ($code == 1452)  $errors[] = 'ไม่พบฐานหรือประเภทเสบียงที่เลือก';
                else throw $e;
            }
        }
        $this->form($id ? 'แก้ไขเสบียงประจำฐาน' : 'เพิ่มเสบียงประจำฐาน', $item, $errors);
    }

    // หน้ายืนยันการลบ (GET): แสดงรายละเอียดรายการ ให้กด "ยืนยันการลบ" (ส่ง POST ไป delete) หรือ "ยกเลิก"
    public function confirmDelete(): void
    {
        $id = $this->intParam('id');
        $item = null;
        foreach ($this->m->all() as $r) {
            if ((int)$r['base_supply_id'] === $id) { $item = $r; break; }
        }
        if (!$item) {
            set_flash('error', 'ไม่พบรายการเสบียงที่ต้องการลบ');
            redirect(url('base_supply'));
        }
        $this->renderConfirm(
            'ยืนยันการลบเสบียงประจำฐาน',
            [
                'รหัสรายการ'   => code('BS', $id),
                'ฐานปฏิบัติการ' => trim(code('OB', $item['base_id'], 2) . ' ' . ($item['base_name'] ?? '')),
                'ประเภทเสบียง' => $item['category_name'],
                'จำนวนคงเหลือ' => fmt_int($item['quantity']),
            ],
            url('base_supply', 'delete', ['id' => $id]),
            url('base_supply', 'index', ['base' => (int)$item['base_id']]),
            'เมื่อลบแล้วจะไม่สามารถกู้คืนได้ (ถ้ามีประวัติการเบิกอ้างอิงรายการนี้อยู่ ระบบจะไม่อนุญาตให้ลบ)'
        );
    }

    // ลบ (POST เท่านั้น): ถ้ามีประวัติเบิกอ้างอิงอยู่ FK จะกัน (error 1451) -> แจ้งข้อความแทนหน้าพัง
    public function delete(): void
    {
        $this->post();
        try {
            $this->m->delete($this->intParam('id'));
            set_flash('success', 'ลบรายการเสบียงแล้ว');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) != 1451) throw $e;
            set_flash('error', 'ลบไม่ได้ เพราะมีประวัติการเบิกอ้างอิงรายการนี้อยู่');
        }
        redirect(url('base_supply'));
    }

    // เตรียมข้อมูลฟอร์ม: รหัส BS-xxx และรายการ drop-down ฐาน/ประเภท แล้ว render
    private function form(string $title, array $item, array $errors = []): void
    {
        $code = $item['base_supply_id'] !== '' ? code('BS', $item['base_supply_id']) : code('BS', Lookup::nextId('base_supplies', 'base_supply_id'));
        $this->render('base_supply/form', [
            'title' => $title, 'item' => $item, 'errors' => $errors, 'code' => $code,
            'bases' => Lookup::bases(), 'categories' => Lookup::categories(),
        ]);
    }
}
