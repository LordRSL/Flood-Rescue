<?php
/**
 * Model ของตาราง base_supplies (เสบียงประจำฐาน: ฐานไหนมีเสบียงประเภทไหนเหลือเท่าไหร่)
 * ตารางนี้เชื่อมกับ operation_base / operating_base (ฐาน) และ supply_category (ประเภท) ด้วย FK
 */
class BaseSupply
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    // เบอร์โทรของฐาน: ใช้ถ้าตารางฐานปฏิบัติการ มีคอลัมน์ phone (ตาม ER diagram) ถ้าไม่มีก็ข้ามไป
    // ใช้คอลัมน์ phone ของ operating_base ถ้ามี (ตาม ER diagram) ถ้าไม่มีก็ข้าม จะได้ไม่ error
    private function phoneSql(): string
    {
        static $has = null;
        if ($has === null) {
            $has = Lookup::hasColumn(Lookup::baseTableName(), 'phone');
        }
        return $has ? 'ob.phone' : 'NULL';
    }

    // ดึงรายการเสบียงพร้อมชื่อฐานและชื่อประเภท (JOIN 3 ตาราง) กรองตามฐาน ($baseId) และคำค้น (ชื่อประเภท หรือรหัส BS-xxx) เรียงตามฐาน
    public function all(string $q = '', int $baseId = 0): array
    {
        $sql = "SELECT bs.base_supply_id, bs.base_id, bs.category_id, bs.quantity,
                       ob.address_description AS base_name, " . $this->phoneSql() . " AS base_phone,
                       sc.category_name
                FROM base_supplies bs
                JOIN " . Lookup::baseTableSql() . " ob ON ob.base_id = bs.base_id
                JOIN supply_category sc ON sc.category_id = bs.category_id
                WHERE 1 = 1";
        $params = [];
        if ($baseId > 0) {
            $sql .= " AND bs.base_id = :base";
            $params[':base'] = $baseId;
        }
        if ($q !== '') {
            $sql .= " AND (sc.category_name LIKE :q1 OR bs.base_supply_id = :qid)";
            $params[':q1']  = "%$q%";
            $params[':qid'] = code_to_id($q, 'BS');
        }
        $st = $this->db->prepare($sql . " ORDER BY bs.base_id, bs.base_supply_id");
        $st->execute($params);
        return $st->fetchAll();
    }

    // ดึง 1 แถวตาม id (ใช้ในฟอร์มแก้ไข)
    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM base_supplies WHERE base_supply_id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    // เพิ่มเสบียงให้ฐาน (ฐาน+ประเภทซ้ำ = error 1062 จาก UNIQUE, ฐาน/ประเภทไม่มีจริง = error 1452 จาก FK)
    public function create(int $baseId, int $categoryId, int $qty): void
    {
        $this->db->prepare("INSERT INTO base_supplies (base_id, category_id, quantity) VALUES (?, ?, ?)")
                 ->execute([$baseId, $categoryId, $qty]);
    }

    // แก้ฐาน ประเภท และจำนวนคงเหลือ
    public function update(int $id, int $baseId, int $categoryId, int $qty): void
    {
        $this->db->prepare("UPDATE base_supplies SET base_id = ?, category_id = ?, quantity = ? WHERE base_supply_id = ?")
                 ->execute([$baseId, $categoryId, $qty, $id]);
    }

    // ลบรายการ (ถ้ามีประวัติเบิกอ้างอิงอยู่ จะ error 1451 จาก FK)
    public function delete(int $id): void
    {
        $this->db->prepare("DELETE FROM base_supplies WHERE base_supply_id = ?")->execute([$id]);
    }
}
