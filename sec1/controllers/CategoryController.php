<?php
/**
 * Controller จัดการประเภทเสบียง (supply_category) ครบ CRUD
 * action: index(แสดง/ค้นหา) create(ฟอร์มเพิ่ม) store(บันทึกเพิ่ม) edit(ฟอร์มแก้) update(บันทึกแก้) delete(ลบ)
 * หน้าที่ของ controller: รับค่า -> ตรวจข้อมูล -> เรียก model -> เลือก view หรือ redirect (ไม่เขียน SQL ที่นี่)
 */
class CategoryController extends Controller
{
    private SupplyCategory $m;

    // สร้าง model ไว้ใช้ตลอดคลาส
    public function __construct()
    {
        $this->m = new SupplyCategory();
    }

    // แสดงรายการ: อ่านคำค้น ?q= -> ให้ model ดึง -> แบ่งหน้า -> ส่งไป view category/index
    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        [$rows, $pg] = paginate($this->m->all($q), (int)($_GET['page'] ?? 1));
        $this->render('category/index', ['title' => 'ประเภทเสบียง', 'rows' => $rows, 'pg' => $pg, 'q' => $q]);
    }

    // ไปหน้าฟอร์มเพิ่ม (ฟอร์มว่าง)
    public function create(): void
    {
        $this->form('เพิ่มประเภทเสบียง', ['category_id' => '', 'category_name' => '']);
    }

    // ไปหน้าฟอร์มแก้ไข: ดึงข้อมูลเดิมมาใส่ฟอร์ม ถ้าไม่พบ id นั้นให้แจ้งเตือนแล้วกลับหน้ารายการ
    public function edit(): void
    {
        $item = $this->m->find($this->intParam('id'));
        if (!$item) {
            set_flash('error', 'ไม่พบประเภทเสบียงที่ต้องการแก้ไข');
            redirect(url('category'));
        }
        $this->form('แก้ไขประเภทเสบียง', $item);
    }

    // รับฟอร์มเพิ่ม (POST) -> ใช้ save() ร่วมกับ update โดย id = 0 แปลว่าเพิ่มใหม่
    public function store(): void
    {
        $this->save(0);
    }

    // รับฟอร์มแก้ไข (POST) -> ใช้ save() พร้อม id ที่จะแก้
    public function update(): void
    {
        $this->save($this->intParam('id'));
    }

    // ตรวจข้อมูล (ห้ามว่าง, ไม่เกิน 100 ตัวอักษร) -> บันทึก -> สำเร็จ: flash + redirect กลับรายการ
    // ถ้าผิดพลาด (ชื่อซ้ำ error 1062) หรือข้อมูลไม่ผ่าน: แสดงฟอร์มเดิมพร้อมข้อความ error และค่าที่กรอกไว้
    private function save(int $id): void
    {
        $this->post();
        $item = ['category_id' => $id ?: '', 'category_name' => trim($_POST['category_name'] ?? '')];
        $errors = [];
        if ($item['category_name'] === '') {
            $errors[] = 'กรุณากรอกชื่อประเภทเสบียง';
        } elseif (str_len($item['category_name']) > 100) {
            $errors[] = 'ชื่อประเภทเสบียงต้องไม่เกิน 100 ตัวอักษร';
        }

        if (!$errors) {
            try {
                if ($id) {
                    $this->m->update($id, $item['category_name']);
                } else {
                    $this->m->create($item['category_name']);
                }
                set_flash('success', $id ? 'บันทึกการแก้ไขแล้ว' : 'เพิ่มประเภทเสบียงแล้ว');
                redirect(url('category'));
            } catch (PDOException $e) {
                if (($e->errorInfo[1] ?? 0) != 1062) throw $e;
                $errors[] = 'มีประเภทเสบียงชื่อ "' . $item['category_name'] . '" อยู่แล้ว';
            }
        }
        $this->form($id ? 'แก้ไขประเภทเสบียง' : 'เพิ่มประเภทเสบียง', $item, $errors);
    }

    // หน้ายืนยันการลบ (GET): แสดงรายละเอียดรายการ ให้กด "ยืนยันการลบ" (ส่ง POST ไป delete) หรือ "ยกเลิก"
    public function confirmDelete(): void
    {
        $id = $this->intParam('id');
        $item = null;
        foreach ($this->m->all() as $r) {
            if ((int)$r['category_id'] === $id) { $item = $r; break; }
        }
        if (!$item) {
            set_flash('error', 'ไม่พบประเภทเสบียงที่ต้องการลบ');
            redirect(url('category'));
        }
        $used = (int)$item['used_count'];
        $this->renderConfirm(
            'ยืนยันการลบประเภทเสบียง',
            ['รหัสประเภท' => code('SC', $id), 'ชื่อประเภทเสบียง' => $item['category_name']],
            url('category', 'delete', ['id' => $id]),
            url('category'),
            'เมื่อลบแล้วจะไม่สามารถกู้คืนได้',
            $used > 0 ? "ลบไม่ได้ เพราะมีเสบียงประจำฐานใช้ประเภทนี้อยู่ $used รายการ ลบรายการเสบียงที่เกี่ยวข้องก่อน" : ''
        );
    }

    // ลบ (POST เท่านั้น): ถ้ามีเสบียงในฐานใช้ประเภทนี้อยู่ FK จะกัน (error 1451) -> แจ้งข้อความเข้าใจง่ายแทนหน้าพัง
    public function delete(): void
    {
        $this->post();
        try {
            $this->m->delete($this->intParam('id'));
            set_flash('success', 'ลบประเภทเสบียงแล้ว');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) != 1451) throw $e;
            set_flash('error', 'ลบไม่ได้ เพราะมีเสบียงประจำฐานใช้ประเภทนี้อยู่ ลบรายการเสบียงที่เกี่ยวข้องก่อน');
        }
        redirect(url('category'));
    }

    // เตรียมข้อมูลฟอร์ม: รหัสที่แสดง (SC-xxx) ของเดิม หรือรหัสถัดไปถ้าเป็นการเพิ่ม แล้ว render
    private function form(string $title, array $item, array $errors = []): void
    {
        $code = $item['category_id'] !== '' ? code('SC', $item['category_id']) : code('SC', Lookup::nextId('supply_category', 'category_id'));
        $this->render('category/form', compact('title', 'item', 'errors', 'code'));
    }
}
